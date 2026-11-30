<?php

namespace App\View\Composers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Sertifikat;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Menghitung angka notifikasi aksi/permintaan tertunda pada sidebar sesuai peran & fungsi.
 * Hanya bernilai > 0 jika benar-benar ada permintaan persetujuan, revisi, perwalian kosong,
 * atau catatan pembimbing baru yang belum dibaca (hilang otomatis saat semua sudah beres).
 */
class SidebarBadgeComposer
{
    public function compose(View $view): void
    {
        $badges = once(fn (): array => $this->hitungNotifikasi());
        $view->with('sidebarBadges', $badges);
    }

    /**
     * @return array<string, mixed>
     */
    private function hitungNotifikasi(): array
    {
        $data = [
            // Admin
            'admin_verifikasi_menunggu' => 0,
            'admin_tanpa_dosen' => 0,
            'admin_total_permintaan' => 0,

            // Dosen
            'dosen_bimbingan_perhatian' => 0,
            'dosen_bimbingan_menunggu' => 0,
            'dosen_bimbingan_ditolak' => 0,

            // Mahasiswa
            'mhs_nim' => null,
            'mhs_catatan_baru' => 0,
            'mhs_sertifikat_ditolak' => 0,
            'mhs_sertifikat_menunggu' => 0,
            'mhs_profil_belum_lengkap' => 0,
        ];

        $user = Auth::user();
        if (! $user) {
            return $data;
        }

        if ($user->hasRole('admin')) {
            $menunggu = Sertifikat::menunggu()->count();
            $tanpaDosen = Mahasiswa::whereNull('dosen_id')->count();

            $data['admin_verifikasi_menunggu'] = $menunggu;
            $data['admin_tanpa_dosen'] = $tanpaDosen;
            $data['admin_total_permintaan'] = $menunggu + $tanpaDosen;
        }

        if ($user->hasRole('dosen')) {
            $dosenId = Dosen::where('user_id', $user->id)->value('id');
            if ($dosenId) {
                $menunggu = Sertifikat::menunggu()
                    ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosenId))
                    ->count();
                $ditolak = Sertifikat::ditolak()
                    ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosenId))
                    ->count();

                $data['dosen_bimbingan_menunggu'] = $menunggu;
                $data['dosen_bimbingan_ditolak'] = $ditolak;
                $data['dosen_bimbingan_perhatian'] = $menunggu + $ditolak;
            }
        }

        if ($user->hasRole('mahasiswa')) {
            $mhs = Mahasiswa::where('user_id', $user->id)
                ->withCount([
                    'sertifikats',
                    'sertifikats as menunggu_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_MENUNGGU),
                    'sertifikats as ditolak_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DITOLAK),
                    'portofolios',
                    'keahlians',
                    'pengalamans',
                    'catatanPembimbings as catatan_belum_dibaca_count' => fn ($q) => $q->whereNull('dibaca_pada'),
                ])
                ->first();

            if ($mhs) {
                $kelengkapan = $mhs->ringkasanKelengkapan(
                    $mhs->sertifikats_count,
                    $mhs->portofolios_count,
                    $mhs->keahlians_count,
                    $mhs->pengalamans_count
                );

                $data['mhs_nim'] = $mhs->nim;
                $data['mhs_catatan_baru'] = $mhs->catatan_belum_dibaca_count;
                $data['mhs_sertifikat_ditolak'] = $mhs->ditolak_count;
                $data['mhs_sertifikat_menunggu'] = $mhs->menunggu_count;
                $data['mhs_profil_belum_lengkap'] = collect($kelengkapan['item'])->where('selesai', false)->count();
            }
        }

        return $data;
    }
}
