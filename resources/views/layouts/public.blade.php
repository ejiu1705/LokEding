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
    <canvas id="lokBgCanvas" class="lok-bg-canvas" aria-hidden="true"></canvas>

    <div class="lok-shell">
        <aside class="lok-sidebar lok-sidebar-desktop" id="lokDesktopSidebar" aria-label="Menu Navigasi Utama">
            @include('partials.sidebar-nav')
        </aside>

        <div class="offcanvas offcanvas-start border-0 p-0" tabindex="-1" id="lokMobileSidebar"
             aria-labelledby="lokMobileSidebarLabel" style="width: 256px; background: var(--itb-midnight);">
            <div class="visually-hidden" id="lokMobileSidebarLabel">Navigasi LokEding ITB</div>
            @include('partials.sidebar-nav')
        </div>

        <div class="lok-main">
            <div class="lok-blueprint-accent-bar"></div>

            <header class="lok-topbar d-flex align-items-center justify-content-between gap-2 gap-sm-3">
                <div class="d-flex align-items-center gap-2 min-w-0 flex-grow-1">
                    <button class="btn btn-outline-slate btn-sm d-lg-none flex-shrink-0" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#lokMobileSidebar"
                            aria-controls="lokMobileSidebar" aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-5"></i>
                    </button>

                    <button class="btn btn-outline-slate btn-sm d-none d-lg-inline-flex align-items-center justify-content-center flex-shrink-0"
                            type="button" id="lokSidebarToggle" title="Lipat / Bentangkan Sidebar" aria-label="Lipat atau bentangkan sidebar">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>

                    <a href="{{ auth()->check() ? route(auth()->user()->dashboardRouteName()) : route('home') }}" class="d-lg-none text-decoration-none min-w-0 overflow-hidden">
                        <x-brand-mark :size="26" />
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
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
                <div class="container-fluid px-4 py-4" style="max-width: 1220px;">
                    <div class="row g-4 align-items-start">
                        <div class="col-lg-6">
                            <x-brand-mark :light="true" :size="34" />
                            <p class="small mt-2 mb-1" style="color: rgba(208, 235, 226, 0.78); max-width: 440px;">
                                Sistem Sertifikat &amp; Portofolio Terverifikasi Mahasiswa Institut Teknologi Bangkalan.
                            </p>
                            <div class="font-mono-tabular small" style="color: var(--itb-cerulean); font-size: 0.74rem;">
                                Jl. Raya Telang Teknologi No. 17, Kamal, Bangkalan 69162 · baak@campus.itb.ac.id
                            </div>
                        </div>
                        <div class="col-lg-6 d-flex flex-wrap justify-content-lg-end align-items-center gap-3 small pt-lg-2">
                            @guest
                                <a href="{{ route('home') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.82);">Beranda</a>
                                <a href="{{ route('direktori.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.82);">Direktori Mahasiswa</a>
                                <a href="{{ route('cek.sertifikat') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.82);">Cek Sertifikat</a>
                                <a href="{{ route('login') }}" class="text-decoration-none" style="color: var(--itb-mint);">Masuk Civitas</a>
                            @else
                                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="text-decoration-none" style="color: var(--itb-mint);">Kembali ke Dashboard</a>
                            @endguest
                        </div>
                    </div>
                    <div class="border-top mt-3 pt-3 d-flex flex-wrap justify-content-between gap-2 small"
                         style="border-color: rgba(91, 147, 164, 0.24) !important; color: rgba(208, 235, 226, 0.64);">
                        <span>&copy; {{ date('Y') }} LokEding — Institut Teknologi Bangkalan.</span>
                        <span>Layanan Kemahasiswaan BAAK ITB</span>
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
