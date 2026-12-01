<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — LokEding Institut Teknologi Bangkalan')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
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
        {{-- Desktop Collapsible Sidebar --}}
        <aside class="lok-sidebar lok-sidebar-desktop" id="lokDesktopSidebar" aria-label="Menu Navigasi Utama">
            @include('partials.sidebar-nav')
        </aside>

        {{-- Mobile/Tablet Offcanvas Drawer (< 992px) --}}
        <div class="offcanvas offcanvas-start border-0 p-0" tabindex="-1" id="lokMobileSidebar"
             aria-labelledby="lokMobileSidebarLabel" style="width: 274px; background: var(--itb-midnight);">
            <div class="visually-hidden" id="lokMobileSidebarLabel">Navigasi LokEding</div>
            @include('partials.sidebar-nav')
        </div>

        {{-- Main Workspace --}}
        <div class="lok-main">
            <div class="lok-blueprint-accent-bar"></div>

            <header class="lok-topbar d-flex flex-wrap align-items-center justify-content-between gap-2 gap-md-3">
                <div class="d-flex align-items-center gap-2 min-w-0 flex-grow-1">
                    <button class="btn btn-outline-slate btn-sm d-lg-none" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#lokMobileSidebar"
                            aria-controls="lokMobileSidebar" aria-label="Buka sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <button class="btn btn-outline-slate btn-sm d-none d-lg-inline-flex align-items-center justify-content-center"
                            type="button" id="lokSidebarToggle" title="Lipat / Bentangkan Sidebar" aria-label="Lipat atau bentangkan sidebar">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="h5 fw-bold mb-0 text-truncate" style="color: var(--itb-midnight);">
                            @yield('page_title', 'Dashboard')
                        </h1>
                        @hasSection('page_subtitle')
                            <div class="small text-secondary text-truncate">@yield('page_subtitle')</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0 lok-no-print">
                    @yield('page_actions')
                    @include('partials.topbar-notif')
                    <a href="{{ route('home') }}" class="btn btn-outline-slate btn-sm d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-compass"></i><span>Beranda</span>
                    </a>
                </div>
            </header>

            <div class="p-3 p-md-4 flex-grow-1 position-relative">
                <div class="container-fluid px-0" style="max-width: 1320px;">
                    @include('partials.flash')
                    @yield('content')
                </div>
            </div>

            <footer class="px-4 py-3 border-top bg-white small d-flex flex-wrap justify-content-between gap-2 position-relative"
                    style="border-color: var(--border-subtle) !important; color: var(--text-muted);">
                <span>LokEding — Institut Teknologi Bangkalan (ITB)</span>
                <span class="font-mono-tabular">Sesi Terproteksi RBAC &amp; Policy</span>
            </footer>
        </div>
    </div>

    @include('partials.cert-preview-modal')
    @include('partials.feedback-modals')
    @stack('scripts')
</body>
</html>
