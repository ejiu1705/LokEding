<?php

namespace App\Http\Controllers;

use App\Models\Keahlian;
use App\Models\Mahasiswa;
use App\Models\Portofolio;
use App\Models\ProgramStudi;
use App\Models\Sertifikat;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function __construct(private readonly QrCodeService $qrCode) {}

    public function home(): View
    {
        $statistik = [
            'mahasiswa' => Mahasiswa::whereHas('user', fn ($u) => $u->role('mahasiswa'))->count(),
            'sertifikat_disetujui' => Sertifikat::disetujui()->count(),
            'portofolio' => Portofolio::count(),
            'prodi' => ProgramStudi::count(),
        ];

        $programStudis = ProgramStudi::withCount('mahasiswas')
            ->orderByDesc('mahasiswas_count')
            ->get();

        $keahlianPopuler = Keahlian::select('nama_keahlian', DB::raw('COUNT(*) as total'))
            ->groupBy('nama_keahlian')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $mahasiswaUnggulan = Mahasiswa::whereHas('user', fn ($u) => $u->role('mahasiswa'))
            ->with(['user', 'programStudi', 'keahlians'])
            ->withCount(['sertifikatDisetujui', 'portofolios', 'keahlians'])
            ->orderByDesc('sertifikat_disetujui_count')
            ->orderByDesc('portofolios_count')
            ->limit(6)
            ->get();

        $sertifikatTerverifikasi = Sertifikat::disetujui()
            ->with(['mahasiswa.user', 'mahasiswa.programStudi', 'kategori'])
            ->latest('tanggal_terbit')
            ->limit(4)
            ->get();

        return view('public.home', compact(
            'statistik',
            'programStudis',
            'keahlianPopuler',
            'mahasiswaUnggulan',
            'sertifikatTerverifikasi'
        ));
    }

    public function direktori(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));
        $prodi = $request->query('prodi');
        $angkatan = $request->query('angkatan');
        $keahlian = trim((string) $request->query('keahlian', ''));
        $urut = (string) $request->query('urut', 'sertifikat');

        // Modul VI: Whitelist kolom pengurutan anti-SQL Injection
        $bolehUrut = ['sertifikat', 'terbaru', 'angkatan'];
        if (! in_array($urut, $bolehUrut, true)) {
            $urut = 'sertifikat';
        }

        $query = Mahasiswa::whereHas('user', fn ($u) => $u->role('mahasiswa'))
            ->with(['user', 'programStudi', 'keahlians'])
            ->withCount(['sertifikatDisetujui', 'portofolios', 'keahlians'])
            ->cari($cari)
            ->prodi($prodi)
            ->angkatan($angkatan)
            ->keahlian($keahlian);

        match ($urut) {
            'terbaru' => $query->latest(),
            'angkatan' => $query->orderByDesc('angkatan')->orderBy('nim'),
            default => $query->orderByDesc('sertifikat_disetujui_count')->orderByDesc('portofolios_count'),
        };

        $mahasiswas = $query->paginate(9)->withQueryString();
        $programStudis = ProgramStudi::withCount('mahasiswas')->orderBy('nama')->get();
        $daftarAngkatan = Mahasiswa::query()
            ->select('angkatan')
            ->distinct()
            ->orderByDesc('angkatan')
            ->pluck('angkatan');
        $keahlianPopuler = Keahlian::select('nama_keahlian', DB::raw('COUNT(*) as total'))
            ->groupBy('nama_keahlian')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        return view('public.direktori', compact(
            'mahasiswas',
            'programStudis',
            'daftarAngkatan',
            'keahlianPopuler',
            'cari',
            'prodi',
            'angkatan',
            'keahlian',
            'urut'
        ));
    }

    public function profilByNim(string $nim): View
    {
        $mahasiswa = $this->loadProfilPublik(
            Mahasiswa::whereHas('user', fn ($u) => $u->role('mahasiswa'))
                ->where('nim', $nim)
                ->firstOrFail()
        );

        return view('public.profil', compact('mahasiswa'));
    }

    public function profilBySlug(string $slug): View
    {
        $mahasiswa = $this->loadProfilPublik(
            Mahasiswa::whereHas('user', fn ($u) => $u->role('mahasiswa'))
                ->where('slug', $slug)
                ->firstOrFail()
        );

        return view('public.profil', compact('mahasiswa'));
    }

    /**
     * [Tambahan di Luar Modul] Verifikasi keaslian nomor sertifikat publik untuk rekruter/panitia beasiswa.
     * Hanya menampilkan dokumen yang telah berstatus DISETUJUI oleh BAAK ITB.
     */
    public function cekSertifikat(Request $request): View
    {
        $nomor = strtoupper(trim((string) $request->query('nomor', '')));
        $hasil = null;
        $qrCodeSvg = null;

        if ($nomor !== '') {
            $hasil = Sertifikat::disetujui()
                ->with(['mahasiswa.user', 'mahasiswa.programStudi', 'kategori', 'verifikasiTerakhir.admin'])
                ->whereRaw('UPPER(nomor_sertifikat) = ?', [$nomor])
                ->first();

            if ($hasil) {
                $qrCodeSvg = $this->qrCode->svgDataUri(
                    route('cek.sertifikat', ['nomor' => $hasil->nomor_sertifikat]),
                    4
                );
            }
        }

        $contohNomor = Sertifikat::disetujui()
            ->latest('tanggal_terbit')
            ->limit(3)
            ->pluck('nomor_sertifikat');

        return view('public.cek-sertifikat', compact('nomor', 'hasil', 'qrCodeSvg', 'contohNomor'));
    }

    private function loadProfilPublik(Mahasiswa $mahasiswa): Mahasiswa
    {
        return $mahasiswa->load([
            'user',
            'programStudi',
            'dosen.user',
            // Hanya memuat sertifikat berstatus DISETUJUI untuk tampilan publik
            'sertifikatDisetujui' => fn ($q) => $q->with(['kategori', 'verifikasiTerakhir.admin'])->latest('tanggal_terbit'),
            'portofolios' => fn ($q) => $q->orderByDesc('tahun')->latest(),
            'keahlians' => fn ($q) => $q->orderByRaw("CASE tingkat WHEN 'Mahir' THEN 1 WHEN 'Menengah' THEN 2 ELSE 3 END")->orderBy('nama_keahlian'),
            'pengalamans' => fn ($q) => $q->orderByDesc('tanggal_mulai'),
        ]);
    }
}
