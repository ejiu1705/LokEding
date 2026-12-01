<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Sertifikat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $mahasiswa = $request->user()
            ->mahasiswa()
            ->with(['user', 'programStudi', 'dosen.user'])
            ->withCount([
                'sertifikats',
                'sertifikats as sertifikat_disetujui_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DISETUJUI),
                'sertifikats as sertifikat_menunggu_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_MENUNGGU),
                'sertifikats as sertifikat_ditolak_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DITOLAK),
                'portofolios',
                'keahlians',
                'pengalamans',
            ])
            ->firstOrFail();

        $sertifikatTerbaru = $mahasiswa->sertifikats()
            ->with(['kategori', 'verifikasiTerakhir.admin'])
            ->latest()
            ->limit(5)
            ->get();

        $catatanPembimbing = $mahasiswa->catatanPembimbings()
            ->with(['dosen.user'])
            ->latest()
            ->limit(10)
            ->get();

        // Tandai SELURUH catatan belum dibaca milik mahasiswa agar badge tidak nyangkut jika > 4 catatan
        $catatanBelumDibacaIds = $mahasiswa->catatanPembimbings()
            ->whereNull('dibaca_pada')
            ->pluck('id');

        if ($catatanBelumDibacaIds->isNotEmpty()) {
            $mahasiswa->catatanPembimbings()
                ->whereIn('id', $catatanBelumDibacaIds)
                ->update(['dibaca_pada' => now()]);
        }

        $kelengkapan = $mahasiswa->ringkasanKelengkapan(
            $mahasiswa->sertifikats_count,
            $mahasiswa->portofolios_count,
            $mahasiswa->keahlians_count,
            $mahasiswa->pengalamans_count
        );

        return view('mahasiswa.dashboard', compact(
            'mahasiswa',
            'sertifikatTerbaru',
            'catatanPembimbing',
            'catatanBelumDibacaIds',
            'kelengkapan'
        ));
    }
}
