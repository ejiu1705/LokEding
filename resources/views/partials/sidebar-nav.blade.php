@php
    $user = auth()->user();
    $roleName = $user?->getRoleNames()->first();
@endphp

<div class="d-flex flex-column h-100">
    {{-- Header Brand Sidebar --}}
    <div class="lok-sidebar-header px-3 py-3 border-bottom d-flex align-items-center justify-content-between gap-2"
         style="border-color: rgba(91, 147, 164, 0.22) !important; min-height: 68px;">
        <a href="{{ route('home') }}" class="text-decoration-none d-flex align-items-center overflow-hidden">
            <x-brand-mark :light="true" :size="36" :compact="true" />
        </a>
        @if ($roleName)
            <span class="badge font-mono-tabular text-uppercase lok-sidebar-label"
                  style="background: rgba(208, 235, 226, 0.14); color: var(--itb-mint); border: 1px solid rgba(208, 235, 226, 0.24); font-size: 0.64rem; padding: 0.3rem 0.45rem;">
                {{ $roleName }}
            </span>
        @else
            <span class="badge font-mono-tabular text-uppercase lok-sidebar-label"
                  style="background: rgba(91, 147, 164, 0.2); color: var(--itb-mint); border: 1px solid rgba(91, 147, 164, 0.35); font-size: 0.64rem; padding: 0.3rem 0.45rem;">
                PUBLIK
            </span>
        @endif
    </div>

    {{-- Navigasi Utama --}}
    <div class="flex-grow-1 py-2 overflow-y-auto">
        {{-- Bagian Eksplorasi Publik (Selalu tampil untuk semua pengunjung & civitas) --}}
        <div class="lok-sidebar-section lok-sidebar-label">Eksplorasi ITB</div>
        <a href="{{ route('home') }}" class="lok-sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}" title="Beranda Kampus">
            <i class="bi bi-compass"></i>
            <span class="lok-sidebar-label">Beranda Kampus</span>
        </a>
        <a href="{{ route('direktori.index') }}" class="lok-sidebar-link {{ request()->routeIs('direktori.*') || request()->routeIs('profil.publik.*') ? 'active' : '' }}" title="Direktori Mahasiswa">
            <i class="bi bi-people"></i>
            <span class="lok-sidebar-label">Direktori Mahasiswa</span>
        </a>
        <a href="{{ route('api.explorer') }}" class="lok-sidebar-link {{ request()->routeIs('api.explorer') ? 'active' : '' }}" title="REST API v1">
            <i class="bi bi-braces-asterisk"></i>
            <span class="lok-sidebar-label">REST API v1</span>
        </a>

        @auth
            @role('admin')
                <div class="lok-sidebar-section lok-sidebar-label">Panel Admin BAAK</div>
                <a href="{{ route('admin.dashboard') }}" class="lok-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard Kampus">
                    <i class="bi bi-speedometer2"></i>
                    <span class="lok-sidebar-label">Dashboard Kampus</span>
                </a>
                @can('verifikasi-sertifikat')
                    <a href="{{ route('admin.verifikasi.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}" title="Verifikasi Sertifikat">
                        <i class="bi bi-patch-check"></i>
                        <span class="lok-sidebar-label">Verifikasi Sertifikat</span>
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
                    <a href="{{ route('admin.pengguna.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}" title="Kelola Pengguna">
                        <i class="bi bi-person-gear"></i>
                        <span class="lok-sidebar-label">Kelola Pengguna</span>
                    </a>
                @endcan
            @endrole

            @role('dosen')
                <div class="lok-sidebar-section lok-sidebar-label">Panel Dosen Wali</div>
                <a href="{{ route('dosen.dashboard') }}" class="lok-sidebar-link {{ request()->routeIs('dosen.dashboard') || request()->routeIs('dosen.bimbingan.*') ? 'active' : '' }}" title="Mahasiswa Bimbingan">
                    <i class="bi bi-mortarboard"></i>
                    <span class="lok-sidebar-label">Mahasiswa Bimbingan</span>
                </a>
            @endrole

            @role('mahasiswa')
                <div class="lok-sidebar-section lok-sidebar-label">Ruang Mahasiswa</div>
                <a href="{{ route('mahasiswa.dashboard') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}" title="Dashboard Saya">
                    <i class="bi bi-grid-1x2"></i>
                    <span class="lok-sidebar-label">Dashboard Saya</span>
                </a>
                <a href="{{ route('mahasiswa.profil.edit') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.profil.*') ? 'active' : '' }}" title="Profil Akademik">
                    <i class="bi bi-person-vcard"></i>
                    <span class="lok-sidebar-label">Profil Akademik</span>
                </a>
                <a href="{{ route('mahasiswa.sertifikat.index') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.sertifikat.*') ? 'active' : '' }}" title="Sertifikat Saya">
                    <i class="bi bi-award"></i>
                    <span class="lok-sidebar-label">Sertifikat Saya</span>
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
                @if ($user?->mahasiswa)
                    <a href="{{ route('profil.publik.nim', $user->mahasiswa->nim) }}" target="_blank" rel="noopener" class="lok-sidebar-link" title="Buka Profil Publik">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span class="lok-sidebar-label">Profil Publik Saya</span>
                    </a>
                @endif
            @endrole
        @else
            <div class="lok-sidebar-section lok-sidebar-label">Portal Civitas</div>
            <a href="{{ route('login') }}" class="lok-sidebar-link {{ request()->routeIs('login') ? 'active' : '' }}" title="Masuk Portal">
                <i class="bi bi-box-arrow-in-right"></i>
                <span class="lok-sidebar-label">Masuk Portal</span>
            </a>
            <a href="{{ route('register') }}" class="lok-sidebar-link {{ request()->routeIs('register') ? 'active' : '' }}" title="Daftar Mahasiswa">
                <i class="bi bi-person-plus"></i>
                <span class="lok-sidebar-label">Daftar Mahasiswa</span>
            </a>

            {{-- Info Kampus Compact di Sidebar untuk Pengunjung --}}
            <div class="mx-3 mt-3 p-3 rounded-3 lok-sidebar-label"
                 style="background: rgba(43, 73, 99, 0.34); border: 1px solid rgba(91, 147, 164, 0.25);">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="lok-live-dot"></span>
                    <span class="font-mono-tabular fw-semibold" style="font-size: 0.68rem; color: var(--itb-mint); letter-spacing: 0.06em;">
                        BAAK TERVERIFIKASI
                    </span>
                </div>
                <p class="mb-0" style="font-size: 0.74rem; color: rgba(220, 231, 236, 0.8); line-height: 1.45;">
                    Seluruh sertifikat pada profil publik <code>/m/{nim}</code> telah divalidasi resmi oleh staf BAAK ITB.
                </p>
            </div>
        @endauth
    </div>

    {{-- Footer Akun Sidebar --}}
    <div class="p-3 border-top" style="border-color: rgba(91, 147, 164, 0.22) !important;">
        @auth
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="lok-avatar" style="width: 36px; height: 36px; font-size: 0.8rem;">
                    {{ mb_strtoupper(mb_substr($user?->name ?? 'U', 0, 2)) }}
                </div>
                <div class="text-truncate lok-sidebar-label">
                    <div class="small fw-semibold text-white text-truncate">{{ $user?->name }}</div>
                    <div class="text-truncate font-mono-tabular" style="font-size: 0.7rem; color: rgba(208, 235, 226, 0.72);">
                        {{ $user?->email }}
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2"
                        title="Keluar Sesi"
                        style="background: rgba(208, 235, 226, 0.1); border: 1px solid rgba(208, 235, 226, 0.22); color: var(--itb-mint);">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="lok-sidebar-label">Keluar Sesi</span>
                </button>
            </form>
        @else
            <div class="d-grid gap-2">
                <a href="{{ route('login') }}" class="btn btn-mint btn-sm d-flex align-items-center justify-content-center gap-2" title="Masuk">
                    <i class="bi bi-shield-lock"></i>
                    <span class="lok-sidebar-label">Masuk Civitas</span>
                </a>
                <a href="{{ route('register') }}" class="btn btn-sm d-flex align-items-center justify-content-center gap-2 lok-sidebar-label"
                   style="background: rgba(208, 235, 226, 0.08); border: 1px solid rgba(208, 235, 226, 0.22); color: var(--itb-mint);">
                    <i class="bi bi-person-plus"></i>
                    <span>Daftar Mahasiswa</span>
                </a>
            </div>
        @endauth
    </div>
</div>
