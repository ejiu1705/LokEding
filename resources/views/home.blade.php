@extends('layouts.app')

@section('title', 'WhoI.Buzz: Portal Kredensial & E-Portfolio Kampus')

@section('content')
    {{-- HERO EDITORIAL STAGE --}}
    <section class="relative overflow-hidden rounded-2xl espresso-card p-7 sm:p-11 lg:p-12 mb-16">
        <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <h1 class="wb-display text-3xl sm:text-5xl font-bold tracking-tight text-honey-ivory leading-[1.12]">
                    Arsip Kredensial dan SKPI Mahasiswa Tervalidasi Kampus.
                </h1>

                <p class="text-base text-honey-cream/90 leading-relaxed max-w-[60ch]">
                    Pencatatan sertifikat mahasiswa, validasi Dosen Pembimbing Akademik, dan penerbitan SKPI dwibahasa.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @auth
                        <a href="{{ auth()->user()->dashboardRoute() }}"
                           class="btn-shimmer inline-flex items-center gap-2 rounded-xl bg-buzz-gold hover:bg-amber-honey text-espresso-bark hover:text-honey-ivory font-bold text-sm px-6 py-3 transition">
                            <x-icon name="academic-cap" class="w-4 h-4" />
                            <span>Buka Dashboard {{ auth()->user()->roleLabel() }}</span>
                        </a>
                        <a href="{{ route('account.show') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-honey-ivory/12 hover:bg-honey-ivory/22 text-honey-ivory border border-honey-cream/30 font-semibold text-sm px-5 py-3 transition">
                            <span>Info Akun Saya</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="btn-shimmer inline-flex items-center gap-2 rounded-xl bg-buzz-gold hover:bg-amber-honey text-espresso-bark hover:text-honey-ivory font-bold text-sm px-6 py-3 transition">
                            <x-icon name="login" class="w-4 h-4" />
                            <span>Masuk ke Akun</span>
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-honey-ivory hover:bg-honey-cream text-espresso-bark font-bold text-sm px-6 py-3 transition">
                            <x-icon name="user-plus" class="w-4 h-4" />
                            <span>Registrasi Akun Baru</span>
                        </a>
                        <a href="{{ route('verify.index') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-honey-ivory/10 hover:bg-honey-ivory/20 text-honey-ivory border border-honey-cream/28 font-semibold text-sm px-5 py-3 transition">
                            <x-icon name="qrcode" class="w-4 h-4" />
                            <span>Verifikasi QR Publik</span>
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Meja Pemeriksaan & Buku Besar Ringkasan --}}
            <div class="lg:col-span-5">
                <div class="rounded-xl bg-honey-ivory text-espresso-bark border border-buzz-gold p-6">
                    <div class="flex items-center justify-between gap-4 pb-4 border-b border-espresso-bark/15">
                        <img src="{{ asset('images/whoibuzz-logo.png') }}" alt="WHOI.BUZZ" class="h-12 w-auto object-contain">
                        <div class="text-right text-xs">
                            <p class="font-bold text-espresso-bark">Registri Kredensial</p>
                            <p class="text-amber-honey font-semibold">Kurikulum 2026</p>
                        </div>
                    </div>

                    <dl class="grid grid-cols-2 divide-x divide-y divide-espresso-bark/12 border-b border-espresso-bark/15 text-left">
                        <div class="p-3.5">
                            <dt class="text-xs text-espresso-bark/75">Kredensial terbit</dt>
                            <dd class="mt-0.5 text-2xl font-bold tabular-nums text-espresso-bark">{{ $stats['verified_credentials'] }}</dd>
                        </div>
                        <div class="p-3.5">
                            <dt class="text-xs text-espresso-bark/75">Capaian disetujui</dt>
                            <dd class="mt-0.5 text-2xl font-bold tabular-nums text-espresso-bark">{{ $stats['approved_activities'] }}</dd>
                        </div>
                        <div class="p-3.5">
                            <dt class="text-xs text-espresso-bark/75">Mahasiswa tercatat</dt>
                            <dd class="mt-0.5 text-2xl font-bold tabular-nums text-espresso-bark">{{ $stats['active_students'] }}</dd>
                        </div>
                        <div class="p-3.5">
                            <dt class="text-xs text-espresso-bark/75">Portofolio publik</dt>
                            <dd class="mt-0.5 text-2xl font-bold tabular-nums text-espresso-bark">{{ $stats['public_portfolios'] }}</dd>
                        </div>
                    </dl>

                    <form method="GET" action="{{ route('verify.index') }}" class="mt-4">
                        <label for="hero-verify-code" class="block text-xs font-bold text-espresso-bark mb-1.5">
                            Periksa nomor registrasi SKPI
                        </label>
                        <div class="flex gap-2">
                            <input id="hero-verify-code" type="text" name="code" required
                                   placeholder="WB-SKPI-2026-NADIA1"
                                   class="flex-1 rounded-lg bg-honey-ivory border border-espresso-bark/25 px-3.5 py-2 text-xs font-mono text-espresso-bark placeholder:text-espresso-bark/50">
                            <button type="submit"
                                    class="rounded-lg bg-espresso-bark hover:bg-amber-honey text-buzz-gold hover:text-honey-ivory focus-visible:outline-2 focus-visible:outline-amber-honey active:scale-95 motion-reduce:transition-none motion-reduce:transform-none disabled:opacity-55 px-4 py-2 text-xs font-bold transition cursor-pointer">
                                Periksa
                            </button>
                        </div>
                        @if($sampleCredential)
                            <div class="mt-2.5 flex items-center justify-between text-xs text-espresso-bark/80">
                                <span>Contoh dokumen aktif:</span>
                                <a href="{{ route('verify.show', $sampleCredential->registration_number) }}"
                                   class="font-mono font-semibold text-amber-honey hover:text-espresso-bark underline">
                                    {{ $sampleCredential->registration_number }}
                                </a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 1: INDEKS PERAN PENGGUNA --}}
    <section id="layanan-peran" class="mb-20 scroll-mt-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b-2 border-espresso-bark">
            <div>
                <h2 class="wb-display text-2xl sm:text-3xl font-bold text-espresso-bark">Ruang Kerja Sesuai Peran Akademik</h2>
                <p class="mt-1 text-sm text-espresso-bark/80 max-w-[62ch]">
                    Setiap akun masuk ke dashboard khusus yang dibatasi menurut kewenangan akademiknya.
                </p>
            </div>
            @guest
                <a href="{{ route('login') }}" class="text-xs font-bold text-amber-honey hover:text-espresso-bark underline shrink-0">
                    Masuk sesuai akun Anda
                </a>
            @endguest
        </div>

        <div class="divide-y divide-espresso-bark/15 border-b border-espresso-bark/20">
            @foreach([
                [
                    'num' => '01',
                    'role' => 'Mahasiswa',
                    'title' => 'Portofolio & Pengajuan SKPI',
                    'desc' => 'Unggah sertifikat kegiatan, pantau poin kurikulum, cetak CV ATS, dan atur privasi profil.',
                    'scope' => 'Target 100 poin SKPI',
                ],
                [
                    'num' => '02',
                    'role' => 'Dosen Pembimbing Akademik',
                    'title' => 'Tinjauan & Validasi Berkas',
                    'desc' => 'Periksa dokumen asli bimbingan lewat tautan berbatas waktu dan tetapkan keputusan validasi.',
                    'scope' => 'Mahasiswa bimbingan',
                ],
                [
                    'num' => '03',
                    'role' => 'Admin Kemahasiswaan',
                    'title' => 'Penerbitan & Tata Kelola',
                    'desc' => 'Terbitkan sertifikat kampus massal (Auto-Claim Tier 1), kelola akun, dan cabut kredensial.',
                    'scope' => 'Otoritas & audit',
                ],
                [
                    'num' => '04',
                    'role' => 'Mitra Karier & HRD',
                    'title' => 'Pencarian Talenta & Cek QR',
                    'desc' => 'Telusuri direktori mahasiswa publik serta verifikasi keaslian SKPI pelamar.',
                    'scope' => 'Portofolio & QR',
                ],
            ] as $item)
                <article class="wb-ledger-row py-5 px-3 sm:px-4 grid grid-cols-1 lg:grid-cols-12 gap-4 items-baseline transition">
                    <div class="lg:col-span-3 flex items-baseline gap-3">
                        <span class="font-mono text-xs font-semibold text-amber-honey tabular-nums">{{ $item['num'] }}</span>
                        <h3 class="text-base font-bold text-espresso-bark">{{ $item['role'] }}</h3>
                    </div>
                    <div class="lg:col-span-6">
                        <p class="text-sm font-bold text-espresso-bark">{{ $item['title'] }}</p>
                        <p class="mt-1 text-xs text-espresso-bark/85 leading-relaxed max-w-[65ch]">{{ $item['desc'] }}</p>
                    </div>
                    <div class="lg:col-span-3 lg:text-right">
                        <span class="inline-block rounded-lg bg-honey-cream/80 px-3 py-1 text-xs font-semibold text-espresso-bark">
                            {{ $item['scope'] }}
                        </span>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- SECTION 2: ALUR PENERBITAN SKPI --}}
    <section id="alur-skpi" class="mb-20 scroll-mt-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4 space-y-3">
                <h2 class="wb-display text-2xl sm:text-3xl font-bold text-espresso-bark">Alur Validasi hingga Penerbitan SKPI</h2>
                <p class="text-sm text-espresso-bark/85 leading-relaxed">
                    Dokumen melewati pemeriksaan berkas, peninjauan Dosen PA, dan penguncian kriptografi sebelum masuk ke SKPI resmi.
                </p>
                <div class="pt-2">
                    <a href="{{ route('verify.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-espresso-bark hover:bg-amber-honey text-buzz-gold hover:text-honey-ivory px-5 py-2.5 text-xs font-bold transition">
                        <x-icon name="shield-check" class="w-4 h-4" />
                        <span>Uji Portal Verifikasi</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-8 honey-card rounded-2xl overflow-hidden">
                <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-espresso-bark/12 border-b border-espresso-bark/12">
                    <div class="p-6 space-y-2">
                        <div class="flex items-center justify-between text-xs font-semibold text-amber-honey">
                            <span>Tahap 1</span>
                            <span>Vault SHA-256</span>
                        </div>
                        <h3 class="text-base font-bold text-espresso-bark">Pemeriksaan Berkas</h3>
                        <p class="text-xs text-espresso-bark/85 leading-relaxed">
                            Berkas PDF, JPG, atau PNG diperiksa tipe binernya dan dihitung sidik jari SHA-256 guna menolak duplikasi.
                        </p>
                    </div>
                    <div class="p-6 space-y-2">
                        <div class="flex items-center justify-between text-xs font-semibold text-amber-honey">
                            <span>Tahap 2</span>
                            <span>Tautan 5 Menit</span>
                        </div>
                        <h3 class="text-base font-bold text-espresso-bark">Keputusan Dosen PA</h3>
                        <p class="text-xs text-espresso-bark/85 leading-relaxed">
                            Dosen PA meninjau berkas lewat tautan sementara, menetapkan poin, atau meminta revisi.
                        </p>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-espresso-bark/12">
                    <div class="p-6 space-y-2">
                        <div class="flex items-center justify-between text-xs font-semibold text-amber-honey">
                            <span>Tahap 3</span>
                            <span>Segel Ed25519</span>
                        </div>
                        <h3 class="text-base font-bold text-espresso-bark">Penguncian Digital</h3>
                        <p class="text-xs text-espresso-bark/85 leading-relaxed">
                            Capaian disetujui dikunci permanen dan diberi nomor registrasi bertanda tangan kriptografi.
                        </p>
                    </div>
                    <div class="p-6 space-y-2">
                        <div class="flex items-center justify-between text-xs font-semibold text-amber-honey">
                            <span>Tahap 4</span>
                            <span>SKPI &amp; ATS CV</span>
                        </div>
                        <h3 class="text-base font-bold text-espresso-bark">Verifikasi Publik</h3>
                        <p class="text-xs text-espresso-bark/85 leading-relaxed">
                            Mahasiswa mencetak SKPI dwibahasa; mitra memindai QR untuk mengecek status sah atau dicabut.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 3: TIGA TINGKAT VERIFIKASI SERTIFIKAT --}}
    <section id="tingkat-verifikasi" class="mb-20 scroll-mt-24">
        <div class="mb-6">
            <h2 class="wb-display text-2xl sm:text-3xl font-bold text-espresso-bark">Tiga Tingkat Bukti Sertifikat</h2>
        </div>

        <div class="honey-card-strong rounded-2xl border border-amber-honey/35 divide-y divide-espresso-bark/15">
            <div class="p-6 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-3">
                    <x-trust-badge :tier="1" />
                </div>
                <div class="lg:col-span-6">
                    <h3 class="text-base font-bold text-espresso-bark">Terbitan Langsung Kampus</h3>
                    <p class="mt-1 text-xs text-espresso-bark/85 leading-relaxed">
                        Diterbitkan otomatis bagi daftar NIM peserta kegiatan resmi internal kampus tanpa unggah manual.
                    </p>
                </div>
                <div class="lg:col-span-3 lg:text-right text-xs font-semibold text-amber-honey">
                    Direktorat, Fakultas, BEM
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-3">
                    <x-trust-badge :tier="2" />
                </div>
                <div class="lg:col-span-6">
                    <h3 class="text-base font-bold text-espresso-bark">Eksternal Terverifikasi Daring</h3>
                    <p class="mt-1 text-xs text-espresso-bark/85 leading-relaxed">
                        Sertifikat lembaga eksternal yang dilengkapi tautan pemeriksaan keaslian resmi pada domain penerbit.
                    </p>
                </div>
                <div class="lg:col-span-3 lg:text-right text-xs font-semibold text-amber-honey">
                    Puspresnas, BNSP, AWS, Dicoding
                </div>
            </div>

            <div class="p-6 grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
                <div class="lg:col-span-3">
                    <x-trust-badge :tier="3" />
                </div>
                <div class="lg:col-span-6">
                    <h3 class="text-base font-bold text-espresso-bark">Tinjauan Administratif</h3>
                    <p class="mt-1 text-xs text-espresso-bark/85 leading-relaxed">
                        Bukti kepanitiaan atau pelatihan tanpa URL verifikasi publik yang telah diperiksa fisiknya oleh Dosen PA.
                    </p>
                </div>
                <div class="lg:col-span-3 lg:text-right text-xs font-semibold text-espresso-bark/85">
                    Kepanitiaan &amp; komunitas
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 4: DIREKTORI PORTOFOLIO PUBLIK & INTEGRITAS DATA --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch mb-8">
        <div class="lg:col-span-7 honey-card rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <div class="flex items-baseline justify-between gap-4 pb-4 border-b border-espresso-bark/15">
                    <div>
                        <h2 class="wb-display text-xl sm:text-2xl font-bold text-espresso-bark">Profil Mahasiswa Terverifikasi</h2>
                        <p class="text-xs text-espresso-bark/80 mt-0.5">Mahasiswa yang mengaktifkan persetujuan publikasi profil.</p>
                    </div>
                    <a href="{{ route('talent.index') }}" class="text-xs font-bold text-amber-honey hover:text-espresso-bark underline shrink-0">
                        Buka Direktori Talenta
                    </a>
                </div>

                <div class="divide-y divide-espresso-bark/12">
                    @foreach($featuredPortfolios as $fp)
                        <a href="{{ route('portfolio.show', $fp->public_slug) }}"
                           class="group py-4 px-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-honey-cream/45 transition">
                            <div>
                                <div class="flex items-baseline gap-2.5">
                                    <h3 class="text-sm font-bold text-espresso-bark group-hover:text-amber-honey transition">{{ $fp->user->name }}</h3>
                                    <span class="font-mono text-xs text-amber-honey">{{ '@' . $fp->public_slug }}</span>
                                </div>
                                <p class="text-xs text-espresso-bark/80 mt-0.5">{{ $fp->prodi_name }}, Semester {{ $fp->semester }}. {{ str_replace(['•', '—', '–'], [',', '-', '-'], (string) $fp->headline) }}</p>
                            </div>
                            <span class="shrink-0 self-start sm:self-center font-mono text-xs font-bold tabular-nums text-espresso-bark bg-honey-cream px-3 py-1 rounded-lg">
                                {{ $fp->user->activities->sum('awarded_points') }} Poin SKPI
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-espresso-bark/15 flex flex-wrap items-center justify-between gap-3 text-xs">
                <span class="text-espresso-bark/85 font-medium">Pemeriksaan SKPI terbuka bagi mitra industri.</span>
                <div class="flex items-center gap-2">
                    <a href="{{ route('verify.index') }}" class="px-3.5 py-2 rounded-lg bg-espresso-bark text-buzz-gold font-bold hover:bg-amber-honey hover:text-honey-ivory transition">
                        Verifikasi Kode
                    </a>
                    <a href="{{ route('talent.index') }}" class="px-3.5 py-2 rounded-lg bg-honey-cream text-espresso-bark font-bold hover:bg-buzz-gold transition">
                        Cari Kandidat
                    </a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 espresso-card rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <h2 class="wb-display text-xl sm:text-2xl font-bold text-honey-ivory">Perlindungan Data Akademik</h2>
                <ul class="mt-5 divide-y divide-honey-cream/15 text-xs text-honey-cream/90">
                    <li class="py-3 flex items-start gap-3">
                        <x-icon name="shield-check" class="w-4 h-4 text-buzz-gold shrink-0 mt-0.5" />
                        <span><strong class="text-honey-ivory">Berkas Privat:</strong> validasi biner asli, anti-duplikasi SHA-256, dan pratinjau berbatas waktu.</span>
                    </li>
                    <li class="py-3 flex items-start gap-3">
                        <x-icon name="qrcode" class="w-4 h-4 text-buzz-gold shrink-0 mt-0.5" />
                        <span><strong class="text-honey-ivory">Pencabutan Seketika:</strong> kredensial dicabut langsung berstatus tidak berlaku saat QR dipindai.</span>
                    </li>
                    <li class="py-3 flex items-start gap-3">
                        <x-icon name="lock" class="w-4 h-4 text-buzz-gold shrink-0 mt-0.5" />
                        <span><strong class="text-honey-ivory">Privasi UU PDP:</strong> portofolio tertutup secara bawaan hingga pemilik mengaktifkan publikasi.</span>
                    </li>
                    <li class="py-3 flex items-start gap-3">
                        <x-icon name="document-check" class="w-4 h-4 text-buzz-gold shrink-0 mt-0.5" />
                        <span><strong class="text-honey-ivory">Isolasi Akses:</strong> setiap peran dilindungi Policy terhadap akses lintas pengguna.</span>
                    </li>
                </ul>
            </div>

            @guest
                <div class="mt-6 pt-4 border-t border-honey-cream/20 flex flex-wrap gap-2.5">
                    <a href="{{ route('login') }}" class="rounded-lg bg-buzz-gold hover:bg-amber-honey text-espresso-bark hover:text-honey-ivory px-5 py-2.5 text-xs font-bold transition">
                        Masuk Sekarang
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-honey-ivory/14 hover:bg-honey-ivory/24 text-honey-ivory px-5 py-2.5 text-xs font-semibold transition">
                        Daftar Akun
                    </a>
                </div>
            @endguest
        </div>
    </section>
@endsection
