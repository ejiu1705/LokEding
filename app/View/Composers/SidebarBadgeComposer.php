<?php

namespace App\View\Composers;

use App\Models\Dosen;
use App\Models\Kategori;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\Sertifikat;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Menyediakan angka notifikasi real-time pada setiap menu sidebar sesuai peran & fungsinya
 * tanpa memicu N+1 Lazy Loading (di-cache per request menggunakan once()).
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
            'direktori_total' => Mahasiswa::count(),
            'admin_menunggu' => 0,
            'admin_kategori' => 0,
            'admin_prodi' => 0,
            'admin_tanpa_dosen' => 0,
            'admin_pengguna' => 0,
            'dosen_bimbingan_menunggu' => 0,
            'dosen_bimbingan_total' => 0,
            'mhs_nim' => null,
            'mhs_ditolak' => 0,
            'mhs_menunggu' => 0,
            'mhs_disetujui' => 0,
            'mhs_catatan' => 0,
            'mhs_profil_kurang' => 0,
            'mhs_portofolio' => 0,
            'mhs_keahlian' => 0,
            'mhs_pengalaman' => 0,
        ];

        $user = Auth::user();
        if (! $user) {
            return $data;
        }

        if ($user->hasRole('admin')) {
            $data['admin_menunggu'] = Sertifikat::menunggu()->count();
            $data['admin_kategori'] = Kategori::count();
            $data['admin_prodi'] = ProgramStudi::count();
            $data['admin_tanpa_dosen'] = Mahasiswa::whereNull('dosen_id')->count();
            $data['admin_pengguna'] = User::count();
        }

        if ($user->hasRole('dosen')) {
            $dosenId = Dosen::where('user_id', $user->id)->value('id');
            if ($dosenId) {
                $data['dosen_bimbingan_total'] = Mahasiswa::where('dosen_id', $dosenId)->count();
                $data['dosen_bimbingan_menunggu'] = Sertifikat::menunggu()
                    ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosenId))
                    ->count();
            }
        }

        if ($user->hasRole('mahasiswa')) {
            $mhs = Mahasiswa::where('user_id', $user->id)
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
                ->first();

            if ($mhs) {
                $kelengkapan = $mhs->ringkasanKelengkapan(
                    $mhs->sertifikats_count,
                    $mhs->portofolios_count,
                    $mhs->keahlians_count,
                    $mhs->pengalamans_count
                );

                $data['mhs_nim'] = $mhs->nim;
                $data['mhs_disetujui'] = $mhs->disetujui_count;
                $data['mhs_menunggu'] = $mhs->menunggu_count;
                $data['mhs_ditolak'] = $mhs->ditolak_count;
                $data['mhs_catatan'] = $mhs->catatan_pembimbings_count;
                $data['mhs_profil_kurang'] = collect($kelengkapan['item'])->where('selesai', false)->count();
                $data['mhs_portofolio'] = $mhs->portofolios_count;
                $data['mhs_keahlian'] = $mhs->keahlians_count;
                $data['mhs_pengalaman'] = $mhs->pengalamans_count;
            }
        }

        return $data;
    }
}
