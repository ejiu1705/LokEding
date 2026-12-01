<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifikasiSertifikatRequest;
use App\Models\Kategori;
use App\Models\ProgramStudi;
use App\Models\Sertifikat;
use App\Models\User;
use App\Models\Verifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerifikasiController extends Controller
{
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

        // Ambil 1 berkas menunggu berikutnya untuk navigasi antrean cepat BAAK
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

    /**
     * Halaman Riwayat Log Audit Verifikasi Lengkap untuk BAAK.
     */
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

    /**
     * [Tambahan di Luar Modul] Ekspor rekap sertifikat kampus format CSV (UTF-8 BOM + proteksi Formula Injection).
     */
    public function eksporCsv(Request $request): StreamedResponse
    {
        $this->authorize('verifikasi-sertifikat');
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

        $safeCell = static function (mixed $value): string {
            $str = (string) $value;
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'".$str;
            }

            return $str;
        };

        $filename = 'rekap-sertifikat-itb-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows, $safeCell): void {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter Indonesia dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'NIM',
                'Nama Mahasiswa',
                'Program Studi',
                'Angkatan',
                'No. Sertifikat',
                'Judul Sertifikat',
                'Kategori',
                'Penyelenggara',
                'Tanggal Terbit',
                'Tanggal Kedaluwarsa',
                'Status Verifikasi',
                'Verifikator Terakhir',
                'Catatan Verifikasi',
            ]);

            foreach ($rows as $item) {
                fputcsv($out, [
                    $safeCell($item->mahasiswa->nim),
                    $safeCell($item->mahasiswa->user->name),
                    $safeCell($item->mahasiswa->programStudi->nama),
                    (string) $item->mahasiswa->angkatan,
                    $safeCell($item->nomor_sertifikat),
                    $safeCell($item->judul),
                    $safeCell($item->kategori->nama),
                    $safeCell($item->penyelenggara),
                    $item->tanggal_terbit?->format('Y-m-d') ?? '-',
                    $item->tanggal_kedaluwarsa?->format('Y-m-d') ?? 'Seumur hidup',
                    strtoupper($item->status_verifikasi),
                    $safeCell($item->verifikasiTerakhir?->admin?->name ?? '-'),
                    $safeCell($item->verifikasiTerakhir?->catatan ?? '-'),
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
