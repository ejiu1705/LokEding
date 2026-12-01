<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LokEding — Institut Teknologi Bangkalan')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @stack('meta')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        document.documentElement.classList.add('js-ready');
        if (localStorage.getItem('lokSidebarCollapsed') === '1') {
            document.documentElement.classList.add('lok-sidebar-is-collapsed');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="lok-interactive-body">
    {{-- Kanvas Geometris Interaktif Latar Belakang [Tambahan di Luar Modul] --}}
    <canvas id="lokBgCanvas" class="lok-bg-canvas" aria-hidden="true"></canvas>

    <div class="lok-shell">
        {{-- Desktop Collapsible Sidebar (Menggantikan Navbar Atas) --}}
        <aside class="lok-sidebar lok-sidebar-desktop" id="lokDesktopSidebar" aria-label="Menu Navigasi Utama">
            @include('partials.sidebar-nav')
        </aside>

        {{-- Mobile/Tablet Offcanvas Drawer (< 992px) --}}
        <div class="offcanvas offcanvas-start border-0 p-0" tabindex="-1" id="lokMobileSidebar"
             aria-labelledby="lokMobileSidebarLabel" style="width: 274px; background: var(--itb-midnight);">
            <div class="visually-hidden" id="lokMobileSidebarLabel">Navigasi LokEding ITB</div>
            @include('partials.sidebar-nav')
        </div>

        {{-- Area Konten Utama --}}
        <div class="lok-main">
            <div class="lok-blueprint-accent-bar"></div>

            {{-- Slim Contextual Topbar (Kontrol Sidebar + Quick Search + Status Sesi) --}}
            <header class="lok-topbar d-flex align-items-center justify-content-between gap-2 gap-sm-3">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    {{-- Tombol Drawer Mobile --}}
                    <button class="btn btn-outline-slate btn-sm d-lg-none" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#lokMobileSidebar"
                            aria-controls="lokMobileSidebar" aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    {{-- Tombol Lipat/Bentang Sidebar Desktop --}}
                    <button class="btn btn-outline-slate btn-sm d-none d-lg-inline-flex align-items-center justify-content-center"
                            type="button" id="lokSidebarToggle" title="Lipat / Bentangkan Sidebar" aria-label="Lipat atau bentangkan sidebar">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>

                    {{-- Pencarian Cepat Direktori --}}
                    <form method="GET" action="{{ route('direktori.index') }}" class="d-none d-md-flex align-items-center" style="width: 310px;">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 text-secondary">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" name="cari" value="{{ request()->routeIs('direktori.*') ? request('cari') : '' }}"
                                   placeholder="Cari NIM, nama, atau keahlian ITB..."
                                   class="form-control border-start-0 bg-white">
                        </div>
                    </form>

                    {{-- Mobile Brand Ringkas --}}
                    <a href="{{ route('home') }}" class="d-md-none text-decoration-none">
                        <x-brand-mark :size="26" />
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <span class="lok-reg-tag-light d-none d-xl-inline-flex">
                        <span class="lok-live-dot"></span>
                        <span>Institut Teknologi Bangkalan · LIVE</span>
                    </span>
                    @include('partials.topbar-notif')
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-primary btn-sm px-2 px-sm-3">
                            <i class="bi bi-grid-1x2 me-1"></i>Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-2 px-sm-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk<span class="d-none d-sm-inline"> Civitas</span>
                        </a>
                    @endauth
                </div>
            </header>

            <main class="flex-grow-1 position-relative">
                @yield('content')
            </main>

            <footer class="mt-5 text-white position-relative" style="background: var(--itb-midnight); border-top: 3px solid var(--itb-cerulean);">
                <div class="container-fluid px-4 py-5" style="max-width: 1320px;">
                    <div class="row g-4 align-items-start">
                        <div class="col-lg-5">
                            <x-brand-mark :light="true" :size="38" />
                            <p class="small mt-3 mb-2" style="color: rgba(208, 235, 226, 0.78); max-width: 420px;">
                                Sistem Manajemen Sertifikat &amp; Portofolio Terverifikasi Mahasiswa Institut Teknologi Bangkalan (ITB), Bangkalan, Madura, Jawa Timur.
                            </p>
                            <div class="font-mono-tabular small" style="color: var(--itb-cerulean); font-size: 0.75rem;">
                                Jl. Raya Telang Teknologi No. 17, Kamal, Bangkalan 69162
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="font-mono-tabular text-uppercase small fw-semibold mb-2" style="color: var(--itb-mint); font-size: 0.72rem;">
                                Navigasi Cepat
                            </div>
                            <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                                <li><a href="{{ route('home') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.8);">Beranda Kampus</a></li>
                                <li><a href="{{ route('direktori.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.8);">Direktori Mahasiswa</a></li>
                                <li><a href="{{ route('cek.sertifikat') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.8);">Cek Keaslian Sertifikat</a></li>
                                <li><a href="{{ route('login') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.8);">Portal Masuk Civitas</a></li>
                            </ul>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <div class="font-mono-tabular text-uppercase small fw-semibold mb-2" style="color: var(--itb-mint); font-size: 0.72rem;">
                                Layanan Kemahasiswaan BAAK
                            </div>
                            <div class="small" style="color: rgba(255,255,255,0.78);">
                                Seluruh sertifikat pada profil publik telah melalui pemeriksaan nomor dokumen dan berkas resmi oleh staf verifikator BAAK ITB.
                            </div>
                            <div class="mt-2 font-mono-tabular" style="font-size: 0.74rem; color: var(--itb-mint);">
                                baak@campus.itb.ac.id
                            </div>
                        </div>
                    </div>
                    <div class="border-top mt-4 pt-3 d-flex flex-wrap justify-content-between gap-2 small"
                         style="border-color: rgba(91, 147, 164, 0.24) !important; color: rgba(208, 235, 226, 0.64);">
                        <span>&copy; {{ date('Y') }} LokEding — Institut Teknologi Bangkalan.</span>
                        <span class="font-mono-tabular">Laravel 13 · Bootstrap 5.3 · OWASP Guarded</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    @include('partials.cert-preview-modal')
    @include('partials.feedback-modals')
    @stack('scripts')
</body>
</html>
