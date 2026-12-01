<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCatatanPembimbingRequest;
use App\Http\Requests\UpdateProfilDosenRequest;
use App\Models\CatatanPembimbing;
use App\Models\Mahasiswa;
use App\Models\Sertifikat;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function index(Request $request): View
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();
        $cari = trim((string) $request->query('cari', ''));
        $filter = (string) $request->query('filter', '');

        $mahasiswas = $dosen->mahasiswas()
            ->with(['user', 'programStudi'])
            ->withCount([
                'sertifikats',
                'sertifikats as disetujui_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DISETUJUI),
                'sertifikats as menunggu_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_MENUNGGU),
                'sertifikats as ditolak_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DITOLAK),
                'portofolios',
                'keahlians',
                'pengalamans',
            ])
            ->when($cari !== '', fn ($q) => $q->cari($cari))
            ->when($filter === 'perhatian', fn ($q) => $q->whereHas('sertifikats', fn ($s) => $s->ditolak()))
            ->when($filter === 'menunggu', fn ($q) => $q->whereHas('sertifikats', fn ($s) => $s->menunggu()))
            ->when($filter === 'belum_sah', fn ($q) => $q->whereDoesntHave('sertifikats', fn ($s) => $s->disetujui()))
            ->orderBy('nim')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'total_bimbingan' => $dosen->mahasiswas()->count(),
            'total_sertifikat_disetujui' => Sertifikat::disetujui()
                ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosen->id))
                ->count(),
            'total_sertifikat_menunggu' => Sertifikat::menunggu()
                ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosen->id))
                ->count(),
            'total_sertifikat_ditolak' => Sertifikat::ditolak()
                ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosen->id))
                ->count(),
            'total_catatan' => $dosen->catatanPembimbings()->count(),
        ];

        return view('dosen.dashboard', compact('dosen', 'mahasiswas', 'ringkasan', 'cari', 'filter'));
    }

    public function show(Mahasiswa $mahasiswa): View
    {
        // Modul VI: Anti-IDOR Dosen (403 Forbidden jika bukan mahasiswa perwaliannya)
        $this->authorize('viewBimbingan', $mahasiswa);

        $mahasiswa->load([
            'user',
            'programStudi',
            'dosen.user',
            'sertifikats' => fn ($q) => $q->with(['kategori', 'verifikasiTerakhir.admin'])->latest('tanggal_terbit'),
            'portofolios' => fn ($q) => $q->orderByDesc('tahun'),
            'keahlians' => fn ($q) => $q->orderBy('nama_keahlian'),
            'pengalamans' => fn ($q) => $q->orderByDesc('tanggal_mulai'),
            'catatanPembimbings' => fn ($q) => $q->with('dosen.user')->latest(),
        ]);

        $kelengkapan = $mahasiswa->ringkasanKelengkapan(
            $mahasiswa->sertifikats->count(),
            $mahasiswa->portofolios->count(),
            $mahasiswa->keahlians->count(),
            $mahasiswa->pengalamans->count()
        );

        return view('dosen.bimbingan-show', compact('mahasiswa', 'kelengkapan'));
    }

    public function storeCatatan(StoreCatatanPembimbingRequest $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $this->authorize('beriCatatan', $mahasiswa);
        $dosen = $request->user()->dosen()->firstOrFail();

        $catatan = new CatatanPembimbing($request->validated());
        $catatan->mahasiswa_id = $mahasiswa->id;
        $catatan->dosen_id = $dosen->id;
        $catatan->save();

        return redirect()->route('dosen.bimbingan.show', $mahasiswa)
            ->with('success', 'Catatan pembimbing berhasil dikirim dan akan memunculkan notifikasi pada dashboard mahasiswa.')
            ->with('popup_title', 'Catatan Pembimbing Terkirim');
    }

    public function updateCatatan(StoreCatatanPembimbingRequest $request, CatatanPembimbing $catatan): RedirectResponse
    {
        $dosen = $request->user()->dosen()->firstOrFail();
        abort_unless($catatan->dosen_id === $dosen->id, 403);

        $catatan->update($request->validated());

        $masihBimbingan = Mahasiswa::where('id', $catatan->mahasiswa_id)
            ->where('dosen_id', $dosen->id)
            ->exists();

        return redirect()->route($masihBimbingan ? 'dosen.bimbingan.show' : 'dosen.catatan.index', $masihBimbingan ? $catatan->mahasiswa_id : [])
            ->with('success', 'Catatan pembimbing berhasil diperbarui.')
            ->with('popup_title', 'Catatan Diperbarui');
    }

    public function destroyCatatan(Request $request, CatatanPembimbing $catatan): RedirectResponse
    {
        $dosen = $request->user()->dosen()->firstOrFail();
        abort_unless($catatan->dosen_id === $dosen->id, 403);

        $mahasiswaId = $catatan->mahasiswa_id;
        $masihBimbingan = Mahasiswa::where('id', $mahasiswaId)
            ->where('dosen_id', $dosen->id)
            ->exists();
        $catatan->delete();

        return redirect()->route($masihBimbingan ? 'dosen.bimbingan.show' : 'dosen.catatan.index', $masihBimbingan ? $mahasiswaId : [])
            ->with('success', 'Catatan pembimbing berhasil dihapus.');
    }

    public function catatanIndex(Request $request): View
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();
        $kategori = (string) $request->query('kategori', '');
        $statusBaca = (string) $request->query('baca', '');
        $cari = trim((string) $request->query('cari', ''));
        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $catatans = $dosen->catatanPembimbings()
            ->with(['mahasiswa.user', 'mahasiswa.programStudi'])
            ->when(in_array($kategori, CatatanPembimbing::KATEGORI_LIST, true), fn ($q) => $q->where('kategori_catatan', $kategori))
            ->when($statusBaca === 'belum', fn ($q) => $q->whereNull('dibaca_pada'))
            ->when($statusBaca === 'sudah', fn ($q) => $q->whereNotNull('dibaca_pada'))
            ->when($cari !== '', function ($q) use ($cari, $like): void {
                $q->where(function ($sub) use ($cari, $like): void {
                    $sub->where('isi_catatan', $like, "%{$cari}%")
                        ->orWhereHas('mahasiswa', fn ($m) => $m->where('nim', $like, "%{$cari}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', $like, "%{$cari}%")));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dosen.catatan-index', compact('dosen', 'catatans', 'kategori', 'statusBaca', 'cari'));
    }

    public function laporan(Request $request): View
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();
        $angkatan = $request->query('angkatan');

        $daftarAngkatan = $dosen->mahasiswas()
            ->select('angkatan')
            ->distinct()
            ->orderByDesc('angkatan')
            ->pluck('angkatan');

        $mahasiswas = $dosen->mahasiswas()
            ->with(['user', 'programStudi'])
            ->when($angkatan, fn ($q) => $q->where('angkatan', (int) $angkatan))
            ->withCount([
                'sertifikats',
                'sertifikats as disetujui_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DISETUJUI),
                'sertifikats as menunggu_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_MENUNGGU),
                'sertifikats as ditolak_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DITOLAK),
                'portofolios',
                'keahlians',
                'pengalamans',
                'catatanPembimbings',
            ])
            ->orderBy('nim')
            ->get();

        return view('dosen.laporan', compact('dosen', 'mahasiswas', 'daftarAngkatan', 'angkatan'));
    }

    public function eksporLaporanCsv(Request $request): StreamedResponse
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();
        $angkatan = $request->query('angkatan');

        $mahasiswas = $dosen->mahasiswas()
            ->with(['user', 'programStudi'])
            ->when($angkatan, fn ($q) => $q->where('angkatan', (int) $angkatan))
            ->withCount([
                'sertifikats as disetujui_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DISETUJUI),
                'sertifikats as menunggu_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_MENUNGGU),
                'sertifikats as ditolak_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DITOLAK),
                'portofolios',
                'keahlians',
                'catatanPembimbings',
            ])
            ->orderBy('nim')
            ->get();

        $safeCell = static function (mixed $value): string {
            $str = (string) $value;
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'".$str;
            }

            return $str;
        };

        $filename = 'laporan-bimbingan-'.$dosen->nidn.'-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($mahasiswas, $safeCell): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NIM', 'Nama Mahasiswa', 'Email Kampus', 'No. HP/WA', 'Program Studi', 'Angkatan', 'Disetujui', 'Menunggu', 'Ditolak', 'Portofolio', 'Keahlian', 'Catatan']);

            foreach ($mahasiswas as $mhs) {
                fputcsv($out, [
                    $safeCell($mhs->nim),
                    $safeCell($mhs->user->name),
                    $safeCell($mhs->user->email),
                    $safeCell($mhs->no_hp ?? '-'),
                    $safeCell($mhs->programStudi->nama),
                    (string) $mhs->angkatan,
                    (string) $mhs->disetujui_count,
                    (string) $mhs->menunggu_count,
                    (string) $mhs->ditolak_count,
                    (string) $mhs->portofolios_count,
                    (string) $mhs->keahlians_count,
                    (string) $mhs->catatan_pembimbings_count,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function editProfil(Request $request): View
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();

        return view('dosen.profil-edit', compact('dosen'));
    }

    public function updateProfil(UpdateProfilDosenRequest $request): RedirectResponse
    {
        $user = $request->user();
        $dosen = $user->dosen()->firstOrFail();
        $data = $request->validated();

        $oldPhoto = $dosen->foto_profil;
        $newPhoto = $request->hasFile('foto_profil')
            ? $this->media->store($request->file('foto_profil'), 'foto-dosen')
            : null;
        $shouldRemoveOld = ($newPhoto !== null && $oldPhoto) || (! empty($data['hapus_foto']) && $oldPhoto);

        try {
            $user->update(['name' => $data['name']]);

            if ($newPhoto !== null) {
                $dosen->foto_profil = $newPhoto;
            } elseif (! empty($data['hapus_foto'])) {
                $dosen->foto_profil = null;
            }

            $dosen->jabatan = $data['jabatan'];
            $dosen->no_hp = $data['no_hp'];
            $dosen->save();
        } catch (\Throwable $e) {
            if ($newPhoto !== null) {
                $this->media->delete($newPhoto);
            }
            throw $e;
        }

        if ($shouldRemoveOld) {
            $this->media->delete($oldPhoto);
        }

        return redirect()->route('dosen.profil.edit')
            ->with('success', 'Profil dosen pembimbing berhasil diperbarui.')
            ->with('popup_title', 'Profil Dosen Diperbarui');
    }
}
