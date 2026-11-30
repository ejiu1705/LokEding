<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Kategori;
use App\Models\Mahasiswa;
use App\Models\Portofolio;
use App\Models\ProgramStudi;
use App\Models\Sertifikat;
use App\Models\Verifikasi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistik = [
            'total_mahasiswa' => Mahasiswa::count(),
            'total_dosen' => Dosen::count(),
            'total_sertifikat' => Sertifikat::count(),
            'sertifikat_disetujui' => Sertifikat::disetujui()->count(),
            'sertifikat_menunggu' => Sertifikat::menunggu()->count(),
            'sertifikat_ditolak' => Sertifikat::ditolak()->count(),
            'total_portofolio' => Portofolio::count(),
            'total_prodi' => ProgramStudi::count(),
        ];

        $antreanMenunggu = Sertifikat::menunggu()
            ->with(['mahasiswa.user', 'mahasiswa.programStudi', 'kategori'])
            ->latest()
            ->limit(6)
            ->get();

        $distribusiKategori = Kategori::withCount([
            'sertifikats',
            'sertifikats as disetujui_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DISETUJUI),
        ])->orderByDesc('sertifikats_count')->get();

        $distribusiProdi = ProgramStudi::withCount(['mahasiswas', 'dosens'])
            ->orderByDesc('mahasiswas_count')
            ->get();

        $aktivitasVerifikasi = Verifikasi::with(['sertifikat.mahasiswa.user', 'admin'])
            ->latest('diverifikasi_pada')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'statistik',
            'antreanMenunggu',
            'distribusiKategori',
            'distribusiProdi',
            'aktivitasVerifikasi'
        ));
    }
}
