@extends('layouts.app')

@section('title', 'WhoI.Buzz — Portal Kredensial & E-Portfolio Kampus')

@section('content')
    {{-- HERO BERANDA WHOI.BUZZ --}}
    <section class="relative overflow-hidden rounded-[32px] espresso-card p-8 sm:p-12 lg:p-14 mb-6">
        <div class="ambient-orb pointer-events-none absolute -top-28 -right-28 h-80 w-80 rounded-full bg-[#F2AA00]/18 blur-3xl"></div>
        <div class="ambient-orb-reverse pointer-events-none absolute -bottom-28 -left-24 h-72 w-72 rounded-full bg-[#CD7000]/20 blur-3xl"></div>

        <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex items-center gap-2 rounded-full bg-[#F9E7A9]/15 border border-[#F2AA00]/45 px-4 py-1.5 text-xs font-semibold text-[#FDF6DC]">
                        <span class="wb-status-dot h-2 w-2 rounded-full bg-[#F2AA00]"></span>
                        <span>Portal Resmi Kredensial, Portofolio &amp; SKPI Kampus</span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/40 px-3 py-1 text-[11px] font-mono font-bold text-emerald-200">
                        <x-icon name="shield-check" class="w-3.5 h-3.5" />
                        <span>Ed25519 Verified</span>
                    </span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-[#FDF6DC] leading-[1.14]">
                    Rekam Jejak Prestasi &amp;
                    <span class="wb-gradient-text">SKPI Mahasiswa</span>
                    Tervalidasi Kampus.
                </h1>

                <p class="text-sm sm:text-base text-[#F9E7A9]/90 leading-relaxed max-w-2xl">
                    <strong class="text-[#FDF6DC]">WhoI.Buzz</strong> memudahkan mahasiswa mendokumentasikan sertifikat dan kegiatan,
                    mempercepat validasi oleh Dosen Pembimbing Akademik, serta menerbitkan SKPI dwibahasa ber-QR digital
                    yang dapat langsung diperiksa keasliannya oleh perusahaan maupun institusi lain.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    @auth
                        <a href="{{ auth()->user()->dashboardRoute() }}"
                           class="btn-shimmer inline-flex items-center gap-2 rounded-2xl bg-[#F2AA00] hover:bg-[#CD7000] text-[#4C2500] hover:text-[#FDF6DC] font-extrabold text-sm px-7 py-3.5 transition shadow-lg">
                            <span>Buka Dashboard {{ auth()->user()->roleLabel() }}</span>
                            <span>→</span>
                        </a>
                        <a href="{{ route('account.show') }}"
                           class="inline-flex items-center gap-2 rounded-2xl bg-[#FDF6DC]/15 hover:bg-[#FDF6DC]/25 text-[#FDF6DC] border border-[#F9E7A9]/35 font-bold text-sm px-6 py-3.5 transition">
                            Info Akun Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="btn-shimmer inline-flex items-center gap-2 rounded-2xl bg-[#F2AA00] hover:bg-[#CD7000] text-[#4C2500] hover:text-[#FDF6DC] font-extrabold text-sm px-7 py-3.5 transition shadow-lg">
                            <span>Masuk ke Akun</span>
                            <span>→</span>
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 rounded-2xl bg-[#FDF6DC] hover:bg-[#F9E7A9] text-[#4C2500] font-extrabold text-sm px-7 py-3.5 transition shadow">
                            <span>Registrasi Akun Baru</span>
                        </a>
                        <a href="{{ route('verify.index') }}"
                           class="inline-flex items-center gap-2 rounded-2xl bg-[#FDF6DC]/12 hover:bg-[#FDF6DC]/22 text-[#FDF6DC] border border-[#F9E7A9]/30 font-semibold text-sm px-5 py-3.5 transition">
                            Verifikasi QR Publik
                        </a>
                    @endauth
                </div>

                {{-- Mini Highlight Strip di Bawah Tombol Hero (Mengisi area kosong bawah hero kiri) --}}
                <div class="pt-3 grid grid-cols-3 gap-3 max-w-xl border-t border-[#F9E7A9]/15 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#F2AA00]/20 text-[#F2AA00]">
                            <x-icon name="shield-check" class="w-4 h-4" />
                        </span>
                        <div>
                            <p class="font-extrabold text-[#FDF6DC]">Anti-Duplikasi</p>
                            <p class="text-[11px] text-[#F9E7A9]/75">Sidik jari SHA-256</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-[#EA580C]/25 text-[#FFE082]">
                            <x-icon name="document-text" class="w-4 h-4" />
                        </span>
                        <div>
                            <p class="font-extrabold text-[#FDF6DC]">SKPI Dwibahasa</p>
                            <p class="text-[11px] text-[#F9E7A9]/75">Indonesia &amp; Inggris</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-300">
                            <x-icon name="qrcode" class="w-4 h-4" />
                        </span>
                        <div>
                            <p class="font-extrabold text-[#FDF6DC]">Cek QR Instan</p>
                            <p class="text-[11px] text-[#F9E7A9]/75">Tanpa perlu login</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Data & Verifikasi Cepat --}}
            <div class="lg:col-span-5">
                <div class="wb-float-card rounded-[26px] bg-gradient-to-br from-[#FDF6DC] via-[#F9E7A9] to-[#FDF6DC] p-6 sm:p-7 text-[#4C2500] border-2 border-[#F2AA00] shadow-2xl">
                    <div class="flex items-center justify-between gap-4 pb-5 border-b border-[#4C2500]/15">
                        <img src="{{ asset('images/whoibuzz-logo.png') }}" alt="WHOI.BUZZ" class="h-14 sm:h-16 w-auto object-contain">
                        <div class="text-right">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#4C2500] text-[#FDF6DC] text-[10px] font-extrabold uppercase tracking-wider">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                <span>Aktif</span>
                            </span>
                            <p class="text-[11px] font-bold text-[#CD7000] mt-1">Kurikulum SKPI 2026</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-5">
                        <div class="rounded-2xl bg-[#FDF6DC]/95 p-4 border border-[#4C2500]/12">
                            <p class="text-2xl font-extrabold text-[#4C2500]">{{ $stats['verified_credentials'] }}</p>
                            <p class="text-xs font-semibold text-[#4C2500]/80 mt-0.5">Kredensial Terbit</p>
                        </div>
                        <div class="rounded-2xl bg-[#F2AA00]/25 p-4 border border-[#CD7000]/30">
                            <p class="text-2xl font-extrabold text-[#4C2500]">{{ $stats['approved_activities'] }}</p>
                            <p class="text-xs font-semibold text-[#4C2500]/80 mt-0.5">Capaian Disetujui</p>
                        </div>
                        <div class="rounded-2xl bg-[#F2AA00]/25 p-4 border border-[#CD7000]/30">
                            <p class="text-2xl font-extrabold text-[#4C2500]">{{ $stats['active_students'] }}</p>
                            <p class="text-xs font-semibold text-[#4C2500]/80 mt-0.5">Mahasiswa Aktif</p>
                        </div>
                        <div class="rounded-2xl bg-[#FDF6DC]/95 p-4 border border-[#4C2500]/12">
                            <p class="text-2xl font-extrabold text-[#4C2500]">{{ $stats['public_portfolios'] }}</p>
                            <p class="text-xs font-semibold text-[#4C2500]/80 mt-0.5">Portofolio Publik</p>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('verify.index') }}" class="mt-5 pt-4 border-t border-[#4C2500]/15">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-[#4C2500] mb-2">
                            Periksa Nomor Kredensial / SKPI
                        </label>
                        <div class="flex gap-2">
                            <input type="text" name="code" required
                                   placeholder="Masukkan nomor registrasi..."
                                   class="flex-1 rounded-xl bg-white border border-[#4C2500]/25 px-3.5 py-2 text-xs font-mono text-[#4C2500] placeholder:text-[#4C2500]/55 focus:outline-none focus:border-[#CD7000]">
                            <button type="submit"
                                    class="rounded-xl bg-[#4C2500] hover:bg-[#CD7000] text-[#F2AA00] hover:text-[#FDF6DC] px-4 py-2 text-xs font-extrabold transition cursor-pointer">
                                Periksa
                            </button>
                        </div>
                        @if($sampleCredential)
                            <div class="mt-2.5 flex items-center justify-between text-[11px] text-[#4C2500]/80">
                                <span>Contoh kode aktif:</span>
                                <a href="{{ route('verify.show', $sampleCredential->registration_number) }}"
                                   class="font-mono font-extrabold text-[#CD7000] hover:text-[#4C2500] underline">
                                    {{ $sampleCredential->registration_number }} →
                                </a>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- ANIMATED MARQUEE TICKER STRIP (Mengisi ruang transisi antar-section dengan pergerakan hidup) --}}
    <div class="wb-marquee-shell rounded-2xl bg-[#4C2500] text-[#FDF6DC] border border-[#F2AA00]/45 px-4 py-3 mb-11 shadow-md overflow-hidden">
        <div class="wb-marquee-track flex items-center gap-8 text-xs font-bold whitespace-nowrap">
            @for($i = 0; $i < 2; $i++)
                <span class="inline-flex items-center gap-2 text-[#FFE082]">
                    <x-icon name="shield-check" class="w-4 h-4 text-[#F2AA00]" />
                    <span>Tanda Tangan Kriptografi Ed25519 + HMAC-SHA256</span>
                </span>
                <span class="text-[#F2AA00]">•</span>
                <span class="inline-flex items-center gap-2">
                    <x-icon name="academic-cap" class="w-4 h-4 text-emerald-400" />
                    <span>Surat Keterangan Pendamping Ijazah (SKPI) Dwibahasa Resmi</span>
                </span>
                <span class="text-[#F2AA00]">•</span>
                <span class="inline-flex items-center gap-2 text-[#FFE082]">
                    <x-icon name="lock" class="w-4 h-4 text-[#EA580C]" />
                    <span>Private Vault Berkas Sertifikat dengan Temporary Signed URL</span>
                </span>
                <span class="text-[#F2AA00]">•</span>
                <span class="inline-flex items-center gap-2">
                    <x-icon name="sparkles" class="w-4 h-4 text-[#F2AA00]" />
                    <span>Pencarian Talenta Semantik &amp; 1-Click ATS-Friendly CV</span>
                </span>
                <span class="text-[#F2AA00]">•</span>
            @endfor
        </div>
    </div>

    {{-- PERAN PENGGUNA (Diperkaya dengan ikon, daftar kapabilitas, & footer kartu agar tidak kosong) --}}
    <section id="layanan-peran" class="mb-12 scroll-mt-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-widest text-[#CD7000]">Layanan Sesuai Peran</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4C2500] mt-1">Dashboard Khusus untuk Setiap Pengguna</h2>
            </div>
            @guest
                <a href="{{ route('login') }}" class="text-xs font-bold text-[#CD7000] hover:text-[#4C2500] underline">
                    Masuk sesuai akun Anda →
                </a>
            @endguest
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                [
                    'tag' => 'Mahasiswa',
                    'icon' => 'academic-cap',
                    'badge' => 'Portofolio & SKPI',
                    'title' => 'Portofolio & Pengajuan SKPI',
                    'desc' => 'Unggah bukti kegiatan, pantau progres poin kelulusan dan peta kompetensi, cetak CV siap lamaran, serta bagikan sertifikat ke LinkedIn.',
                    'points' => ['Ekstraksi sertifikat otomatis', 'Radar kompetensi 5 domain', 'Kontrol privasi profil UU PDP'],
                    'progress' => '100 Poin Ambang Lulus',
                ],
                [
                    'tag' => 'Dosen PA',
                    'icon' => 'clipboard-check',
                    'badge' => 'Validasi Akademik',
                    'title' => 'Tinjauan & Validasi Berkas',
                    'desc' => 'Periksa bukti sertifikat mahasiswa langsung berdampingan dengan formulir penilaian, berikan catatan revisi, atau setujui secara massal.',
                    'points' => ['Split-screen dokumen & nilai', 'Persetujuan massal (Bulk Approve)', 'Laporan progres mahasiswa bimbingan'],
                    'progress' => 'Signed Preview 5 Menit',
                ],
                [
                    'tag' => 'Admin Kemahasiswaan',
                    'icon' => 'building',
                    'badge' => 'Otoritas Kampus',
                    'title' => 'Penerbitan & Tata Kelola',
                    'desc' => 'Terbitkan sertifikat kegiatan internal kampus sekaligus untuk banyak NIM, atur kategori poin SKPI, kelola akun, dan pantau riwayat audit.',
                    'points' => ['Auto-Claim Tier 1 (Gold Badge)', 'Pencabutan kredensial real-time', 'Manajemen pengguna & sinkronisasi'],
                    'progress' => 'Audit Log Terpusat',
                ],
                [
                    'tag' => 'Mitra Karier / HRD',
                    'icon' => 'sparkles',
                    'badge' => 'Rekrutmen Industri',
                    'title' => 'Pencarian Talenta & Cek QR',
                    'desc' => 'Telusuri kandidat mahasiswa berdasarkan keahlian tervalidasi dan pastikan keaslian SKPI pelamar secara langsung lewat kode QR.',
                    'points' => ['Pencarian talenta berbasis skill', 'Filter program studi & semester', 'Verifikasi QR kriptografi instan'],
                    'progress' => 'Akses Talenta Opt-In',
                ],
            ] as $item)
                <div class="honey-card rounded-3xl p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-block px-3 py-1 rounded-full bg-[#F9E7A9] border border-[#CD7000]/35 text-[11px] font-extrabold text-[#4C2500]">
                                {{ $item['tag'] }}
                            </span>
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-[#4C2500] text-[#F2AA00] shadow-sm">
                                <x-icon :name="$item['icon']" class="w-4 h-4" />
                            </span>
                        </div>

                        <h3 class="mt-3.5 text-base font-extrabold text-[#4C2500]">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-xs text-[#4C2500]/85 leading-relaxed">{{ $item['desc'] }}</p>

                        <ul class="mt-4 pt-3 border-t border-[#4C2500]/12 space-y-1.5 text-[11px] text-[#4C2500]/90">
                            @foreach($item['points'] as $pt)
                                <li class="flex items-center gap-2 font-semibold">
                                    <span class="h-1.5 w-1.5 rounded-full bg-[#EA580C] shrink-0"></span>
                                    <span>{{ $pt }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-5 pt-3 border-t border-[#4C2500]/12 flex items-center justify-between text-[11px]">
                        <span class="font-mono font-bold text-[#CD7000]">{{ $item['progress'] }}</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#4C2500]/10 font-extrabold text-[#4C2500]">{{ $item['badge'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ALUR KERJA 4 LANGKAH (Section baru untuk mengisi alur informasi secara visual) --}}
    <section id="alur-skpi" class="mb-12 scroll-mt-24">
        <div class="honey-card-strong rounded-[30px] p-7 sm:p-9 border-2 border-[#F2AA00]/65">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-widest text-[#EA580C]">Alur Terintegrasi</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4C2500] mt-1">Bagaimana WhoI.Buzz Bekerja</h2>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#4C2500] text-[#F2AA00] px-3.5 py-1.5 text-xs font-mono font-bold">
                    <x-icon name="shield-check" class="w-3.5 h-3.5" />
                    <span>End-to-End Verified Pipeline</span>
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach([
                    [
                        'step' => '01',
                        'title' => 'Unggah & Ekstraksi Pintar',
                        'desc' => 'Mahasiswa mengunggah sertifikat (PDF/JPG/PNG) atau menerima Auto-Claim Tier 1 langsung dari kegiatan kampus.',
                        'meta' => 'SHA-256 + Magic Bytes Check',
                    ],
                    [
                        'step' => '02',
                        'title' => 'Validasi Dosen PA',
                        'desc' => 'Dosen Pembimbing memeriksa berkas asli melalui tautan pratinjau privat, menetapkan bobot poin, atau meminta revisi.',
                        'meta' => 'Temporary Signed URL 5m',
                    ],
                    [
                        'step' => '03',
                        'title' => 'Segel Kriptografi & Kunci',
                        'desc' => 'Capaian yang disetujui dikunci permanen (immutable) dan diterbitkan nomor registrasi bersegel Ed25519 + QR SVG.',
                        'meta' => 'Ed25519 + HMAC-SHA256',
                    ],
                    [
                        'step' => '04',
                        'title' => 'SKPI Dwibahasa & Karier',
                        'desc' => 'Mahasiswa mencetak SKPI dwibahasa & CV ramah ATS; HRD memindai QR untuk memverifikasi keaslian secara real-time.',
                        'meta' => 'Instant Public QR Verify',
                    ],
                ] as $flow)
                    <div class="rounded-2xl bg-[#FDF6DC]/95 border border-[#4C2500]/15 p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded-xl bg-[#4C2500] text-[#F2AA00] font-mono text-xs font-extrabold">
                                    TAHAP {{ $flow['step'] }}
                                </span>
                                <span class="h-2 w-2 rounded-full bg-[#EA580C]"></span>
                            </div>
                            <h3 class="mt-3 text-sm font-extrabold text-[#4C2500]">{{ $flow['title'] }}</h3>
                            <p class="mt-1.5 text-xs text-[#4C2500]/80 leading-relaxed">{{ $flow['desc'] }}</p>
                        </div>
                        <div class="mt-4 pt-2.5 border-t border-[#4C2500]/10">
                            <span class="font-mono text-[10px] font-bold text-[#CD7000]">{{ $flow['meta'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TINGKAT VERIFIKASI (Diperkaya dengan indikator bobot & contoh penerbit) --}}
    <section id="tingkat-verifikasi" class="mb-12 scroll-mt-24">
        <div class="mb-6">
            <p class="text-xs font-extrabold uppercase tracking-widest text-[#CD7000]">Transparansi Validasi</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4C2500] mt-1">Tiga Tingkat Verifikasi Sertifikat</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="honey-card-strong rounded-3xl p-6 border-2 border-[#F2AA00] flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <x-trust-badge :tier="1" />
                        <span class="font-mono text-xs font-extrabold text-[#CD7000]">100% Trust</span>
                    </div>
                    <h3 class="mt-3.5 text-lg font-extrabold text-[#4C2500]">Terbitan Langsung Kampus</h3>
                    <p class="mt-2 text-xs text-[#4C2500]/85 leading-relaxed">
                        Diterbitkan otomatis oleh unit kemahasiswaan untuk kegiatan resmi internal kampus. Mahasiswa tidak perlu mengunggah ulang berkas.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-[#4C2500]/15 space-y-2 text-[11px]">
                    <div class="w-full h-2 rounded-full bg-[#4C2500]/12 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-[#F2AA00] to-[#EA580C]" style="width: 98%"></div>
                    </div>
                    <div class="flex justify-between font-bold text-[#4C2500]/85">
                        <span>Sumber: Direktorat / BEM / Prodi</span>
                        <span class="text-[#CD7000]">Auto-Claim</span>
                    </div>
                </div>
            </div>

            <div class="honey-card rounded-3xl p-6 border border-[#CD7000]/40 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <x-trust-badge :tier="2" />
                        <span class="font-mono text-xs font-extrabold text-[#CD7000]">URL Terverifikasi</span>
                    </div>
                    <h3 class="mt-3.5 text-lg font-extrabold text-[#4C2500]">Eksternal Terverifikasi Daring</h3>
                    <p class="mt-2 text-xs text-[#4C2500]/85 leading-relaxed">
                        Sertifikat dari lembaga eksternal (seperti BNSP, AWS, Google, Dicoding, Coursera, atau Credly) yang dilengkapi tautan verifikasi resmi.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-[#4C2500]/15 space-y-2 text-[11px]">
                    <div class="w-full h-2 rounded-full bg-[#4C2500]/12 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-[#CD7000] to-[#F2AA00]" style="width: 88%"></div>
                    </div>
                    <div class="flex justify-between font-bold text-[#4C2500]/85">
                        <span>Sumber: AWS / BNSP / Puspresnas</span>
                        <span class="text-[#CD7000]">Cek Tautan</span>
                    </div>
                </div>
            </div>

            <div class="honey-card rounded-3xl p-6 border border-[#4C2500]/25 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <x-trust-badge :tier="3" />
                        <span class="font-mono text-xs font-extrabold text-[#4C2500]">Review Dosen PA</span>
                    </div>
                    <h3 class="mt-3.5 text-lg font-extrabold text-[#4C2500]">Tinjauan Administratif</h3>
                    <p class="mt-2 text-xs text-[#4C2500]/85 leading-relaxed">
                        Sertifikat eksternal tanpa tautan verifikasi daring yang telah diperiksa secara langsung berdasarkan bukti dokumen oleh Dosen PA.
                    </p>
                </div>
                <div class="mt-5 pt-3 border-t border-[#4C2500]/15 space-y-2 text-[11px]">
                    <div class="w-full h-2 rounded-full bg-[#4C2500]/12 overflow-hidden">
                        <div class="h-full rounded-full bg-[#4C2500]" style="width: 76%"></div>
                    </div>
                    <div class="flex justify-between font-bold text-[#4C2500]/85">
                        <span>Sumber: Kepanitiaan / Komunitas</span>
                        <span class="text-[#4C2500]">Validasi Berkas</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KEAMANAN & PORTOFOLIO PUBLIK --}}
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-10">
        <div class="lg:col-span-5 espresso-card rounded-3xl p-7 flex flex-col justify-between">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-widest text-[#F2AA00]">Perlindungan Data &amp; Integritas</p>
                <h2 class="mt-1.5 text-xl font-extrabold text-[#FDF6DC]">Keamanan Dokumen Akademik</h2>
                <ul class="mt-5 space-y-3 text-xs text-[#F9E7A9]/90">
                    <li class="flex items-start gap-2.5">
                        <x-icon name="shield-check" class="w-4 h-4 text-[#F2AA00] shrink-0 mt-0.5" />
                        <span><strong class="text-[#FDF6DC]">Penyimpanan Berkas Privat:</strong> pengecekan tipe file asli, deteksi duplikasi otomatis, serta tautan pratinjau berbatas waktu.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <x-icon name="qrcode" class="w-4 h-4 text-[#F2AA00] shrink-0 mt-0.5" />
                        <span><strong class="text-[#FDF6DC]">Tanda Tangan Digital &amp; Status Pencabutan:</strong> setiap QR terikat tanda tangan kriptografi dan langsung memperbarui status jika dokumen dicabut.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <x-icon name="lock" class="w-4 h-4 text-[#F2AA00] shrink-0 mt-0.5" />
                        <span><strong class="text-[#FDF6DC]">Privasi Bawaan (UU PDP):</strong> halaman profil publik nonaktif sampai diaktifkan sendiri oleh mahasiswa, lengkap dengan kontrol visibilitas per item.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <x-icon name="document-check" class="w-4 h-4 text-[#F2AA00] shrink-0 mt-0.5" />
                        <span><strong class="text-[#FDF6DC]">Catatan Terkunci &amp; Riwayat Audit:</strong> data kegiatan yang telah disetujui dikunci permanen agar tidak dapat dimanipulasi.</span>
                    </li>
                </ul>
            </div>

            @guest
                <div class="mt-6 pt-5 border-t border-[#F9E7A9]/20 flex flex-wrap gap-2.5">
                    <a href="{{ route('login') }}" class="rounded-xl bg-[#F2AA00] hover:bg-[#CD7000] text-[#4C2500] hover:text-[#FDF6DC] px-5 py-2.5 text-xs font-extrabold transition">
                        Masuk Sekarang
                    </a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-[#FDF6DC]/15 hover:bg-[#FDF6DC]/25 text-[#FDF6DC] px-5 py-2.5 text-xs font-bold transition">
                        Daftar Akun
                    </a>
                </div>
            @endguest
        </div>

        <div class="lg:col-span-7 honey-card rounded-3xl p-7 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-5">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-widest text-[#CD7000]">Portofolio Publik</p>
                        <h2 class="text-xl font-extrabold text-[#4C2500] mt-0.5">Profil Mahasiswa Terverifikasi</h2>
                    </div>
                    <a href="{{ route('talent.index') }}" class="text-xs font-bold text-[#CD7000] hover:text-[#4C2500] underline">
                        Lihat Direktori Talenta →
                    </a>
                </div>

                <div class="space-y-3.5">
                    @foreach($featuredPortfolios as $fp)
                        <a href="{{ route('portfolio.show', $fp->public_slug) }}"
                           class="group block rounded-2xl bg-[#FDF6DC] hover:bg-[#F9E7A9]/80 border border-[#4C2500]/15 hover:border-[#CD7000]/50 p-4 transition">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-extrabold text-[#4C2500] group-hover:text-[#CD7000] transition">{{ $fp->user->name }}</h3>
                                        <span class="font-mono text-[11px] font-bold text-[#CD7000]">{{ '@' . $fp->public_slug }}</span>
                                    </div>
                                    <p class="text-xs text-[#4C2500]/80 mt-0.5">{{ $fp->prodi_name }} • Semester {{ $fp->semester }} — {{ $fp->headline }}</p>
                                    @if(!empty($fp->skills_json))
                                        <div class="mt-2 flex flex-wrap gap-1.5">
                                            @foreach(array_slice($fp->skills_json, 0, 4) as $sk)
                                                <span class="px-2 py-0.5 rounded-md bg-[#4C2500]/8 text-[10px] font-bold text-[#4C2500]">{{ $sk }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <span class="shrink-0 self-start sm:self-center px-3 py-1 rounded-full bg-[#4C2500] text-[#F2AA00] text-[11px] font-extrabold whitespace-nowrap">
                                    {{ $fp->user->activities->sum('awarded_points') }} Poin SKPI
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Bar Informasi Tambahan di Bawah Daftar Portofolio (Agar bagian bawah kartu kanan tidak kosong) --}}
            <div class="mt-5 pt-4 border-t border-[#4C2500]/12 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2 text-[#4C2500]/85 font-semibold">
                    <x-icon name="sparkles" class="w-4 h-4 text-[#EA580C]" />
                    <span>Ingin merekrut kandidat atau memverifikasi SKPI pelamar?</span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('verify.index') }}" class="px-3.5 py-1.5 rounded-xl bg-[#4C2500] text-[#F2AA00] font-extrabold hover:bg-[#CD7000] hover:text-[#FDF6DC] transition">
                        Buka Portal QR
                    </a>
                    <a href="{{ route('talent.index') }}" class="px-3.5 py-1.5 rounded-xl bg-[#F9E7A9] border border-[#CD7000]/40 text-[#4C2500] font-extrabold hover:bg-[#F2AA00] transition">
                        Cari Talenta
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
