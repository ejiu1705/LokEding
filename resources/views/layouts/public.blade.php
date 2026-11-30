<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LokEding — Institut Teknologi Bangkalan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js-ready');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <div class="lok-blueprint-accent-bar"></div>

    <nav class="navbar navbar-expand-lg sticky-top lok-navbar py-2">
        <div class="container">
            <a class="navbar-brand py-1" href="{{ route('home') }}">
                <x-brand-mark :size="34" />
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#lokPublicNav"
                    aria-controls="lokPublicNav" aria-expanded="false" aria-label="Buka menu navigasi">
                <i class="bi bi-list fs-3" style="color: var(--itb-midnight);"></i>
            </button>

            <div class="collapse navbar-collapse" id="lokPublicNav">
                <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link lok-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link lok-nav-link {{ request()->routeIs('direktori.*') ? 'active' : '' }}" href="{{ route('direktori.index') }}">
                            Direktori Mahasiswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link lok-nav-link {{ request()->routeIs('api.explorer') ? 'active' : '' }}" href="{{ route('api.explorer') }}">
                            REST API v1
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    @auth
                        <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-grid-1x2 me-1"></i>Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-slate btn-sm px-3">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-slate btn-sm px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-person-plus me-1"></i>Daftar Mahasiswa
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="mt-5 text-white" style="background: var(--itb-midnight); border-top: 3px solid var(--itb-cerulean);">
        <div class="container py-5">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <x-brand-mark :light="true" :size="36" />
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
                        <li><a href="{{ route('home') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.78);">Beranda Kampus</a></li>
                        <li><a href="{{ route('direktori.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.78);">Direktori Mahasiswa</a></li>
                        <li><a href="{{ route('api.explorer') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.78);">Klien REST API v1</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="font-mono-tabular text-uppercase small fw-semibold mb-2" style="color: var(--itb-mint); font-size: 0.72rem;">
                        Layanan Kemahasiswaan BAAK
                    </div>
                    <div class="small" style="color: rgba(255,255,255,0.76);">
                        Seluruh sertifikat pada profil publik telah melalui pemeriksaan nomor dokumen dan berkas resmi oleh staf verifikator BAAK ITB.
                    </div>
                    <div class="mt-2 font-mono-tabular" style="font-size: 0.74rem; color: var(--itb-mint);">
                        baak@itb-bangkalan.ac.id
                    </div>
                </div>
            </div>
            <div class="border-top mt-4 pt-3 d-flex flex-wrap justify-content-between gap-2 small"
                 style="border-color: rgba(91, 147, 164, 0.24) !important; color: rgba(208, 235, 226, 0.62);">
                <span>&copy; {{ date('Y') }} LokEding — Institut Teknologi Bangkalan.</span>
                <span class="font-mono-tabular">Laravel 13 · Bootstrap 5.3 · OWASP Guarded</span>
            </div>
        </div>
    </footer>

    @include('partials.cert-preview-modal')
    @stack('scripts')
</body>
</html>
