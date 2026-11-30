@php
    $user = auth()->user();
    if ($user) {
        $user->loadMissing('roles');
    }
    $isPublicHome = request()->routeIs('home');
@endphp

{{-- Expandable Floating Pill Navbar (1 circular logo, SVG icons, zero AI-slop decorative dots/caps) --}}
<header class="no-print fixed top-4 inset-x-0 z-50 flex flex-col items-center px-4 pointer-events-none">
    <div class="w-full max-w-7xl flex items-center justify-between gap-4">

        {{-- Penanda edisi kurikulum di sisi kiri pada layar lebar --}}
        <div class="hidden xl:inline-flex items-center gap-3 pointer-events-auto rounded-full bg-espresso-bark/92 text-honey-ivory backdrop-blur-md border border-buzz-gold/35 px-4 py-1.5 text-xs wb-nav-sidechip">
            <span class="font-semibold text-honey-cream">Kurikulum SKPI 2026</span>
            <span class="h-3 w-px bg-honey-cream/25"></span>
            <a href="{{ route('verify.index') }}" class="font-semibold text-buzz-gold hover:text-honey-ivory transition">
                Verifikasi dokumen
            </a>
        </div>

        {{-- Shell Utama Expandable Floating Pill Navbar --}}
        <nav id="whoibuzz-floating-pill"
             aria-label="Navigasi Utama WhoI.Buzz"
             class="floating-pill-shell is-shrunk pointer-events-auto mx-auto inline-flex items-center bg-espresso-bark/95 text-honey-cream backdrop-blur-xl border border-buzz-gold/45 shadow-lg max-w-full">

            {{-- Logo Bulat Tunggal --}}
            <button type="button"
                    id="pill-orb-trigger"
                    aria-expanded="false"
                    aria-label="Buka navigasi WhoI.Buzz"
                    title="WhoI.Buzz: Arahkan kursor atau klik untuk membuka menu"
                    class="pill-orb-btn relative flex items-center justify-center h-10 w-10 rounded-full bg-honey-ivory border border-buzz-gold shrink-0 cursor-pointer">
                <img src="{{ asset('images/whoibuzz-mark.png') }}" alt="WhoI.Buzz" class="h-5 w-auto object-contain relative z-10">
            </button>

            {{-- Label ringkas saat pill mengecil agar proporsional dan tidak kosong --}}
            <div class="pill-shrunk-hint hidden sm:inline-flex items-center gap-2.5 pl-2.5 pr-2.5 text-xs font-semibold text-honey-ivory select-none cursor-pointer"
                 onclick="document.getElementById('pill-orb-trigger')?.click()">
                <span class="font-bold tracking-tight">WhoI<span class="text-buzz-gold">.Buzz</span></span>
                <span class="h-3 w-px bg-honey-cream/25"></span>
                <span class="text-honey-cream/85">
                    @auth {{ $user->roleLabel() }} @else Menu navigasi @endauth
                </span>
            </div>

            {{-- Konten Ekspansi Horizontal --}}
            <div class="pill-expandable gap-2">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-bold tracking-tight text-honey-ivory hover:text-buzz-gold transition shrink-0 pr-1"
                   title="Beranda WhoI.Buzz">
                    <span>WhoI<span class="text-buzz-gold">.Buzz</span></span>
                </a>

                <span class="hidden md:inline-block h-4 w-px bg-honey-cream/25 shrink-0"></span>

                {{-- Navigasi Desktop Berikon SVG --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ $isPublicHome ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                        <x-icon name="home" class="w-3.5 h-3.5" />
                        <span>Beranda</span>
                    </a>

                    @auth
                        @role('admin')
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                                <x-icon name="building" class="w-3.5 h-3.5" />
                                <span>Admin</span>
                            </a>
                            <a href="{{ route('admin.users.index') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                                <x-icon name="users" class="w-3.5 h-3.5" />
                                <span>Pengguna</span>
                            </a>
                        @endrole

                        @role('dosen')
                            <a href="{{ route('dosen.dashboard') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('dosen.dashboard') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                                <x-icon name="clipboard-check" class="w-3.5 h-3.5" />
                                <span>Validasi</span>
                            </a>
                        @endrole

                        @role('mahasiswa')
                            <a href="{{ route('mahasiswa.dashboard') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                                <x-icon name="academic-cap" class="w-3.5 h-3.5" />
                                <span>Dashboard</span>
                            </a>
                        @endrole

                        @role('mitra')
                            <a href="{{ route('mitra.dashboard') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('mitra.dashboard') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                                <x-icon name="sparkles" class="w-3.5 h-3.5" />
                                <span>Talenta</span>
                            </a>
                        @endrole

                        @can('lihat-progres')
                            <a href="{{ route('laporan.progres') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('laporan.progres') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                                <x-icon name="chart-bar" class="w-3.5 h-3.5" />
                                <span>Progres</span>
                            </a>
                        @endcan

                        <a href="{{ route('kurikulum-skpi.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('kurikulum-skpi.*') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                            <x-icon name="book-open" class="w-3.5 h-3.5" />
                            <span>SKPI</span>
                        </a>

                        <a href="{{ route('verify.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('verify.*') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                            <x-icon name="qrcode" class="w-3.5 h-3.5" />
                            <span>Verifikasi</span>
                        </a>

                        <a href="{{ route('talent.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('talent.*') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                            <x-icon name="sparkles" class="w-3.5 h-3.5" />
                            <span>Direktori</span>
                        </a>

                        <span class="mx-1 h-5 w-px bg-honey-cream/25"></span>

                        <a href="{{ route('account.show') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('account.*') ? 'bg-buzz-gold text-espresso-bark' : 'bg-amber-honey text-honey-ivory hover:bg-buzz-gold hover:text-espresso-bark' }}"
                           title="Info Akun ({{ $user->name }})">
                            <x-icon name="user-circle" class="w-3.5 h-3.5" />
                            <span>Akun</span>
                        </a>

                        <a href="{{ route('logout.confirm') }}"
                           class="inline-flex items-center justify-center rounded-full p-2 text-honey-ivory hover:bg-red-700 hover:text-white transition"
                           title="Keluar dari Sesi">
                            <x-icon name="logout" class="w-4 h-4" />
                        </a>
                    @else
                        @if($isPublicHome)
                            <a href="#layanan-peran"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory transition">
                                <x-icon name="users" class="w-3.5 h-3.5" />
                                <span>Peran</span>
                            </a>
                            <a href="#alur-skpi"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory transition">
                                <x-icon name="clipboard-check" class="w-3.5 h-3.5" />
                                <span>Alur SKPI</span>
                            </a>
                            <a href="#tingkat-verifikasi"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory transition">
                                <x-icon name="shield-check" class="w-3.5 h-3.5" />
                                <span>Tingkat bukti</span>
                            </a>
                        @endif

                        <a href="{{ route('verify.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('verify.*') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                            <x-icon name="qrcode" class="w-3.5 h-3.5" />
                            <span>Verifikasi</span>
                        </a>

                        <a href="{{ route('talent.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold transition {{ request()->routeIs('talent.*') ? 'bg-buzz-gold text-espresso-bark' : 'text-honey-cream hover:bg-honey-ivory/15 hover:text-honey-ivory' }}">
                            <x-icon name="sparkles" class="w-3.5 h-3.5" />
                            <span>Talent Pool</span>
                        </a>

                        @if($isPublicHome)
                            <span class="mx-1 h-4 w-px bg-honey-cream/25"></span>
                            <a href="{{ route('verify.index') }}?code=WB-SKPI-2026-NADIA1"
                               class="inline-flex items-center gap-1.5 rounded-full bg-honey-ivory/15 hover:bg-buzz-gold text-honey-ivory hover:text-espresso-bark px-3 py-1 text-xs font-semibold transition">
                                <x-icon name="shield-check" class="w-3.5 h-3.5" />
                                <span>Contoh SKPI sah</span>
                            </a>
                        @endif

                        @unless($isPublicHome)
                            <span class="mx-1 h-5 w-px bg-honey-cream/25"></span>

                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-bold transition {{ request()->routeIs('login') ? 'bg-buzz-gold text-espresso-bark' : 'bg-buzz-gold hover:bg-amber-honey text-espresso-bark hover:text-honey-ivory' }}">
                                <x-icon name="login" class="w-3.5 h-3.5" />
                                <span>Masuk</span>
                            </a>

                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-bold transition {{ request()->routeIs('register') ? 'bg-buzz-gold text-espresso-bark' : 'bg-honey-ivory hover:bg-honey-cream text-espresso-bark' }}">
                                <x-icon name="user-plus" class="w-3.5 h-3.5" />
                                <span>Daftar</span>
                            </a>
                        @endunless
                    @endauth
                </div>

                {{-- Tombol Menu Mobile --}}
                <button type="button"
                        id="pill-mobile-toggle"
                        aria-expanded="false"
                        aria-label="Buka menu navigasi"
                        class="md:hidden inline-flex items-center gap-1.5 rounded-full bg-buzz-gold text-espresso-bark px-3 py-1.5 text-xs font-bold cursor-pointer">
                    <x-icon name="menu" class="w-4 h-4" />
                    <span>Menu</span>
                </button>
            </div>
        </nav>

        {{-- Akses cepat kanan pada layar lebar --}}
        <div class="hidden xl:inline-flex items-center gap-3 pointer-events-auto rounded-full bg-espresso-bark/92 text-honey-ivory backdrop-blur-md border border-buzz-gold/35 px-4 py-1.5 text-xs wb-nav-sidechip">
            <x-icon name="shield-check" class="w-3.5 h-3.5 text-buzz-gold" />
            <span class="text-honey-cream">Privasi opt-in UU PDP</span>
            <span class="h-3 w-px bg-honey-cream/25"></span>
            <a href="{{ route('talent.index') }}" class="font-semibold text-buzz-gold hover:text-honey-ivory transition">
                Direktori talenta
            </a>
        </div>
    </div>

    {{-- Menu Dropdown Mobile --}}
    <div id="pill-mobile-menu" class="pill-mobile-menu md:hidden pointer-events-auto w-[92vw] max-w-sm mt-2">
        <div class="overflow-hidden">
            <div class="rounded-2xl bg-espresso-bark/96 backdrop-blur-xl border border-buzz-gold/45 shadow-lg p-4 text-honey-cream">
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-semibold bg-honey-ivory/12 text-honey-ivory">
                        <x-icon name="home" class="w-4 h-4" /><span>Beranda</span>
                    </a>
                    <a href="{{ route('verify.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-semibold bg-honey-ivory/12 text-honey-ivory">
                        <x-icon name="qrcode" class="w-4 h-4" /><span>Verifikasi</span>
                    </a>
                    @auth
                        <a href="{{ $user->dashboardRoute() }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-buzz-gold text-espresso-bark">
                            <x-icon name="academic-cap" class="w-4 h-4" /><span>Dashboard</span>
                        </a>
                        <a href="{{ route('kurikulum-skpi.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-semibold bg-honey-ivory/12 text-honey-ivory">
                            <x-icon name="book-open" class="w-4 h-4" /><span>Kurikulum</span>
                        </a>
                        @role('admin')
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-semibold bg-honey-ivory/12 text-honey-ivory">
                                <x-icon name="users" class="w-4 h-4" /><span>Pengguna</span>
                            </a>
                        @endrole
                        @can('lihat-progres')
                            <a href="{{ route('laporan.progres') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-semibold bg-honey-ivory/12 text-honey-ivory">
                                <x-icon name="chart-bar" class="w-4 h-4" /><span>Progres</span>
                            </a>
                        @endcan
                        <a href="{{ route('account.show') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-semibold bg-amber-honey text-honey-ivory">
                            <x-icon name="user-circle" class="w-4 h-4" /><span>Info Akun</span>
                        </a>
                        <a href="{{ route('logout.confirm') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-red-800 text-white">
                            <x-icon name="logout" class="w-4 h-4" /><span>Logout</span>
                        </a>
                    @else
                        <a href="{{ route('talent.index') }}" class="col-span-2 flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-semibold bg-honey-ivory/12 text-honey-ivory">
                            <x-icon name="sparkles" class="w-4 h-4" /><span>Talent Pool</span>
                        </a>
                        @unless($isPublicHome)
                            <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-buzz-gold text-espresso-bark">
                                <x-icon name="login" class="w-4 h-4" /><span>Masuk</span>
                            </a>
                            <a href="{{ route('register') }}" class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-honey-ivory text-espresso-bark">
                                <x-icon name="user-plus" class="w-4 h-4" /><span>Daftar</span>
                            </a>
                        @endunless
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>
