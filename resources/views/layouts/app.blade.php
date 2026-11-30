<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'WhoI.Buzz — Portal Kredensial & E-Portfolio Kampus')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased selection:bg-[#F2AA00] selection:text-[#4C2500] honeycomb-bg">

    {{-- LAYER LATAR BELAKANG ANIMASI KUSTOM + ORNAMEN SAMPING (Mengisi area kosong tepi layar) --}}
    <div id="wb-bg-stage" class="no-print" aria-hidden="true">
        <div class="wb-aurora-blob wb-blob-gold"></div>
        <div class="wb-aurora-blob wb-blob-coral"></div>
        <div class="wb-aurora-blob wb-blob-amber"></div>
        <div class="wb-aurora-blob wb-blob-teal"></div>
        <div class="wb-hex-mesh"></div>

        {{-- Ornamen Geometris Mengambang di Area Kosong Kiri & Kanan --}}
        <div class="wb-side-ornament wb-ornament-left hidden 2xl:flex flex-col items-center gap-3">
            <div class="wb-orbit-badge">
                <svg class="w-7 h-7 text-[#CD7000]/55" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M12 2L20.66 7V17L12 22L3.34 17V7L12 2Z" />
                    <circle cx="12" cy="12" r="3.5" />
                </svg>
            </div>
            <span class="wb-vertical-tag">VERIFIED • CREDENTIAL • VAULT</span>
        </div>

        <div class="wb-side-ornament wb-ornament-right hidden 2xl:flex flex-col items-center gap-3">
            <span class="wb-vertical-tag">ED25519 • CRYPTOGRAPHIC • SEAL</span>
            <div class="wb-orbit-badge">
                <svg class="w-7 h-7 text-[#EA580C]/55" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M12 3L4 7v6c0 5.25 3.4 9.74 8 11 4.6-1.26 8-5.75 8-11V7l-8-4z" />
                    <path d="M9 12l2 2 4-4" />
                </svg>
            </div>
        </div>

        <canvas id="wb-ambient-canvas"></canvas>
        <div id="wb-cursor-aura"></div>
    </div>

    {{-- Indikator Progres Scroll & Loader Navigasi --}}
    <div id="wb-scroll-progress" class="no-print" aria-hidden="true"></div>
    <div id="wb-nav-loader" class="no-print" aria-hidden="true"></div>

    <x-floating-navbar />

    {{-- Notifikasi Sistem --}}
    <div class="no-print relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24">
        @if (session('success'))
            <div class="wb-toast mb-6 rounded-2xl border border-[#CD7000]/40 bg-[#4C2500] text-[#FDF6DC] px-5 py-3.5 shadow-lg flex items-center justify-between gap-3 text-sm font-medium">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#F2AA00] text-[#4C2500]">
                        <x-icon name="check" class="w-3.5 h-3.5" />
                    </span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" data-wb-dismiss aria-label="Tutup notifikasi" class="shrink-0 rounded-full p-1 text-[#F9E7A9]/75 hover:text-[#F2AA00] cursor-pointer">
                    <x-icon name="x-mark" class="w-4 h-4" />
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="wb-toast wb-error-banner mb-6 rounded-2xl border border-red-800/40 bg-red-950 text-[#FDF6DC] px-5 py-3.5 shadow-lg flex items-center justify-between gap-3 text-sm font-medium">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-600 text-white">
                        <x-icon name="exclamation" class="w-3.5 h-3.5" />
                    </span>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" data-wb-dismiss aria-label="Tutup notifikasi" class="shrink-0 rounded-full p-1 text-red-200 hover:text-white cursor-pointer">
                    <x-icon name="x-mark" class="w-4 h-4" />
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="wb-error-banner mb-6 rounded-2xl border border-[#CD7000] bg-[#FDF6DC] text-[#4C2500] px-5 py-4 shadow-md">
                <p class="font-bold text-sm mb-1.5 text-[#CD7000]">Mohon periksa kembali isian berikut:</p>
                <ul class="list-disc list-inside text-xs space-y-1 text-[#4C2500]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Konten Utama --}}
    <main class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 @if(!session('success') && !session('error') && !$errors->any()) pt-4 @endif">
        @yield('content')
    </main>

    {{-- Footer Kaya Informasi --}}
    <footer class="no-print relative z-10 border-t-2 border-[#F2AA00]/35 bg-gradient-to-b from-[#4C2500] to-[#331800] text-[#F9E7A9]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-[#F9E7A9]/15">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-3.5">
                        <div class="bg-[#FDF6DC] rounded-2xl px-3.5 py-2 shadow-inner border border-[#F2AA00]">
                            <img src="{{ asset('images/whoibuzz-logo.png') }}" alt="WHOI.BUZZ" class="h-9 w-auto object-contain">
                        </div>
                        <div>
                            <p class="font-extrabold tracking-tight text-[#FDF6DC] text-base">WhoI.Buzz Campus Hub</p>
                            <p class="text-[11px] font-mono text-[#F2AA00]">Kredensial Terverifikasi &amp; Portofolio SKPI</p>
                        </div>
                    </div>
                    <p class="text-xs text-[#F9E7A9]/85 leading-relaxed">
                        Ekosistem terpadu pencatatan prestasi mahasiswa, validasi berjenjang Dosen Pembimbing Akademik, penerbitan SKPI dwibahasa bersegel kriptografi, dan pencocokan talenta industri.
                    </p>
                </div>

                <div class="md:col-span-4 space-y-2.5 text-xs">
                    <p class="font-extrabold uppercase tracking-wider text-[#F2AA00] text-[11px]">Standar Keamanan &amp; Kepatuhan</p>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <span class="inline-flex items-center gap-1.5 rounded-xl bg-[#FDF6DC]/10 border border-[#F2AA00]/30 px-3 py-1.5 text-[11px] font-semibold text-[#FDF6DC]">
                            <x-icon name="shield-check" class="w-3.5 h-3.5 text-[#F2AA00]" />
                            <span>Ed25519 + HMAC-SHA256</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-xl bg-[#FDF6DC]/10 border border-[#F2AA00]/30 px-3 py-1.5 text-[11px] font-semibold text-[#FDF6DC]">
                            <x-icon name="lock" class="w-3.5 h-3.5 text-emerald-400" />
                            <span>Private Vault Signed URL</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-xl bg-[#FDF6DC]/10 border border-[#F2AA00]/30 px-3 py-1.5 text-[11px] font-semibold text-[#FDF6DC]">
                            <x-icon name="document-check" class="w-3.5 h-3.5 text-[#FFE082]" />
                            <span>UU PDP Opt-In Privacy</span>
                        </span>
                    </div>
                </div>

                <div class="md:col-span-3 flex flex-col justify-between gap-3 text-xs">
                    <p class="font-extrabold uppercase tracking-wider text-[#F2AA00] text-[11px]">Akses Cepat</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl bg-[#F9E7A9]/12 hover:bg-[#F2AA00] text-[#FDF6DC] hover:text-[#4C2500] transition font-bold">Beranda</a>
                        <a href="{{ route('verify.index') }}" class="px-3.5 py-2 rounded-xl bg-[#F9E7A9]/12 hover:bg-[#F2AA00] text-[#FDF6DC] hover:text-[#4C2500] transition font-bold">Verifikasi Kredensial</a>
                        <a href="{{ route('talent.index') }}" class="px-3.5 py-2 rounded-xl bg-[#F9E7A9]/12 hover:bg-[#F2AA00] text-[#FDF6DC] hover:text-[#4C2500] transition font-bold">Direktori Talenta</a>
                    </div>
                </div>
            </div>

            <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-[#F9E7A9]/75">
                <p>© {{ now()->year }} WhoI.Buzz — Direktorat Kemahasiswaan &amp; Akademik Kampus.</p>
                <p class="font-mono text-[#FFE082]">Kurikulum SKPI 2026-V1 • Real-Time Revocation Registry</p>
            </div>
        </div>
    </footer>

    {{-- Tombol Kembali ke Atas --}}
    <button type="button"
            id="wb-back-to-top"
            class="no-print"
            aria-label="Kembali ke atas halaman"
            title="Kembali ke atas">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 15l7-7 7 7" />
        </svg>
    </button>

    @stack('scripts')
</body>
</html>
