@php
    $user = auth()->user();
    $roleName = $user?->getRoleNames()->first();
    $b = $sidebarBadges ?? [];
    $mhsProfilAktif = $user?->hasRole('mahasiswa') && (
        request()->routeIs('mahasiswa.profil.edit')
        || (request()->routeIs('profil.publik.nim') && (string) request()->route('nim') === (string) ($b['mhs_nim'] ?? ''))
        || (request()->routeIs('profil.publik.slug') && (string) request()->route('slug') === (string) ($b['mhs_slug'] ?? ''))
    );
    $direktoriAktif = request()->routeIs('direktori.*') || (request()->routeIs('profil.publik.*') && ! $mhsProfilAktif);
@endphp

<div class="d-flex flex-column h-100" style="min-height: 0;">
    <div class="lok-sidebar-header px-3 py-3 border-bottom d-flex align-items-center justify-content-between gap-2 flex-shrink-0"
         style="border-color: rgba(91, 147, 164, 0.22) !important; min-height: 64px;">
        <a href="{{ $user ? route($user->dashboardRouteName()) : route('home') }}" class="text-decoration-none d-flex align-items-center min-w-0">
            <x-brand-mark :light="true" :size="32" :compact="true" />
        </a>
    </div>

    <div class="flex-grow-1 py-2 lok-sidebar-scroll" data-lenis-prevent>
        @guest
            <div class="lok-sidebar-section lok-sidebar-label">Navigasi</div>
            <a href="{{ route('home') }}" class="lok-sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}" title="Beranda Kampus">
                <i class="bi bi-compass"></i>
                <span class="lok-sidebar-label">Beranda Kampus</span>
            </a>
            <a href="{{ route('direktori.index') }}" class="lok-sidebar-link {{ request()->routeIs('direktori.*') || request()->routeIs('profil.publik.*') ? 'active' : '' }}" title="Direktori Mahasiswa">
                <i class="bi bi-people"></i>
                <span class="lok-sidebar-label">Direktori Mahasiswa</span>
            </a>
            <a href="{{ route('cek.sertifikat') }}" class="lok-sidebar-link {{ request()->routeIs('cek.sertifikat') ? 'active' : '' }}" title="Cek Keaslian Sertifikat">
                <i class="bi bi-shield-check"></i>
                <span class="lok-sidebar-label">Cek Sertifikat</span>
            </a>
        @endguest

        @auth
            @role('admin')
                @php
                    $adminVerifMenunggu = (int) ($b['admin_verifikasi_menunggu'] ?? 0);
                    $adminTanpaDosen = (int) ($b['admin_tanpa_dosen'] ?? 0);
                    $adminTotalPermintaan = (int) ($b['admin_total_permintaan'] ?? 0);
                @endphp
                <div class="lok-sidebar-section lok-sidebar-label">Panel Admin BAAK</div>
                <a href="{{ route('admin.dashboard') }}" class="lok-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   title="Dashboard Kampus{{ $adminTotalPermintaan > 0 ? ' — ' . $adminTotalPermintaan . ' tugas menunggu' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span class="lok-sidebar-label">Dashboard Kampus</span>
                    @if ($adminTotalPermintaan > 0)
                        <span class="lok-nav-badge is-pending" title="{{ $adminTotalPermintaan }} permintaan menunggu tindakan">{{ $adminTotalPermintaan }}</span>
                    @endif
                </a>
                <a href="{{ route('direktori.index') }}" class="lok-sidebar-link {{ $direktoriAktif ? 'active' : '' }}" title="Direktori Mahasiswa">
                    <i class="bi bi-people"></i>
                    <span class="lok-sidebar-label">Direktori Mahasiswa</span>
                </a>
                @can('verifikasi-sertifikat')
                    <a href="{{ route('admin.verifikasi.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.verifikasi.index') || request()->routeIs('admin.verifikasi.show') ? 'active' : '' }}"
                       title="Verifikasi Sertifikat{{ $adminVerifMenunggu > 0 ? ' — ' . $adminVerifMenunggu . ' permintaan persetujuan' : '' }}">
                        <i class="bi bi-patch-check"></i>
                        <span class="lok-sidebar-label">Verifikasi Sertifikat</span>
                        @if ($adminVerifMenunggu > 0)
                            <span class="lok-nav-badge is-alert" title="{{ $adminVerifMenunggu }} permintaan persetujuan sertifikat masuk">{{ $adminVerifMenunggu }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.verifikasi.riwayat') }}" class="lok-sidebar-link {{ request()->routeIs('admin.verifikasi.riwayat') ? 'active' : '' }}" title="Riwayat Audit Verifikasi">
                        <i class="bi bi-clock-history"></i>
                        <span class="lok-sidebar-label">Riwayat Verifikasi</span>
                    </a>
                @endcan
                @can('kelola-kategori')
                    <a href="{{ route('admin.kategori.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" title="Kategori Sertifikat">
                        <i class="bi bi-tags"></i>
                        <span class="lok-sidebar-label">Kategori Sertifikat</span>
                    </a>
                @endcan
                @can('kelola-prodi')
                    <a href="{{ route('admin.prodi.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.prodi.*') ? 'active' : '' }}" title="Program Studi">
                        <i class="bi bi-building"></i>
                        <span class="lok-sidebar-label">Program Studi</span>
                    </a>
                @endcan
                @can('kelola-pengguna')
                    <a href="{{ route('admin.pengguna.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
                       title="Kelola Pengguna{{ $adminTanpaDosen > 0 ? ' — ' . $adminTanpaDosen . ' mahasiswa belum punya dosen wali' : '' }}">
                        <i class="bi bi-person-gear"></i>
                        <span class="lok-sidebar-label">Kelola Pengguna</span>
                        @if ($adminTanpaDosen > 0)
                            <span class="lok-nav-badge is-pending" title="{{ $adminTanpaDosen }} mahasiswa membutuhkan penetapan dosen pembimbing">{{ $adminTanpaDosen }}</span>
                        @endif
                    </a>
                @endcan
                <a href="{{ route('admin.profil.edit') }}" class="lok-sidebar-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}" title="Profil Admin">
                    <i class="bi bi-person-badge"></i>
                    <span class="lok-sidebar-label">Profil Admin</span>
                </a>
            @endrole

            @role('dosen')
                @php
                    $dosenPerhatian = (int) ($b['dosen_bimbingan_perhatian'] ?? 0);
                    $dosenMenunggu = (int) ($b['dosen_bimbingan_menunggu'] ?? 0);
                    $dosenDitolak = (int) ($b['dosen_bimbingan_ditolak'] ?? 0);
                @endphp
                <div class="lok-sidebar-section lok-sidebar-label">Panel Dosen Wali</div>
                <a href="{{ route('dosen.dashboard') }}" class="lok-sidebar-link {{ request()->routeIs('dosen.dashboard') || request()->routeIs('dosen.bimbingan.*') ? 'active' : '' }}"
                   title="Mahasiswa Bimbingan{{ $dosenPerhatian > 0 ? ' — ' . $dosenMenunggu . ' menunggu, ' . $dosenDitolak . ' perlu revisi' : '' }}">
                    <i class="bi bi-mortarboard"></i>
                    <span class="lok-sidebar-label">Mahasiswa Bimbingan</span>
                    @if ($dosenPerhatian > 0)
                        <span class="lok-nav-badge {{ $dosenDitolak > 0 ? 'is-alert' : 'is-pending' }}"
                              title="{{ $dosenMenunggu }} sertifikat menunggu verifikasi & {{ $dosenDitolak }} perlu revisi">
                            {{ $dosenPerhatian }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('direktori.index') }}" class="lok-sidebar-link {{ $direktoriAktif ? 'active' : '' }}" title="Direktori Mahasiswa">
                    <i class="bi bi-people"></i>
                    <span class="lok-sidebar-label">Direktori Mahasiswa</span>
                </a>
                <a href="{{ route('dosen.catatan.index') }}" class="lok-sidebar-link {{ request()->routeIs('dosen.catatan.*') ? 'active' : '' }}" title="Riwayat Catatan">
                    <i class="bi bi-journal-text"></i>
                    <span class="lok-sidebar-label">Riwayat Catatan</span>
                </a>
                <a href="{{ route('dosen.laporan.index') }}" class="lok-sidebar-link {{ request()->routeIs('dosen.laporan.*') ? 'active' : '' }}" title="Laporan Progres">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span class="lok-sidebar-label">Laporan Progres</span>
                </a>
                <a href="{{ route('dosen.profil.edit') }}" class="lok-sidebar-link {{ request()->routeIs('dosen.profil.*') ? 'active' : '' }}" title="Profil Dosen">
                    <i class="bi bi-person-badge"></i>
                    <span class="lok-sidebar-label">Profil Dosen</span>
                </a>
            @endrole

            @role('mahasiswa')
                @php
                    $mhsCatatanBaru = (int) ($b['mhs_catatan_baru'] ?? 0);
                    $mhsDitolak = (int) ($b['mhs_sertifikat_ditolak'] ?? 0);
                    $mhsMenunggu = (int) ($b['mhs_sertifikat_menunggu'] ?? 0);
                    $mhsProfilKurang = (int) ($b['mhs_profil_belum_lengkap'] ?? 0);
                @endphp
                <div class="lok-sidebar-section lok-sidebar-label">Ruang Mahasiswa</div>
                <a href="{{ route('mahasiswa.dashboard') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}"
                   title="Dashboard Saya{{ $mhsCatatanBaru > 0 ? ' — ' . $mhsCatatanBaru . ' catatan pembimbing belum dibaca' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    <span class="lok-sidebar-label">Dashboard Saya</span>
                    @if ($mhsCatatanBaru > 0)
                        <span class="lok-nav-badge is-info" title="{{ $mhsCatatanBaru }} catatan pembimbing baru belum dibaca">{{ $mhsCatatanBaru }}</span>
                    @endif
                </a>
                <a href="{{ route('direktori.index') }}" class="lok-sidebar-link {{ $direktoriAktif ? 'active' : '' }}" title="Direktori Mahasiswa">
                    <i class="bi bi-people"></i>
                    <span class="lok-sidebar-label">Direktori Mahasiswa</span>
                </a>
                @php
                    $mhsProfilUrl = ! empty($b['mhs_nim']) ? route('profil.publik.nim', $b['mhs_nim']) : route('mahasiswa.profil.edit');
                @endphp
                <a href="{{ $mhsProfilUrl }}" class="lok-sidebar-link {{ $mhsProfilAktif ? 'active' : '' }}"
                   title="Profil Saya{{ $mhsProfilKurang > 0 ? ' — ' . $mhsProfilKurang . ' bagian belum lengkap' : '' }}">
                    <i class="bi bi-person-vcard"></i>
                    <span class="lok-sidebar-label">Profil Saya</span>
                    @if ($mhsProfilKurang > 0)
                        <span class="lok-nav-badge is-pending" title="{{ $mhsProfilKurang }} bagian profil belum dilengkapi">{{ $mhsProfilKurang }}</span>
                    @endif
                </a>
                <a href="{{ route('mahasiswa.sertifikat.index') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.sertifikat.*') ? 'active' : '' }}"
                   title="Sertifikat Saya{{ $mhsDitolak > 0 ? ' — ' . $mhsDitolak . ' ditolak perlu revisi' : ($mhsMenunggu > 0 ? ' — ' . $mhsMenunggu . ' menunggu verifikasi' : '') }}">
                    <i class="bi bi-award"></i>
                    <span class="lok-sidebar-label">Sertifikat Saya</span>
                    @if ($mhsDitolak > 0)
                        <span class="lok-nav-badge is-alert" title="{{ $mhsDitolak }} sertifikat ditolak — butuh perbaikan & unggah ulang">{{ $mhsDitolak }}</span>
                    @elseif ($mhsMenunggu > 0)
                        <span class="lok-nav-badge is-pending" title="{{ $mhsMenunggu }} sertifikat sedang menunggu verifikasi BAAK">{{ $mhsMenunggu }}</span>
                    @endif
                </a>
                <a href="{{ route('mahasiswa.portofolio.index') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.portofolio.*') ? 'active' : '' }}" title="Portofolio Karya">
                    <i class="bi bi-kanban"></i>
                    <span class="lok-sidebar-label">Portofolio Karya</span>
                </a>
                <a href="{{ route('mahasiswa.keahlian.index') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.keahlian.*') ? 'active' : '' }}" title="Keahlian">
                    <i class="bi bi-sliders"></i>
                    <span class="lok-sidebar-label">Keahlian</span>
                </a>
                <a href="{{ route('mahasiswa.pengalaman.index') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.pengalaman.*') ? 'active' : '' }}" title="Pengalaman">
                    <i class="bi bi-briefcase"></i>
                    <span class="lok-sidebar-label">Pengalaman</span>
                </a>
                <a href="{{ route('mahasiswa.profil.cetak') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.profil.cetak*') ? 'active' : '' }}" title="Cetak CV / Portofolio PDF">
                    <i class="bi bi-printer"></i>
                    <span class="lok-sidebar-label">Cetak CV / PDF</span>
                </a>
            @endrole
        @endauth
    </div>

    <div class="p-3 border-top flex-shrink-0" style="border-color: rgba(91, 147, 164, 0.22) !important;">
        @auth
            <div class="lok-sidebar-user-card lok-sidebar-footer-user mb-2">
                <div class="lok-avatar flex-shrink-0" style="width: 38px; height: 38px; font-size: 0.82rem;">
                    @if (! empty($b['avatar_url']))
                        <img src="{{ $b['avatar_url'] }}" alt="{{ $user?->name }}">
                    @else
                        {{ mb_strtoupper(mb_substr($user?->name ?? 'U', 0, 2)) }}
                    @endif
                </div>
                <div class="lok-sidebar-user-meta lok-sidebar-label">
                    <div class="lok-marquee" data-marquee title="{{ $user?->name }}">
                        <span class="lok-marquee-track small fw-semibold text-white">{{ $user?->name }}</span>
                    </div>
                    <div class="lok-marquee mt-1" data-marquee title="{{ $user?->email }}">
                        <span class="lok-marquee-track font-mono-tabular" style="font-size: 0.69rem; color: rgba(208, 235, 226, 0.78);">{{ $user?->email }}</span>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-1">
                <a href="{{ route('akun.password.edit') }}" class="btn btn-sm flex-shrink-0 d-inline-flex align-items-center justify-content-center lok-sidebar-label"
                   title="Ubah Kata Sandi"
                   style="background: rgba(91, 147, 164, 0.2); border: 1px solid rgba(91, 147, 164, 0.32); color: var(--itb-mint);">
                    <i class="bi bi-key"></i>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-grow-1">
                    @csrf
                    <button type="submit" class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2"
                            title="Keluar Sesi"
                            style="background: rgba(208, 235, 226, 0.1); border: 1px solid rgba(208, 235, 226, 0.22); color: var(--itb-mint);">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="lok-sidebar-label">Keluar Sesi</span>
                    </button>
                </form>
            </div>
        @else
            <div class="d-grid">
                <a href="{{ route('login') }}" class="btn btn-mint btn-sm d-flex align-items-center justify-content-center gap-2" title="Masuk Civitas">
                    <i class="bi bi-shield-lock"></i>
                    <span class="lok-sidebar-label">Masuk Civitas ITB</span>
                </a>
            </div>
        @endauth
    </div>
</div>
