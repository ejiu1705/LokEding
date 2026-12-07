<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifikasiSertifikatRequest;
use App\Models\Kategori;
use App\Models\ProgramStudi;
use App\Models\Sertifikat;
use App\Models\User;
use App\Models\Verifikasi;
use App\Services\CsvExportService;
use App\Services\PdfDocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerifikasiController extends Controller
{
    public function __construct(
        private readonly PdfDocumentService $pdf,
        private readonly CsvExportService $csv,
    ) {}
    public function index(Request $request): View
    {
        $this->authorize('verifikasi-sertifikat');

        $cari = trim((string) $request->query('cari', ''));
        $status = (string) $request->query('status', '');
        $kategoriId = $request->query('kategori');
        $prodiId = $request->query('prodi');
        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $sertifikats = Sertifikat::with(['mahasiswa.user', 'mahasiswa.programStudi', 'kategori', 'verifikasiTerakhir.admin'])
            ->when($status !== '', fn ($q) => $q->status($status))
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', (int) $kategoriId))
            ->when($prodiId, fn ($q) => $q->whereHas('mahasiswa', fn ($m) => $m->where('program_studi_id', (int) $prodiId)))
            ->when($cari !== '', function ($q) use ($cari, $like): void {
                $q->where(function ($sub) use ($cari, $like): void {
                    $sub->where('judul', $like, "%{$cari}%")
                        ->orWhere('nomor_sertifikat', $like, "%{$cari}%")
                        ->orWhere('penyelenggara', $like, "%{$cari}%")
                        ->orWhereHas('mahasiswa', fn ($m) => $m->where('nim', $like, "%{$cari}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', $like, "%{$cari}%")));
                });
            })
            ->orderByRaw("CASE status_verifikasi WHEN 'menunggu' THEN 1 WHEN 'ditolak' THEN 2 ELSE 3 END")
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $ringkasanStatus = [
            'semua' => Sertifikat::count(),
            'menunggu' => Sertifikat::menunggu()->count(),
            'disetujui' => Sertifikat::disetujui()->count(),
            'ditolak' => Sertifikat::ditolak()->count(),
        ];

        $kategoris = Kategori::orderBy('nama')->get();
        $programStudis = ProgramStudi::orderBy('nama')->get();

        return view('admin.verifikasi.index', compact(
            'sertifikats',
            'ringkasanStatus',
            'kategoris',
            'programStudis',
            'cari',
            'status',
            'kategoriId',
            'prodiId'
        ));
    }

    public function show(Sertifikat $sertifikat): View
    {
        $this->authorize('verify', $sertifikat);

        $sertifikat->load([
            'mahasiswa.user',
            'mahasiswa.programStudi',
            'mahasiswa.dosen.user',
            'kategori',
            'verifikasis.admin',
        ]);

        $antreanBerikutnya = Sertifikat::menunggu()
            ->where('id', '!=', $sertifikat->id)
            ->latest()
            ->first(['id', 'judul', 'nomor_sertifikat']);

        return view('admin.verifikasi.show', compact('sertifikat', 'antreanBerikutnya'));
    }

    public function proses(VerifikasiSertifikatRequest $request, Sertifikat $sertifikat): RedirectResponse
    {
        $this->authorize('verify', $sertifikat);
        $data = $request->validated();

        DB::transaction(function () use ($request, $sertifikat, $data): void {
            $sertifikat->status_verifikasi = $data['status'];
            $sertifikat->save();

            Verifikasi::create([
                'sertifikat_id' => $sertifikat->id,
                'admin_id' => $request->user()->id,
                'status' => $data['status'],
                'catatan' => $data['catatan'] ?? ($data['status'] === Sertifikat::STATUS_DISETUJUI ? 'Dokumen sertifikat sah dan terverifikasi oleh BAAK ITB.' : null),
                'diverifikasi_pada' => now(),
            ]);
        });

        $label = $data['status'] === Sertifikat::STATUS_DISETUJUI ? 'disetujui' : 'ditolak';

        if ($request->boolean('lanjut_berikutnya')) {
            $next = Sertifikat::menunggu()->latest()->first();
            if ($next) {
                return redirect()->route('admin.verifikasi.show', $next)
                    ->with('success', "Sertifikat \"{$sertifikat->judul}\" ({$sertifikat->nomor_sertifikat}) berhasil {$label}. Melanjutkan ke antrean berikutnya.");
            }
        }

        return redirect()->route('admin.verifikasi.index', ['status' => 'menunggu'])
            ->with('success', "Sertifikat \"{$sertifikat->judul}\" ({$sertifikat->nomor_sertifikat}) berhasil {$label} dan dicatat pada log verifikasi.")
            ->with('popup_title', 'Keputusan Verifikasi Tersimpan');
    }

    public function riwayat(Request $request): View
    {
        $this->authorize('verifikasi-sertifikat');

        $status = (string) $request->query('status', '');
        $adminId = $request->query('verifikator');
        $cari = trim((string) $request->query('cari', ''));
        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $logs = Verifikasi::with(['sertifikat.mahasiswa.user', 'sertifikat.mahasiswa.programStudi', 'sertifikat.kategori', 'admin'])
            ->when(in_array($status, [Sertifikat::STATUS_DISETUJUI, Sertifikat::STATUS_DITOLAK], true), fn ($q) => $q->where('status', $status))
            ->when($adminId, fn ($q) => $q->where('admin_id', (int) $adminId))
            ->when($cari !== '', function ($q) use ($cari, $like): void {
                $q->where(function ($sub) use ($cari, $like): void {
                    $sub->where('catatan', $like, "%{$cari}%")
                        ->orWhereHas('sertifikat', fn ($s) => $s->where('judul', $like, "%{$cari}%")
                            ->orWhere('nomor_sertifikat', $like, "%{$cari}%")
                            ->orWhereHas('mahasiswa', fn ($m) => $m->where('nim', $like, "%{$cari}%")
                                ->orWhereHas('user', fn ($u) => $u->where('name', $like, "%{$cari}%"))));
                });
            })
            ->latest('diverifikasi_pada')
            ->paginate(15)
            ->withQueryString();

        $verifikators = User::role('admin')->orderBy('name')->get(['id', 'name']);

        return view('admin.verifikasi.riwayat', compact('logs', 'verifikators', 'status', 'adminId', 'cari'));
    }

    public function eksporPdf(Request $request): Response
    {
        $this->authorize('verifikasi-sertifikat');
        [$rows, $filterLabel] = $this->queryEksporSertifikat($request);
        $admin = $request->user();

        $pdfBytes = $this->pdf->renderView(
            'pdf.rekap-sertifikat',
            compact('rows', 'filterLabel', 'admin'),
            'a4',
            'landscape',
            'LokEding — Rekap Verifikasi Sertifikat BAAK Institut Teknologi Bangkalan'
        );

        $filename = 'Rekap-Sertifikat-ITB-'.now()->format('Ymd-His').'.pdf';

        return $this->pdf->toResponse(
            $pdfBytes,
            $filename,
            download: $request->boolean('download'),
            previewStream: $request->boolean('preview'),
        );
    }

    public function eksporCsv(Request $request): StreamedResponse
    {
        $this->authorize('verifikasi-sertifikat');
        [$rows, $filterLabel] = $this->queryEksporSertifikat($request);
        $admin = $request->user();

        $totalDisetujui = $rows->where('status_verifikasi', Sertifikat::STATUS_DISETUJUI)->count();
        $totalMenunggu = $rows->where('status_verifikasi', Sertifikat::STATUS_MENUNGGU)->count();
        $totalDitolak = $rows->where('status_verifikasi', Sertifikat::STATUS_DITOLAK)->count();

        $topSections = [
            ['', 'INSTITUT TEKNOLOGI BANGKALAN'],
            ['', 'REKAPITULASI VERIFIKASI SERTIFIKAT MAHASISWA - BAAK'],
            ['', 'Jl. Raya Telang Teknologi No. 17, Kamal, Bangkalan 69162 | baak@campus.itb.ac.id'],
            [''],
            ['', 'INFORMASI LAPORAN & FILTER AKTIF'],
            ['', 'Tanggal Cetak', now()->translatedFormat('d F Y, H:i').' WIB'],
            ['', 'Dicetak Oleh', $admin->name.' ('.$admin->email.')'],
            ['', 'Filter Status', $filterLabel['status']],
            ['', 'Filter Kategori', $filterLabel['kategori']],
            ['', 'Filter Program Studi', $filterLabel['prodi']],
            ['', 'Kata Kunci', $filterLabel['cari'] !== '' ? $filterLabel['cari'] : '-'],
            [''],
            ['', 'RINGKASAN VERIFIKASI'],
            ['', 'Total Sertifikat', (string) $rows->count()],
            ['', 'Disetujui', (string) $totalDisetujui],
            ['', 'Menunggu', (string) $totalMenunggu],
            ['', 'Ditolak', (string) $totalDitolak],
        ];

        $headers = [
            'No',
            'NIM',
            'Nama Mahasiswa',
            'Email Kampus',
            'Program Studi',
            'Angkatan',
            'Nomor Sertifikat',
            'Judul Sertifikat',
            'Kategori',
            'Penyelenggara',
            'Tanggal Terbit',
            'Masa Berlaku',
            'Status Verifikasi',
            'Verifikator',
            'Tanggal Verifikasi',
            'Catatan Verifikasi',
        ];

        $dataRows = [];
        foreach ($rows as $index => $item) {
            $masaBerlaku = 'Seumur hidup';
            if ($item->tanggal_kedaluwarsa) {
                $masaBerlaku = $item->tanggal_kedaluwarsa->translatedFormat('d M Y')
                    .($item->isKedaluwarsa() ? ' (Kedaluwarsa)' : ' (Aktif)');
            }

            $dataRows[] = [
                (string) ($index + 1),
                $this->csv->formatNim($item->mahasiswa->nim),
                $item->mahasiswa->user->name,
                $item->mahasiswa->user->email,
                $item->mahasiswa->programStudi->kode_prodi.' - '.$item->mahasiswa->programStudi->nama,
                (string) $item->mahasiswa->angkatan,
                $item->nomor_sertifikat,
                $item->judul,
                $item->kategori->nama,
                $item->penyelenggara,
                $item->tanggal_terbit?->translatedFormat('d M Y') ?? '-',
                $masaBerlaku,
                ucfirst($item->status_verifikasi),
                $item->verifikasiTerakhir?->admin?->name ?? '-',
                $item->verifikasiTerakhir?->diverifikasi_pada?->translatedFormat('d M Y, H:i') ?? '-',
                $item->verifikasiTerakhir?->catatan ?? '-',
            ];
        }

        $footerRow = [
            '',
            '',
            'TOTAL DATA SERTIFIKAT',
            '',
            '',
            '',
            $rows->count().' Dokumen',
            'Disetujui: '.$totalDisetujui.' | Menunggu: '.$totalMenunggu.' | Ditolak: '.$totalDitolak,
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
        ];

        $bottomSections = [
            ['', 'PENGESAHAN DOKUMEN'],
            ['', 'Tempat & Tanggal', 'Bangkalan, '.now()->translatedFormat('d F Y')],
            ['', 'Staf Verifikator BAAK', $admin->name.' ('.$admin->email.')'],
        ];

        $filename = 'rekap-sertifikat-itb-'.now()->format('Ymd-His').'.csv';

        return $this->csv->download($filename, $topSections, $headers, $dataRows, $footerRow, $bottomSections);
    }

    /**
     * @return array{0: \Illuminate\Database\Eloquent\Collection<int, Sertifikat>, 1: array{status: string, kategori: string, prodi: string, cari: string}}
     */
    private function queryEksporSertifikat(Request $request): array
    {
        $status = (string) $request->query('status', '');
        $kategoriId = $request->query('kategori');
        $prodiId = $request->query('prodi');
        $cari = trim((string) $request->query('cari', ''));
        $like = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $rows = Sertifikat::with(['mahasiswa.user', 'mahasiswa.programStudi', 'kategori', 'verifikasiTerakhir.admin'])
            ->when($status !== '', fn ($q) => $q->status($status))
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', (int) $kategoriId))
            ->when($prodiId, fn ($q) => $q->whereHas('mahasiswa', fn ($m) => $m->where('program_studi_id', (int) $prodiId)))
            ->when($cari !== '', function ($q) use ($cari, $like): void {
                $q->where(function ($sub) use ($cari, $like): void {
                    $sub->where('judul', $like, "%{$cari}%")
                        ->orWhere('nomor_sertifikat', $like, "%{$cari}%")
                        ->orWhere('penyelenggara', $like, "%{$cari}%")
                        ->orWhereHas('mahasiswa', fn ($m) => $m->where('nim', $like, "%{$cari}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', $like, "%{$cari}%")));
                });
            })
            ->latest('tanggal_terbit')
            ->get();

        $kategoriNama = $kategoriId ? (Kategori::find((int) $kategoriId)?->nama ?? 'Semua Kategori') : 'Semua Kategori';
        $prodiNama = $prodiId ? (ProgramStudi::find((int) $prodiId)?->nama ?? 'Semua Prodi') : 'Semua Prodi';

        return [
            $rows,
            [
                'status' => $status !== '' ? ucfirst($status) : 'Semua Status',
                'kategori' => $kategoriNama,
                'prodi' => $prodiNama,
                'cari' => $cari,
            ],
        ];
    }
}
