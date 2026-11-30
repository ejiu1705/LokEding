@php
    $user = auth()->user();
    if ($user) {
        $user->loadMissing('roles');
    }
    $isPublicHome = request()->routeIs('home');
@endphp

{{-- Expandable Floating Pill Navbar + Flanking Ambient Status Chips --}}
<header class="no-print fixed top-3.5 inset-x-0 z-50 flex flex-col items-center px-3 pointer-events-none">
    <div class="w-full max-w-7xl flex items-center justify-between gap-3">

        {{-- Chip Status Kiri (Mengisi ruang kosong kiri pada layar lebar) --}}
        <div class="hidden xl:inline-flex items-center gap-2.5 pointer-events-auto rounded-full bg-[#4C2500]/88 text-[#FDF6DC] backdrop-blur-xl border border-[#F2AA00]/45 px-3.5 py-1.5 shadow-lg wb-nav-sidechip">
            <span class="wb-status-dot h-2 w-2 rounded-full bg-emerald-400"></span>
            <span class="text-[11px] font-bold tracking-wide text-[#F9E7A9]">SKPI 2026-V1</span>
            <span class="h-3 w-px bg-[#F9E7A9]/25"></span>
            <span class="text-[11px] font-mono font-semibold text-[#F2AA00]">Ed25519 • SHA256</span>
        </div>

        {{-- Shell Utama Expandable Floating Pill Navbar --}}
        <nav id="whoibuzz-floating-pill"
             aria-label="Navigasi Utama WhoI.Buzz"
             class="floating-pill-shell is-shrunk pointer-events-auto mx-auto inline-flex items-center bg-[#4C2500]/94 text-[#F9E7A9] backdrop-blur-xl border border-[#F2AA00]/60 shadow-[0_16px_42px_-10px_rgba(76,37,0,0.62)] max-w-full">

            {{-- Logo Bulat Tunggal dengan Cincin Orbit Animasi --}}
            <button type="button"
                    id="pill-orb-trigger"
                    aria-expanded="false"
                    aria-label="Buka navigasi WhoI.Buzz"
                    title="WhoI.Buzz — Arahkan kursor atau klik untuk membuka menu"
                    class="pill-orb-btn relative flex items-center justify-center h-10 w-10 rounded-full bg-[#FDF6DC] border-2 border-[#F2AA00] shadow-inner shrink-0 cursor-pointer">
                <span class="wb-orb-ring" aria-hidden="true"></span>
                <img src="{{ asset('images/whoibuzz-mark.png') }}" alt="WhoI.Buzz" class="h-5 w-auto object-contain relative z-10">
                <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full bg-emerald-400 ring-2 ring-[#4C2500]" aria-hidden="true"></span>
            </button>

            {{-- Indikator Mini Saat Mode Shrunk (Agar pill tidak terlihat sepi saat mengecil) --}}
            <div class="pill-shrunk-hint hidden sm:inline-flex items-center gap-2 pl-2.5 pr-2 text-[11px] font-extrabold text-[#FDF6DC] select-none cursor-pointer"
                 onclick="document.getElementById('pill-orb-trigger')?.click()">
                <span class="tracking-tight">WhoI<span class="text-[#F2AA00]">.Buzz</span></span>
                <span class="inline-flex items-center gap-0.5 h-3" aria-hidden="true">
                    <span class="wb-eq-bar"></span>
                    <span class="wb-eq-bar"></span>
                    <span class="wb-eq-bar"></span>
                </span>
                <span class="px-2 py-0.5 rounded-full bg-[#F2AA00]/20 border border-[#F2AA00]/45 text-[10px] font-mono text-[#F2AA00]">
                    @auth {{ strtoupper($user->primaryRole()) }} @else MENU @endauth
                </span>
            </div>

            {{-- Konten Ekspansi Horizontal --}}
            <div class="pill-expandable gap-2">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-extrabold tracking-tight text-[#FDF6DC] hover:text-[#F2AA00] transition shrink-0 pr-1"
                   title="Beranda WhoI.Buzz">
                    <span>WhoI<span class="text-[#F2AA00]">.Buzz</span></span>
                    <span class="hidden lg:inline-block px-2 py-0.5 rounded-full bg-[#F2AA00]/18 border border-[#F2AA00]/40 text-[10px] font-mono text-[#FFE082]">
                        HUB
                    </span>
                </a>

                <span class="hidden md:inline-block h-4 w-px bg-[#F9E7A9]/25 shrink-0"></span>

                {{-- Navigasi Desktop Berikon SVG --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ $isPublicHome ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                        <x-icon name="home" class="w-3.5 h-3.5" />
                        <span>Beranda</span>
                    </a>

                    @auth
                        @role('admin')
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                                <x-icon name="building" class="w-3.5 h-3.5" />
                                <span>Admin</span>
                            </a>
                            <a href="{{ route('admin.users.index') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('admin.users.*') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                                <x-icon name="users" class="w-3.5 h-3.5" />
                                <span>Pengguna</span>
                            </a>
                        @endrole

                        @role('dosen')
                            <a href="{{ route('dosen.dashboard') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('dosen.dashboard') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                                <x-icon name="clipboard-check" class="w-3.5 h-3.5" />
                                <span>Validasi</span>
                            </a>
                        @endrole

                        @role('mahasiswa')
                            <a href="{{ route('mahasiswa.dashboard') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                                <x-icon name="academic-cap" class="w-3.5 h-3.5" />
                                <span>Dashboard</span>
                            </a>
                        @endrole

                        @role('mitra')
                            <a href="{{ route('mitra.dashboard') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('mitra.dashboard') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                                <x-icon name="sparkles" class="w-3.5 h-3.5" />
                                <span>Talenta</span>
                            </a>
                        @endrole

                        @can('lihat-progres')
                            <a href="{{ route('laporan.progres') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('laporan.progres') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                                <x-icon name="chart-bar" class="w-3.5 h-3.5" />
                                <span>Progres</span>
                            </a>
                        @endcan

                        <a href="{{ route('kurikulum-skpi.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('kurikulum-skpi.*') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                            <x-icon name="book-open" class="w-3.5 h-3.5" />
                            <span>SKPI</span>
                        </a>

                        <a href="{{ route('verify.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('verify.*') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                            <x-icon name="qrcode" class="w-3.5 h-3.5" />
                            <span>Verifikasi</span>
                        </a>

                        <a href="{{ route('talent.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('talent.*') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                            <x-icon name="sparkles" class="w-3.5 h-3.5" />
                            <span>Direktori</span>
                        </a>

                        <span class="mx-1 h-5 w-px bg-[#F9E7A9]/25"></span>

                        {{-- Badge Role Aktif --}}
                        <span class="hidden lg:inline-flex items-center gap-1.5 rounded-full bg-[#FDF6DC]/12 border border-[#F2AA00]/40 px-2.5 py-1 text-[10px] font-mono font-extrabold uppercase text-[#FFE082]">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            <span>{{ $user->primaryRole() }}</span>
                        </span>

                        <a href="{{ route('account.show') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('account.*') ? 'bg-[#F2AA00] text-[#4C2500]' : 'bg-[#CD7000] text-[#FDF6DC] hover:bg-[#F2AA00] hover:text-[#4C2500]' }}"
                           title="Info Akun ({{ $user->name }})">
                            <x-icon name="user-circle" class="w-3.5 h-3.5" />
                            <span>Akun</span>
                        </a>

                        <a href="{{ route('logout.confirm') }}"
                           class="inline-flex items-center justify-center rounded-full p-2 text-[#FDF6DC] hover:bg-red-700 hover:text-white transition"
                           title="Keluar dari Sesi">
                            <x-icon name="logout" class="w-4 h-4" />
                        </a>
                    @else
                        @if($isPublicHome)
                            <a href="#layanan-peran"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC] transition">
                                <x-icon name="users" class="w-3.5 h-3.5" />
                                <span>Peran</span>
                            </a>
                            <a href="#alur-skpi"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC] transition">
                                <x-icon name="clipboard-check" class="w-3.5 h-3.5" />
                                <span>Alur SKPI</span>
                            </a>
                            <a href="#tingkat-verifikasi"
                               class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC] transition">
                                <x-icon name="shield-check" class="w-3.5 h-3.5" />
                                <span>3-Tier</span>
                            </a>
                        @endif

                        <a href="{{ route('verify.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('verify.*') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                            <x-icon name="qrcode" class="w-3.5 h-3.5" />
                            <span>Verifikasi</span>
                        </a>

                        <a href="{{ route('talent.index') }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold transition {{ request()->routeIs('talent.*') ? 'bg-[#F2AA00] text-[#4C2500] shadow-sm' : 'text-[#F9E7A9] hover:bg-[#FDF6DC]/15 hover:text-[#FDF6DC]' }}">
                            <x-icon name="sparkles" class="w-3.5 h-3.5" />
                            <span>Talent Pool</span>
                        </a>

                        @if($isPublicHome)
                            <span class="mx-1 h-4 w-px bg-[#F9E7A9]/25"></span>
                            <a href="{{ route('verify.index') }}?code=WB-SKPI-2026-NADIA1"
                               class="inline-flex items-center gap-1.5 rounded-full bg-[#FDF6DC]/14 hover:bg-[#F2AA00] text-[#FFE082] hover:text-[#4C2500] border border-[#F2AA00]/45 px-3 py-1 text-[11px] font-extrabold transition">
                                <x-icon name="shield-check" class="w-3.5 h-3.5" />
                                <span>Uji QR Sah</span>
                            </a>
                        @endif

                        @unless($isPublicHome)
                            <span class="mx-1 h-5 w-px bg-[#F9E7A9]/25"></span>

                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-extrabold transition {{ request()->routeIs('login') ? 'bg-[#F2AA00] text-[#4C2500]' : 'bg-[#F2AA00] hover:bg-[#CD7000] text-[#4C2500] hover:text-[#FDF6DC]' }}">
                                <x-icon name="login" class="w-3.5 h-3.5" />
                                <span>Masuk</span>
                            </a>

                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-extrabold transition {{ request()->routeIs('register') ? 'bg-[#F2AA00] text-[#4C2500]' : 'bg-[#FDF6DC] hover:bg-[#F9E7A9] text-[#4C2500]' }}">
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
                        class="md:hidden inline-flex items-center gap-1.5 rounded-full bg-[#F2AA00] text-[#4C2500] px-3 py-1.5 text-xs font-extrabold cursor-pointer">
                    <x-icon name="menu" class="w-4 h-4" />
                    <span>Menu</span>
                </button>
            </div>
        </nav>

        {{-- Chip Status Kanan (Mengisi ruang kosong kanan pada layar lebar) --}}
        <div class="hidden xl:inline-flex items-center gap-2.5 pointer-events-auto rounded-full bg-[#4C2500]/88 text-[#FDF6DC] backdrop-blur-xl border border-[#F2AA00]/45 px-3.5 py-1.5 shadow-lg wb-nav-sidechip">
            <x-icon name="shield-check" class="w-3.5 h-3.5 text-[#F2AA00]" />
            <span class="text-[11px] font-bold text-[#F9E7A9]">UU PDP Opt-In</span>
            <span class="h-3 w-px bg-[#F9E7A9]/25"></span>
            <a href="{{ route('verify.index') }}" class="text-[11px] font-extrabold text-[#F2AA00] hover:text-[#FFE082] transition">
                Cek Kredensial →
            </a>
        </div>
    </div>

    {{-- Menu Dropdown Mobile --}}
    <div id="pill-mobile-menu" class="pill-mobile-menu md:hidden pointer-events-auto w-[92vw] max-w-sm mt-2">
        <div class="overflow-hidden">
            <div class="rounded-3xl bg-[#4C2500]/96 backdrop-blur-xl border border-[#F2AA00]/45 shadow-2xl p-4 text-[#F9E7A9]">
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-[#FDF6DC]/12 text-[#FDF6DC]">
                        <x-icon name="home" class="w-4 h-4" /><span>Beranda</span>
                    </a>
                    <a href="{{ route('verify.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-[#FDF6DC]/12 text-[#FDF6DC]">
                        <x-icon name="qrcode" class="w-4 h-4" /><span>Verifikasi</span>
                    </a>
                    @auth
                        <a href="{{ $user->dashboardRoute() }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-extrabold bg-[#F2AA00] text-[#4C2500]">
                            <x-icon name="academic-cap" class="w-4 h-4" /><span>Dashboard</span>
                        </a>
                        <a href="{{ route('kurikulum-skpi.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-[#FDF6DC]/12 text-[#FDF6DC]">
                            <x-icon name="book-open" class="w-4 h-4" /><span>Kurikulum</span>
                        </a>
                        @role('admin')
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-[#FDF6DC]/12 text-[#FDF6DC]">
                                <x-icon name="users" class="w-4 h-4" /><span>Pengguna</span>
                            </a>
                        @endrole
                        @can('lihat-progres')
                            <a href="{{ route('laporan.progres') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-[#FDF6DC]/12 text-[#FDF6DC]">
                                <x-icon name="chart-bar" class="w-4 h-4" /><span>Progres</span>
                            </a>
                        @endcan
                        <a href="{{ route('account.show') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-[#CD7000] text-[#FDF6DC]">
                            <x-icon name="user-circle" class="w-4 h-4" /><span>Info Akun</span>
                        </a>
                        <a href="{{ route('logout.confirm') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-extrabold bg-red-800 text-white">
                            <x-icon name="logout" class="w-4 h-4" /><span>Logout</span>
                        </a>
                    @else
                        <a href="{{ route('talent.index') }}" class="col-span-2 flex items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-bold bg-[#FDF6DC]/12 text-[#FDF6DC]">
                            <x-icon name="sparkles" class="w-4 h-4" /><span>Talent Pool</span>
                        </a>
                        @unless($isPublicHome)
                            <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-extrabold bg-[#F2AA00] text-[#4C2500]">
                                <x-icon name="login" class="w-4 h-4" /><span>Masuk</span>
                            </a>
                            <a href="{{ route('register') }}" class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs font-extrabold bg-[#FDF6DC] text-[#4C2500]">
                                <x-icon name="user-plus" class="w-4 h-4" /><span>Daftar</span>
                            </a>
                        @endunless
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>
