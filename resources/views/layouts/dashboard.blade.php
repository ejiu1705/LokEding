<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — LokEding ITB')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js-ready');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <div class="lok-shell">
        {{-- Desktop Fixed/Sticky Sidebar --}}
        <aside class="lok-sidebar lok-sidebar-desktop" aria-label="Menu Navigasi Utama">
            @include('partials.sidebar-nav')
        </aside>

        {{-- Mobile/Tablet Offcanvas Drawer (< 992px) --}}
        <div class="offcanvas offcanvas-start border-0 p-0" tabindex="-1" id="lokMobileSidebar"
             aria-labelledby="lokMobileSidebarLabel" style="width: 272px; background: var(--itb-midnight);">
            <div class="visually-hidden" id="lokMobileSidebarLabel">Navigasi LokEding</div>
            @include('partials.sidebar-nav')
        </div>

        {{-- Main Workspace --}}
        <div class="lok-main">
            <header class="lok-topbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <button class="btn btn-outline-slate btn-sm d-lg-none" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#lokMobileSidebar"
                            aria-controls="lokMobileSidebar" aria-label="Buka sidebar">
                        <i class="bi bi-list fs-5"></i>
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

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    @yield('page_actions')
                    <a href="{{ route('home') }}" class="btn btn-outline-slate btn-sm d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-globe2"></i><span>Beranda</span>
                    </a>
                </div>
            </header>

            <div class="p-3 p-md-4 flex-grow-1">
                <div class="container-fluid px-0" style="max-width: 1320px;">
                    @include('partials.flash')
                    @yield('content')
                </div>
            </div>

            <footer class="px-4 py-3 border-top bg-white small d-flex flex-wrap justify-content-between gap-2"
                    style="border-color: var(--border-subtle) !important; color: var(--text-muted);">
                <span>LokEding — Institut Teknologi Bangkalan (ITB)</span>
                <span class="font-mono-tabular">Sesi Terproteksi RBAC &amp; Policy</span>
            </footer>
        </div>
    </div>

    @include('partials.cert-preview-modal')
    @stack('scripts')
</body>
</html>
