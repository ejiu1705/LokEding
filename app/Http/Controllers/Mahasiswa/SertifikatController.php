<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSertifikatRequest;
use App\Http\Requests\UpdateSertifikatRequest;
use App\Models\Kategori;
use App\Models\Sertifikat;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SertifikatController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}
    public function index(Request $request): View
    {
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $cari = trim((string) $request->query('cari', ''));
        $status = $request->query('status');
        $kategoriId = $request->query('kategori');
        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $sertifikats = $mahasiswa->sertifikats()
            ->with(['kategori', 'verifikasiTerakhir.admin'])
            ->when($cari !== '', function ($q) use ($cari, $like): void {
                $q->where(function ($sub) use ($cari, $like): void {
                    $sub->where('judul', $like, "%{$cari}%")
                        ->orWhere('penyelenggara', $like, "%{$cari}%")
                        ->orWhere('nomor_sertifikat', $like, "%{$cari}%");
                });
            })
            ->when($status, fn ($q) => $q->status($status))
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', (int) $kategoriId))
            ->latest('tanggal_terbit')
            ->paginate(9)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama')->get();

        return view('mahasiswa.sertifikat.index', compact('sertifikats', 'kategoris', 'cari', 'status', 'kategoriId'));
    }

    public function create(): View
    {
        $this->authorize('create', Sertifikat::class);
        $kategoris = Kategori::orderBy('nama')->get();

        return view('mahasiswa.sertifikat.create', compact('kategoris'));
    }

    public function store(StoreSertifikatRequest $request): RedirectResponse
    {
        $this->authorize('create', Sertifikat::class);
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $data = $request->validated();

        // [Tambahan di Luar Modul] Unggah atomik: hapus berkas baru jika penyimpanan DB gagal
        $filePath = $request->hasFile('file_sertifikat')
            ? $this->media->store($request->file('file_sertifikat'), 'sertifikat')
            : null;

        try {
            $sertifikat = new Sertifikat([
                'kategori_id' => $data['kategori_id'],
                'judul' => $data['judul'],
                'penyelenggara' => $data['penyelenggara'],
                'nomor_sertifikat' => $data['nomor_sertifikat'],
                'tanggal_terbit' => $data['tanggal_terbit'],
                'tanggal_kedaluwarsa' => $data['tanggal_kedaluwarsa'] ?? null,
                'file_path' => $filePath,
                'tautan_kredensial' => $data['tautan_kredensial'] ?? null,
            ]);

            // Set kepemilikan & status awal secara eksplisit (Anti-Mass Assignment, Modul VI)
            $sertifikat->mahasiswa_id = $mahasiswa->id;
            $sertifikat->status_verifikasi = Sertifikat::STATUS_MENUNGGU;
            $sertifikat->save();
        } catch (\Throwable $e) {
            $this->media->delete($filePath);
            throw $e;
        }

        return redirect()->route('mahasiswa.sertifikat.index')
            ->with('success', 'Sertifikat berhasil diunggah dan masuk antrean verifikasi BAAK ITB.')
            ->with('popup_title', 'Sertifikat Berhasil Diunggah');
    }

    public function show(Sertifikat $sertifikat): View
    {
        $this->authorize('view', $sertifikat);
        $sertifikat->load(['kategori', 'mahasiswa.user', 'verifikasis.admin']);

        return view('mahasiswa.sertifikat.show', compact('sertifikat'));
    }

    public function edit(Sertifikat $sertifikat): View
    {
        $this->authorize('update', $sertifikat);
        $sertifikat->load('verifikasiTerakhir.admin');
        $kategoris = Kategori::orderBy('nama')->get();

        return view('mahasiswa.sertifikat.edit', compact('sertifikat', 'kategoris'));
    }

    public function update(UpdateSertifikatRequest $request, Sertifikat $sertifikat): RedirectResponse
    {
        $this->authorize('update', $sertifikat);
        $data = $request->validated();

        $oldPath = $sertifikat->file_path;
        $newPath = $request->hasFile('file_sertifikat')
            ? $this->media->store($request->file('file_sertifikat'), 'sertifikat')
            : null;

        try {
            if ($newPath !== null) {
                $sertifikat->file_path = $newPath;
            }

            $sertifikat->fill([
                'kategori_id' => $data['kategori_id'],
                'judul' => $data['judul'],
                'penyelenggara' => $data['penyelenggara'],
                'nomor_sertifikat' => $data['nomor_sertifikat'],
                'tanggal_terbit' => $data['tanggal_terbit'],
                'tanggal_kedaluwarsa' => $data['tanggal_kedaluwarsa'] ?? null,
                'tautan_kredensial' => $data['tautan_kredensial'] ?? null,
            ]);

            // Cegah manipulasi metadata setelah disetujui (Integritas Verifikasi):
            // setiap perubahan pada sertifikat disetujui/ditolak atau penggantian berkas wajib diverifikasi ulang
            $statusReset = false;
            if (
                $sertifikat->status_verifikasi === Sertifikat::STATUS_DITOLAK
                || $newPath !== null
                || ($sertifikat->status_verifikasi === Sertifikat::STATUS_DISETUJUI && $sertifikat->isDirty())
            ) {
                $sertifikat->status_verifikasi = Sertifikat::STATUS_MENUNGGU;
                $statusReset = true;
            }

            $sertifikat->save();
        } catch (\Throwable $e) {
            if ($newPath !== null) {
                $this->media->delete($newPath);
            }
            throw $e;
        }

        if ($newPath !== null && $oldPath) {
            $this->media->delete($oldPath);
        }

        $pesan = $statusReset
            ? 'Perubahan sertifikat berhasil disimpan dan diajukan kembali ke antrean verifikasi BAAK ITB.'
            : 'Perubahan sertifikat berhasil disimpan.';

        return redirect()->route('mahasiswa.sertifikat.show', $sertifikat)
            ->with('success', $pesan)
            ->with('popup_title', 'Sertifikat Diperbarui');
    }

    public function destroy(Sertifikat $sertifikat): RedirectResponse
    {
        $this->authorize('delete', $sertifikat);

        $filePath = $sertifikat->file_path;
        $sertifikat->delete();
        $this->media->delete($filePath);

        return redirect()->route('mahasiswa.sertifikat.index')
            ->with('success', 'Sertifikat berhasil dihapus dari arsip Anda.')
            ->with('popup_title', 'Sertifikat Dihapus');
    }
}
