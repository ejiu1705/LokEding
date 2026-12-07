<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCatatanPembimbingRequest;
use App\Http\Requests\UpdateProfilDosenRequest;
use App\Models\CatatanPembimbing;
use App\Models\Mahasiswa;
use App\Models\Sertifikat;
use App\Services\CsvExportService;
use App\Services\MediaStorageService;
use App\Services\PdfDocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function __construct(
        private readonly MediaStorageService $media,
        private readonly PdfDocumentService $pdf,
        private readonly CsvExportService $csv,
    ) {}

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

    public function eksporLaporanPdf(Request $request): Response
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();
        $angkatan = $request->query('angkatan');

        $mahasiswas = $this->queryLaporanBimbingan($dosen, $angkatan);

        $pdfBytes = $this->pdf->renderView(
            'pdf.laporan-bimbingan',
            compact('dosen', 'mahasiswas', 'angkatan'),
            'a4',
            'landscape',
            'LokEding — Laporan Progres Perwalian · '.$dosen->user->name.' (NIDN '.$dosen->nidn.')'
        );

        $suffix = $angkatan ? '-angkatan-'.$angkatan : '';
        $filename = 'Laporan-Bimbingan-'.$dosen->nidn.$suffix.'-'.now()->format('Ymd').'.pdf';

        return $this->pdf->toResponse(
            $pdfBytes,
            $filename,
            download: $request->boolean('download'),
            previewStream: $request->boolean('preview'),
        );
    }

    public function eksporLaporanCsv(Request $request): StreamedResponse
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();
        $angkatan = $request->query('angkatan');

        $mahasiswas = $this->queryLaporanBimbingan($dosen, $angkatan);

        $totalDisetujui = $mahasiswas->sum('disetujui_count');
        $totalMenunggu = $mahasiswas->sum('menunggu_count');
        $totalDitolak = $mahasiswas->sum('ditolak_count');
        $totalPortofolio = $mahasiswas->sum('portofolios_count');
        $totalKeahlian = $mahasiswas->sum('keahlians_count');
        $totalCatatan = $mahasiswas->sum('catatan_pembimbings_count');

        $topSections = [
            ['', 'INSTITUT TEKNOLOGI BANGKALAN'],
            ['', 'LAPORAN REKAPITULASI PROGRES SERTIFIKAT & PORTOFOLIO MAHASISWA PERWALIAN'],
            ['', 'Jl. Raya Telang Teknologi No. 17, Kamal, Bangkalan 69162 | baak@campus.itb.ac.id'],
            [''],
            ['', 'INFORMASI LAPORAN'],
            ['', 'Dosen Pembimbing', $dosen->user->name],
            ['', 'NIDN', 'NIDN. '.$dosen->nidn],
            ['', 'Program Studi', $dosen->programStudi->nama],
            ['', 'Filter Angkatan', $angkatan ? (string) $angkatan : 'Semua Angkatan'],
            ['', 'Tanggal Cetak', now()->translatedFormat('d F Y, H:i').' WIB'],
            [''],
            ['', 'RINGKASAN PERWALIAN'],
            ['', 'Mahasiswa Perwalian', (string) $mahasiswas->count()],
            ['', 'Sertifikat Disetujui', (string) $totalDisetujui],
            ['', 'Menunggu Verifikasi', (string) $totalMenunggu],
            ['', 'Ditolak / Perlu Revisi', (string) $totalDitolak],
        ];

        $headers = [
            'No',
            'NIM',
            'Nama Mahasiswa',
            'Email Kampus',
            'Program Studi',
            'Angkatan',
            'No. HP / WA',
            'Disetujui',
            'Menunggu',
            'Ditolak',
            'Portofolio',
            'Keahlian',
            'Catatan',
        ];

        $dataRows = [];
        foreach ($mahasiswas as $index => $mhs) {
            $dataRows[] = [
                (string) ($index + 1),
                $this->csv->formatNim($mhs->nim),
                $mhs->user->name,
                $mhs->user->email,
                $mhs->programStudi->kode_prodi.' - '.$mhs->programStudi->nama,
                (string) $mhs->angkatan,
                $this->csv->formatPhone($mhs->no_hp),
                (string) $mhs->disetujui_count,
                (string) $mhs->menunggu_count,
                (string) $mhs->ditolak_count,
                (string) $mhs->portofolios_count,
                (string) $mhs->keahlians_count,
                (string) $mhs->catatan_pembimbings_count,
            ];
        }

        $footerRow = [
            '',
            '',
            'TOTAL KESELURUHAN ('.$mahasiswas->count().' Mahasiswa)',
            '',
            '',
            '',
            '',
            (string) $totalDisetujui,
            (string) $totalMenunggu,
            (string) $totalDitolak,
            (string) $totalPortofolio,
            (string) $totalKeahlian,
            (string) $totalCatatan,
        ];

        $bottomSections = [
            ['', 'PENGESAHAN DOKUMEN'],
            ['', 'Tempat & Tanggal', 'Bangkalan, '.now()->translatedFormat('d F Y')],
            ['', 'Dosen Pembimbing Akademik', $dosen->user->name.' (NIDN. '.$dosen->nidn.')'],
        ];

        $suffix = $angkatan ? '-angkatan-'.$angkatan : '';
        $filename = 'laporan-bimbingan-'.$dosen->nidn.$suffix.'-'.now()->format('Ymd-His').'.csv';

        return $this->csv->download($filename, $topSections, $headers, $dataRows, $footerRow, $bottomSections);
    }

    private function queryLaporanBimbingan(\App\Models\Dosen $dosen, mixed $angkatan): \Illuminate\Database\Eloquent\Collection
    {
        return $dosen->mahasiswas()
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
