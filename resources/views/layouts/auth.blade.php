<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Autentikasi — LokEding Institut Teknologi Bangkalan')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>document.documentElement.classList.add('js-ready');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-vh-100 d-flex flex-column lok-interactive-body">
    <canvas id="lokBgCanvas" class="lok-bg-canvas" aria-hidden="true"></canvas>
    <div class="lok-blueprint-accent-bar"></div>

    <div class="container-fluid flex-grow-1 d-flex p-0 position-relative">
        <div class="row g-0 flex-grow-1 w-100">
            {{-- Panel Kiri Identitas Kampus ITB --}}
            <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-5 lok-blueprint-surface lok-blueprint-animated">
                <div class="position-relative" style="z-index: 2;">
                    <a href="{{ route('home') }}" class="text-decoration-none">
                        <x-brand-mark :light="true" :size="40" />
                    </a>
                    <div class="mt-5 pt-3">
                        <span class="lok-reg-tag mb-3">
                            <span class="lok-live-dot"></span>
                            <span>REGISTRASI KREDENSIAL ITB</span>
                        </span>
                        <h2 class="display-6 fw-bold text-white lh-sm mb-3">
                            Arsip Sertifikat &amp; Portofolio Akademik Terverifikasi
                        </h2>
                        <p class="mb-4" style="color: rgba(208, 235, 226, 0.84); max-width: 440px;">
                            Satu ruang resmi civitas akademika Institut Teknologi Bangkalan untuk mengelola bukti kompetensi, pemantauan dosen wali, dan profil publik siap verifikasi.
                        </p>
                    </div>
                </div>

                <div class="border-top pt-4 position-relative" style="border-color: rgba(91, 147, 164, 0.28) !important; z-index: 2;">
                    <div class="row g-3 small">
                        <div class="col-6">
                            <div class="font-mono-tabular fw-bold" style="color: var(--itb-mint);">RBAC 4 Aktor</div>
                            <div style="color: rgba(255,255,255,0.74);">Admin, Dosen Wali, Mahasiswa, Publik</div>
                        </div>
                        <div class="col-6">
                            <div class="font-mono-tabular fw-bold" style="color: var(--itb-mint);">Verifikasi BAAK</div>
                            <div style="color: rgba(255,255,255,0.74);">Riwayat audit per nomor dokumen</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel Kanan Formulir --}}
            <div class="col-lg-7 d-flex flex-column justify-content-center align-items-center p-4 p-md-5 position-relative">
                <div class="w-100" style="max-width: 500px; z-index: 2;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <a href="{{ route('home') }}" class="d-lg-none text-decoration-none">
                            <x-brand-mark :size="34" />
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-outline-slate btn-sm ms-auto bg-white">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                        </a>
                    </div>

                    @include('partials.flash')
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</body>
</html>
