<?php

namespace App\View\Composers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Sertifikat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Menghitung angka & daftar notifikasi aksi/permintaan tertunda pada sidebar dan lonceng topbar.
 * Di-cache per request memakai once() dan bebas N+1 Lazy Loading.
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

            // Lonceng Topbar & Avatar Sidebar
            'avatar_url' => null,
            'notif_total' => 0,
            'notif_tone' => 'pending',
            'notif_items' => [],
        ];

        $user = Auth::user();
        if (! $user) {
            return $data;
        }

        if ($user->hasRole('admin')) {
            $menunggu = Sertifikat::menunggu()->count();
            $tanpaDosen = Mahasiswa::whereHas('user', fn ($u) => $u->role('mahasiswa'))
                ->whereNull('dosen_id')
                ->count();

            $data['admin_verifikasi_menunggu'] = $menunggu;
            $data['admin_tanpa_dosen'] = $tanpaDosen;
            $data['admin_total_permintaan'] = $menunggu + $tanpaDosen;
            $data['notif_total'] = $menunggu + $tanpaDosen;
            $data['notif_tone'] = $menunggu > 0 ? 'alert' : 'pending';

            $antrean = Sertifikat::menunggu()
                ->with(['mahasiswa.user'])
                ->latest()
                ->limit(5)
                ->get();

            foreach ($antrean as $srt) {
                $data['notif_items'][] = [
                    'tone' => 'alert',
                    'icon' => 'bi-patch-check',
                    'title' => Str::limit($srt->judul, 46),
                    'meta' => $srt->nomor_sertifikat.' · '.$srt->mahasiswa->user->name,
                    'url' => route('admin.verifikasi.show', $srt),
                ];
            }

            if ($tanpaDosen > 0) {
                $data['notif_items'][] = [
                    'tone' => 'pending',
                    'icon' => 'bi-person-exclamation',
                    'title' => "{$tanpaDosen} mahasiswa belum memiliki dosen wali",
                    'meta' => 'Tetapkan perwalian melalui Kelola Pengguna',
                    'url' => route('admin.pengguna.index', ['role' => 'mahasiswa', 'tanpa_dosen' => 1]),
                ];
            }
        }

        if ($user->hasRole('dosen')) {
            $dosen = Dosen::where('user_id', $user->id)->first();
            $dosenId = $dosen?->id;
            $data['avatar_url'] = $dosen?->fotoUrl();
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
                $data['notif_total'] = $menunggu + $ditolak;
                $data['notif_tone'] = $ditolak > 0 ? 'alert' : 'pending';

                $perhatian = Sertifikat::whereIn('status_verifikasi', [Sertifikat::STATUS_DITOLAK, Sertifikat::STATUS_MENUNGGU])
                    ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosenId))
                    ->with(['mahasiswa.user'])
                    ->latest()
                    ->limit(5)
                    ->get();

                foreach ($perhatian as $srt) {
                    $data['notif_items'][] = [
                        'tone' => $srt->status_verifikasi === Sertifikat::STATUS_DITOLAK ? 'alert' : 'pending',
                        'icon' => $srt->status_verifikasi === Sertifikat::STATUS_DITOLAK ? 'bi-exclamation-octagon' : 'bi-hourglass-split',
                        'title' => $srt->mahasiswa->user->name.' · '.Str::limit($srt->judul, 36),
                        'meta' => strtoupper($srt->status_verifikasi).' · '.$srt->nomor_sertifikat,
                        'url' => route('dosen.bimbingan.show', $srt->mahasiswa_id),
                    ];
                }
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
                $data['avatar_url'] = $mhs->fotoUrl();
                $data['mhs_catatan_baru'] = $mhs->catatan_belum_dibaca_count;
                $data['mhs_sertifikat_ditolak'] = $mhs->ditolak_count;
                $data['mhs_sertifikat_menunggu'] = $mhs->menunggu_count;
                $data['mhs_profil_belum_lengkap'] = collect($kelengkapan['item'])->where('selesai', false)->count();

                $data['notif_total'] = $mhs->ditolak_count + $mhs->catatan_belum_dibaca_count;
                $data['notif_tone'] = $mhs->ditolak_count > 0 ? 'alert' : 'info';

                if ($mhs->ditolak_count > 0) {
                    $ditolakList = $mhs->sertifikats()->ditolak()->latest()->limit(3)->get();
                    foreach ($ditolakList as $srt) {
                        $data['notif_items'][] = [
                            'tone' => 'alert',
                            'icon' => 'bi-x-octagon',
                            'title' => 'Perlu Revisi: '.Str::limit($srt->judul, 40),
                            'meta' => $srt->nomor_sertifikat.' · Klik untuk perbaiki',
                            'url' => route('mahasiswa.sertifikat.edit', $srt),
                        ];
                    }
                }

                if ($mhs->catatan_belum_dibaca_count > 0) {
                    $catatanBaru = $mhs->catatanPembimbings()
                        ->whereNull('dibaca_pada')
                        ->with('dosen.user')
                        ->latest()
                        ->limit(3)
                        ->get();
                    foreach ($catatanBaru as $cat) {
                        $data['notif_items'][] = [
                            'tone' => 'info',
                            'icon' => 'bi-chat-left-text',
                            'title' => 'Catatan Baru ('.$cat->kategori_catatan.')',
                            'meta' => ($cat->dosen?->user?->name ?? 'Dosen Wali').' · '.Str::limit($cat->isi_catatan, 40),
                            'url' => route('mahasiswa.dashboard'),
                        ];
                    }
                }
            }
        }

        return $data;
    }
}
