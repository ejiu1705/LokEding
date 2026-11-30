@php
    $user = auth()->user();
@endphp

<div class="d-flex flex-column h-100">
    <div class="px-3 py-3 border-bottom d-flex align-items-center justify-content-between"
         style="border-color: rgba(91, 147, 164, 0.22) !important;">
        <a href="{{ route('home') }}" class="text-decoration-none">
            <x-brand-mark :light="true" :size="32" />
        </a>
        <span class="badge font-mono-tabular text-uppercase"
              style="background: rgba(208, 235, 226, 0.14); color: var(--itb-mint); font-size: 0.65rem;">
            {{ $user?->getRoleNames()->first() ?? 'USER' }}
        </span>
    </div>

    <div class="flex-grow-1 py-2">
        @role('admin')
            <div class="lok-sidebar-section">Panel BAAK / Admin</div>
            <a href="{{ route('admin.dashboard') }}" class="lok-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span>Dashboard Kampus</span>
            </a>
            @can('verifikasi-sertifikat')
                <a href="{{ route('admin.verifikasi.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}">
                    <i class="bi bi-patch-check"></i><span>Verifikasi Sertifikat</span>
                </a>
            @endcan
            @can('kelola-kategori')
                <a href="{{ route('admin.kategori.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i><span>Kategori Sertifikat</span>
                </a>
            @endcan
            @can('kelola-prodi')
                <a href="{{ route('admin.prodi.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.prodi.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i><span>Program Studi</span>
                </a>
            @endcan
            @can('kelola-pengguna')
                <a href="{{ route('admin.pengguna.index') }}" class="lok-sidebar-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i><span>Kelola Pengguna</span>
                </a>
            @endcan
        @endrole

        @role('dosen')
            <div class="lok-sidebar-section">Panel Dosen Wali</div>
            <a href="{{ route('dosen.dashboard') }}" class="lok-sidebar-link {{ request()->routeIs('dosen.dashboard') || request()->routeIs('dosen.bimbingan.*') ? 'active' : '' }}">
                <i class="bi bi-mortarboard"></i><span>Mahasiswa Bimbingan</span>
            </a>
        @endrole

        @role('mahasiswa')
            <div class="lok-sidebar-section">Ruang Mahasiswa</div>
            <a href="{{ route('mahasiswa.dashboard') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i><span>Dashboard Saya</span>
            </a>
            <a href="{{ route('mahasiswa.profil.edit') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.profil.*') ? 'active' : '' }}">
                <i class="bi bi-person-vcard"></i><span>Profil Akademik</span>
            </a>
            <a href="{{ route('mahasiswa.sertifikat.index') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.sertifikat.*') ? 'active' : '' }}">
                <i class="bi bi-award"></i><span>Sertifikat Saya</span>
            </a>
            <a href="{{ route('mahasiswa.portofolio.index') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.portofolio.*') ? 'active' : '' }}">
                <i class="bi bi-kanban"></i><span>Portofolio Karya</span>
            </a>
            <a href="{{ route('mahasiswa.keahlian.index') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.keahlian.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i><span>Keahlian</span>
            </a>
            <a href="{{ route('mahasiswa.pengalaman.index') }}" class="lok-sidebar-link {{ request()->routeIs('mahasiswa.pengalaman.*') ? 'active' : '' }}">
                <i class="bi bi-briefcase"></i><span>Pengalaman</span>
            </a>
            @if ($user?->mahasiswa)
                <div class="lok-sidebar-section">Publikasi</div>
                <a href="{{ route('profil.publik.nim', $user->mahasiswa->nim) }}" target="_blank" rel="noopener" class="lok-sidebar-link">
                    <i class="bi bi-box-arrow-up-right"></i><span>Lihat Profil Publik</span>
                </a>
            @endif
        @endrole

        <div class="lok-sidebar-section">Akses Kampus</div>
        <a href="{{ route('direktori.index') }}" class="lok-sidebar-link {{ request()->routeIs('direktori.*') ? 'active' : '' }}">
            <i class="bi bi-search"></i><span>Direktori Mahasiswa</span>
        </a>
        <a href="{{ route('api.explorer') }}" class="lok-sidebar-link {{ request()->routeIs('api.explorer') ? 'active' : '' }}">
            <i class="bi bi-braces-asterisk"></i><span>Eksplorasi API v1</span>
        </a>
    </div>

    <div class="p-3 border-top" style="border-color: rgba(91, 147, 164, 0.22) !important;">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div class="lok-avatar" style="width: 36px; height: 36px; font-size: 0.8rem;">
                {{ mb_strtoupper(mb_substr($user?->name ?? 'U', 0, 2)) }}
            </div>
            <div class="text-truncate">
                <div class="small fw-semibold text-white text-truncate">{{ $user?->name }}</div>
                <div class="text-truncate font-mono-tabular" style="font-size: 0.7rem; color: rgba(208, 235, 226, 0.72);">
                    {{ $user?->email }}
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2"
                    style="background: rgba(208, 235, 226, 0.1); border: 1px solid rgba(208, 235, 226, 0.22); color: var(--itb-mint);">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar Sesi</span>
            </button>
        </form>
    </div>
</div>
