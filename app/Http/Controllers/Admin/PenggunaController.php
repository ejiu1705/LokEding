<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function index(Request $request): View
    {
        $this->authorize('kelola-pengguna');

        $cari = trim((string) $request->query('cari', ''));
        $role = (string) $request->query('role', '');
        $tanpaDosen = $request->boolean('tanpa_dosen');
        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $users = User::with(['roles', 'mahasiswa.programStudi', 'mahasiswa.dosen.user', 'dosen.programStudi'])
            ->when($role !== '' && in_array($role, ['admin', 'dosen', 'mahasiswa'], true), fn ($q) => $q->role($role))
            ->when($tanpaDosen, fn ($q) => $q->whereHas('mahasiswa', fn ($m) => $m->whereNull('dosen_id')))
            ->when($cari !== '', function ($q) use ($cari, $like): void {
                $q->where(function ($sub) use ($cari, $like): void {
                    $sub->where('name', $like, "%{$cari}%")
                        ->orWhere('email', $like, "%{$cari}%")
                        ->orWhereHas('mahasiswa', fn ($m) => $m->where('nim', $like, "%{$cari}%"))
                        ->orWhereHas('dosen', fn ($d) => $d->where('nidn', $like, "%{$cari}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $jumlahTanpaDosen = Mahasiswa::whereHas('user', fn ($u) => $u->role('mahasiswa'))
            ->whereNull('dosen_id')
            ->count();

        return view('admin.pengguna.index', compact('users', 'cari', 'role', 'tanpaDosen', 'jumlahTanpaDosen'));
    }

    public function create(): View
    {
        $this->authorize('kelola-pengguna');
        $programStudis = ProgramStudi::orderBy('nama')->get();
        $dosens = Dosen::with(['user', 'programStudi'])->get();

        return view('admin.pengguna.create', compact('programStudis', 'dosens'));
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $this->authorize('kelola-pengguna');
        $data = $request->validated();

        DB::transaction(function () use ($data): void {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
            $user->syncRoles([$data['role']]);

            if ($data['role'] === 'dosen') {
                $dosen = new Dosen([
                    'nidn' => $data['nidn'],
                    'program_studi_id' => $data['program_studi_id'],
                    'jabatan' => $data['jabatan'] ?: 'Dosen Pembimbing Akademik',
                    'no_hp' => $data['no_hp'] ?? null,
                ]);
                $dosen->user_id = $user->id;
                $dosen->save();
            } elseif ($data['role'] === 'mahasiswa') {
                $slugBase = Str::slug($data['name'].'-'.substr($data['nim'], -4));
                $slug = Mahasiswa::where('slug', $slugBase)->exists()
                    ? $slugBase.'-'.Str::lower(Str::random(4))
                    : $slugBase;

                $mhs = new Mahasiswa([
                    'program_studi_id' => $data['program_studi_id'],
                    'nim' => $data['nim'],
                    'angkatan' => $data['angkatan'],
                    'headline' => 'Mahasiswa Aktif Institut Teknologi Bangkalan',
                    'slug' => $slug,
                ]);
                $mhs->user_id = $user->id;
                $mhs->dosen_id = $data['dosen_id'] ?? null;
                $mhs->save();
            }
        });

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Akun pengguna baru berhasil dibuat.')
            ->with('popup_title', 'Pengguna Ditambahkan');
    }

    public function show(User $pengguna): RedirectResponse
    {
        $this->authorize('kelola-pengguna');

        return redirect()->route('admin.pengguna.edit', $pengguna);
    }

    public function edit(User $pengguna): View
    {
        $this->authorize('kelola-pengguna');
        $pengguna->load(['roles', 'mahasiswa', 'dosen']);
        $programStudis = ProgramStudi::orderBy('nama')->get();
        $dosens = Dosen::with(['user', 'programStudi'])->get();

        return view('admin.pengguna.edit', compact('pengguna', 'programStudis', 'dosens'));
    }

    public function update(UpdateUserRequest $request, User $pengguna): RedirectResponse
    {
        $this->authorize('kelola-pengguna');
        $data = $request->validated();

        // Cegah Admin menurunkan perannya sendiri sehingga terkunci dari panel BAAK
        if ($request->user()->id === $pengguna->id && $data['role'] !== 'admin') {
            return redirect()->back()
                ->withInput()
                ->withErrors(['role' => 'Anda tidak dapat menurunkan peran akun admin yang sedang digunakan.']);
        }

        $passwordChanged = ! empty($data['password']);

        DB::transaction(function () use ($pengguna, $data, $passwordChanged): void {
            $payload = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];
            if ($passwordChanged) {
                $payload['password'] = Hash::make($data['password']);
            }
            $pengguna->update($payload);
            $pengguna->syncRoles([$data['role']]);

            if ($data['role'] === 'dosen') {
                $dosen = Dosen::firstOrNew(['user_id' => $pengguna->id]);
                $dosen->user_id = $pengguna->id;
                $dosen->nidn = $data['nidn'];
                $dosen->program_studi_id = $data['program_studi_id'];
                $dosen->jabatan = $data['jabatan'] ?: 'Dosen Pembimbing Akademik';
                $dosen->no_hp = $data['no_hp'] ?? null;
                $dosen->save();
            } elseif ($data['role'] === 'mahasiswa') {
                $mhs = Mahasiswa::firstOrNew(['user_id' => $pengguna->id]);
                $mhs->user_id = $pengguna->id;
                $mhs->program_studi_id = $data['program_studi_id'];
                $mhs->dosen_id = $data['dosen_id'] ?? null;
                $mhs->nim = $data['nim'];
                $mhs->angkatan = $data['angkatan'];
                if (! $mhs->slug) {
                    $slugBase = Str::slug($data['name'].'-'.substr($data['nim'], -4));
                    $mhs->slug = Mahasiswa::where('slug', $slugBase)->exists()
                        ? $slugBase.'-'.Str::lower(Str::random(4))
                        : $slugBase;
                }
                $mhs->save();
            }

            // Saat kata sandi direset oleh Admin, cabut seluruh token API & sesi aktif pengguna tersebut
            if ($passwordChanged) {
                $pengguna->tokens()->delete();
                if (config('session.driver') === 'database') {
                    DB::table(config('session.table', 'sessions'))
                        ->where('user_id', $pengguna->id)
                        ->delete();
                }
            }
        });

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Data pengguna dan penetapan perwalian berhasil diperbarui.')
            ->with('popup_title', 'Pengguna Diperbarui');
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        $this->authorize('kelola-pengguna');

        if ($request->user()->id === $pengguna->id) {
            return redirect()->route('admin.pengguna.index')
                ->with('error', 'Anda tidak dapat menghapus akun admin yang sedang digunakan.');
        }

        // Jaga integritas log audit verifikasi (mencegah cascade delete pada tabel verifikasis)
        if ($pengguna->verifikasis()->exists()) {
            return redirect()->route('admin.pengguna.index')
                ->with('error', 'Akun verifikator ini tidak dapat dihapus karena tercatat pada riwayat audit verifikasi sertifikat.');
        }

        // Kumpulkan daftar berkas fisik, hapus akun dari DB terlebih dahulu, baru hapus berkas fisik agar aman dari gagal DB
        $pengguna->load(['mahasiswa.sertifikats', 'mahasiswa.portofolios', 'dosen']);
        $pathsToDelete = [];
        if ($pengguna->mahasiswa) {
            if ($pengguna->mahasiswa->foto_profil) {
                $pathsToDelete[] = $pengguna->mahasiswa->foto_profil;
            }
            foreach ($pengguna->mahasiswa->sertifikats as $srt) {
                if ($srt->file_path) {
                    $pathsToDelete[] = $srt->file_path;
                }
            }
            foreach ($pengguna->mahasiswa->portofolios as $porto) {
                if ($porto->thumbnail) {
                    $pathsToDelete[] = $porto->thumbnail;
                }
            }
        }
        if ($pengguna->dosen && $pengguna->dosen->foto_profil) {
            $pathsToDelete[] = $pengguna->dosen->foto_profil;
        }

        $pengguna->tokens()->delete();
        $pengguna->delete();

        foreach ($pathsToDelete as $path) {
            $this->media->delete($path);
        }

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Akun pengguna beserta berkas medianya berhasil dihapus.');
    }
}
