<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — LokEding Institut Teknologi Bangkalan')</title>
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
            <div class="visually-hidden" id="lokMobileSidebarLabel">Navigasi LokEding</div>
            @include('partials.sidebar-nav')
        </div>

        <div class="lok-main">
            <div class="lok-blueprint-accent-bar"></div>

            <header class="lok-topbar d-flex align-items-center justify-content-between gap-2 gap-md-3">
                <div class="d-flex align-items-center gap-2 min-w-0 flex-grow-1">
                    <button class="btn btn-outline-slate btn-sm d-lg-none flex-shrink-0" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#lokMobileSidebar"
                            aria-controls="lokMobileSidebar" aria-label="Buka sidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <button class="btn btn-outline-slate btn-sm d-none d-lg-inline-flex align-items-center justify-content-center flex-shrink-0"
                            type="button" id="lokSidebarToggle" title="Lipat / Bentangkan Sidebar" aria-label="Lipat atau bentangkan sidebar">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>
                    <div class="min-w-0 flex-grow-1">
                        <h1 class="lok-topbar-title h5 fw-bold mb-0 text-truncate" style="color: var(--itb-midnight);">
                            @yield('page_title', 'Dashboard')
                        </h1>
                        @hasSection('page_subtitle')
                            <div class="small text-secondary text-truncate d-none d-md-block">@yield('page_subtitle')</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0 lok-no-print">
                    @hasSection('page_actions')
                        <div class="d-none d-md-flex align-items-center gap-2">
                            @yield('page_actions')
                        </div>
                    @endif
                    @include('partials.topbar-notif')
                </div>
            </header>

            <div class="p-3 p-md-4 px-xl-5 flex-grow-1 position-relative">
                <div class="container-fluid px-0" style="max-width: 1220px;">
                    @hasSection('page_actions')
                        <div class="d-flex d-md-none flex-wrap gap-2 mb-3 lok-no-print">
                            @yield('page_actions')
                        </div>
                    @endif
                    @include('partials.flash')
                    @yield('content')
                </div>
            </div>

            <footer class="px-4 py-3 border-top bg-white small d-flex flex-wrap justify-content-between gap-2 position-relative"
                    style="border-color: var(--border-subtle) !important; color: var(--text-muted);">
                <span>&copy; {{ date('Y') }} LokEding — Institut Teknologi Bangkalan</span>
                <span>Sistem Sertifikat &amp; Portofolio Mahasiswa</span>
            </footer>
        </div>
    </div>

    @include('partials.cert-preview-modal')
    @include('partials.feedback-modals')
    @stack('scripts')
</body>
</html>
