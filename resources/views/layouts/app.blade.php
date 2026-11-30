<!DOCTYPE html>
<html lang="id" class="js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="WhoI.Buzz: Portal resmi kredensial terverifikasi, pencatatan poin SKPI dwibahasa, dan portofolio karier mahasiswa.">
    <title>@yield('title', 'WhoI.Buzz: Portal Kredensial & E-Portfolio Kampus')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased selection:bg-buzz-gold selection:text-espresso-bark honeycomb-bg">

    {{-- Latar belakang arsitektural interaktif (Grid sarang lebah halus + kanvas konstelasi tanpa blob/teks dekoratif AI) --}}
    <div id="wb-bg-stage" class="no-print" aria-hidden="true">
        <div class="wb-paper-grain"></div>
        <div class="wb-hex-mesh"></div>
        <canvas id="wb-ambient-canvas" aria-hidden="true"></canvas>
    </div>

    {{-- Indikator Progres Scroll & Loader Navigasi --}}
    <div id="wb-scroll-progress" class="no-print" aria-hidden="true"></div>
    <div id="wb-nav-loader" class="no-print" aria-hidden="true"></div>

    <x-floating-navbar />

    {{-- Notifikasi Sistem --}}
    <div class="no-print relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24">
        @if (session('success'))
            <div class="wb-toast mb-6 rounded-xl border border-amber-honey/45 bg-espresso-bark text-honey-ivory px-5 py-3.5 shadow-md flex items-center justify-between gap-3 text-sm font-medium">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-buzz-gold text-espresso-bark">
                        <x-icon name="check" class="w-3.5 h-3.5" />
                    </span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" data-wb-dismiss aria-label="Tutup notifikasi" class="shrink-0 rounded-full p-1 text-honey-cream/75 hover:text-buzz-gold cursor-pointer">
                    <x-icon name="x-mark" class="w-4 h-4" />
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="wb-toast wb-error-banner mb-6 rounded-xl border border-red-800/45 bg-red-950 text-honey-ivory px-5 py-3.5 shadow-md flex items-center justify-between gap-3 text-sm font-medium">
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
            <div class="wb-error-banner mb-6 rounded-xl border border-amber-honey bg-honey-ivory text-espresso-bark px-5 py-4 shadow-sm">
                <p class="font-bold text-sm mb-1.5 text-amber-honey">Mohon periksa kembali isian berikut:</p>
                <ul class="list-disc list-inside text-xs space-y-1 text-espresso-bark">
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

    {{-- Footer Editorial --}}
    <footer class="no-print relative z-10 border-t border-espresso-bark/20 bg-espresso-bark text-honey-cream">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-9">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="flex items-center gap-3.5">
                    <div class="bg-honey-ivory rounded-xl px-3.5 py-2">
                        <img src="{{ asset('images/whoibuzz-logo.png') }}" alt="WHOI.BUZZ" class="h-9 w-auto object-contain">
                    </div>
                    <div>
                        <p class="font-bold tracking-tight text-honey-ivory text-sm">WhoI.Buzz: Portal Kredensial &amp; E-Portfolio Kampus</p>
                        <p class="text-xs text-honey-cream/80">Verifikasi sertifikat, pencatatan poin SKPI dwibahasa, dan portofolio karier mahasiswa.</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg bg-honey-cream/12 hover:bg-buzz-gold text-honey-ivory hover:text-espresso-bark transition font-semibold">Beranda</a>
                    <a href="{{ route('verify.index') }}" class="px-3.5 py-2 rounded-lg bg-honey-cream/12 hover:bg-buzz-gold text-honey-ivory hover:text-espresso-bark transition font-semibold">Verifikasi Kredensial</a>
                    <a href="{{ route('talent.index') }}" class="px-3.5 py-2 rounded-lg bg-honey-cream/12 hover:bg-buzz-gold text-honey-ivory hover:text-espresso-bark transition font-semibold">Direktori Talenta</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Tombol Kembali ke Atas --}}
    <button type="button"
            id="wb-back-to-top"
            class="no-print"
            aria-label="Kembali ke atas halaman"
            title="Kembali ke atas">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 15l7-7 7 7" />
        </svg>
    </button>

    @stack('scripts')
</body>
</html>
