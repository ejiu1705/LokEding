@extends('layouts.public')

@section('title', 'LokEding — Sistem Sertifikat & Portofolio Mahasiswa Institut Teknologi Bangkalan')

@section('content')
{{-- Functional Academic Header (Anti-AI-Slop: Langsung fungsional ke pencarian & data nyata ITB) --}}
<section class="lok-blueprint-surface py-4 py-lg-5">
    <div class="container-fluid px-3 px-md-4 py-2" style="max-width: 1320px;">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7" data-reveal>
                <div class="lok-reg-tag mb-3">
                    <i class="bi bi-patch-check-fill"></i>
                    <span>INSTITUT TEKNOLOGI BANGKALAN · REPOSITORI KREDENSIAL {{ date('Y') }}</span>
                </div>

                <h1 class="display-5 fw-bold text-white lh-sm mb-3" style="letter-spacing: -0.025em;">
                    Direktori Sertifikat Terverifikasi &amp; Portofolio Mahasiswa ITB
                </h1>

                <p class="mb-4" style="color: rgba(208, 235, 226, 0.86); font-size: 1.03rem; max-width: 600px;">
                    Telusuri rekam jejak kompetensi, sertifikasi profesi tervalidasi BAAK, karya perangkat lunak, dan pengalaman organisasi mahasiswa aktif Institut Teknologi Bangkalan.
                </p>

                {{-- Pencarian Cepat Langsung ke Direktori --}}
                <form method="GET" action="{{ route('direktori.index') }}" class="p-2 rounded-3 bg-white shadow-lg mb-3" style="max-width: 620px;">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-transparent border-0 text-secondary">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" name="cari" placeholder="Cari nama, NIM, atau keahlian (mis. Laravel)..."
                                       class="form-control border-0 shadow-none">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select name="prodi" class="form-select form-select-sm border-0 bg-light">
                                <option value="">Semua Program Studi</option>
                                @foreach ($programStudis as $prodi)
                                    <option value="{{ $prodi->id }}">{{ $prodi->kode_prodi }} — {{ $prodi->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary btn-sm" style="min-height: 34px;">Cari</button>
                        </div>
                    </div>
                </form>

                {{-- Filter Cepat Keahlian Populer dari Database --}}
                @if ($keahlianPopuler->isNotEmpty())
                    <div class="d-flex flex-wrap align-items-center gap-2 small">
                        <span class="font-mono-tabular" style="color: rgba(208, 235, 226, 0.72); font-size: 0.74rem;">Keahlian:</span>
                        @foreach ($keahlianPopuler->take(5) as $skill)
                            <a href="{{ route('direktori.index', ['keahlian' => $skill->nama_keahlian]) }}"
                               class="text-decoration-none px-2 py-1 rounded"
                               style="background: rgba(208, 235, 226, 0.12); border: 1px solid rgba(208, 235, 226, 0.24); color: var(--itb-mint); font-size: 0.76rem;">
                                {{ $skill->nama_keahlian }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Panel Kanan: Statistik Nyata Database ITB --}}
            <div class="col-lg-5" data-reveal data-reveal-delay="120">
                <div class="rounded-3 p-4"
                     style="background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(208, 235, 226, 0.22);">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom"
                         style="border-color: rgba(208, 235, 226, 0.16) !important;">
                        <span class="font-mono-tabular small fw-semibold" style="color: var(--itb-mint);">
                            <i class="bi bi-database-check me-1"></i>RINGKASAN DATA TERVERIFIKASI
                        </span>
                        <span class="font-mono-tabular" style="font-size: 0.7rem; color: rgba(255,255,255,0.65);">LIVE DB</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-2" style="background: rgba(11, 19, 38, 0.55); border: 1px solid rgba(91, 147, 164, 0.25);">
                                <div class="fs-2 fw-bold font-mono-tabular text-white lh-1 mb-1" data-count-to="{{ $statistik['sertifikat_disetujui'] }}">
                                    {{ $statistik['sertifikat_disetujui'] }}
                                </div>
                                <div class="small" style="color: var(--itb-mint); font-size: 0.78rem;">Sertifikat Disetujui BAAK</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-2" style="background: rgba(11, 19, 38, 0.55); border: 1px solid rgba(91, 147, 164, 0.25);">
                                <div class="fs-2 fw-bold font-mono-tabular text-white lh-1 mb-1" data-count-to="{{ $statistik['mahasiswa'] }}">
                                    {{ $statistik['mahasiswa'] }}
                                </div>
                                <div class="small" style="color: var(--itb-mint); font-size: 0.78rem;">Mahasiswa Aktif ITB</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-2" style="background: rgba(11, 19, 38, 0.55); border: 1px solid rgba(91, 147, 164, 0.25);">
                                <div class="fs-2 fw-bold font-mono-tabular text-white lh-1 mb-1" data-count-to="{{ $statistik['portofolio'] }}">
                                    {{ $statistik['portofolio'] }}
                                </div>
                                <div class="small" style="color: var(--itb-mint); font-size: 0.78rem;">Karya Portofolio Publik</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-2" style="background: rgba(11, 19, 38, 0.55); border: 1px solid rgba(91, 147, 164, 0.25);">
                                <div class="fs-2 fw-bold font-mono-tabular text-white lh-1 mb-1" data-count-to="{{ $statistik['prodi'] }}">
                                    {{ $statistik['prodi'] }}
                                </div>
                                <div class="small" style="color: var(--itb-mint); font-size: 0.78rem;">Program Studi Terdaftar</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2"
                         style="border-color: rgba(208, 235, 226, 0.16) !important;">
                        <span class="small" style="color: rgba(255,255,255,0.8);">Punya nomor sertifikat ITB untuk dicek?</span>
                        <a href="{{ route('cek.sertifikat') }}" class="btn btn-mint btn-sm">
                            <i class="bi bi-shield-check me-1"></i>Cek Keaslian
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Sebaran Program Studi ITB --}}
<section class="py-4 border-bottom" style="background: rgba(255, 255, 255, 0.76); backdrop-filter: blur(6px); border-color: var(--border-subtle) !important;">
    <div class="container-fluid px-3 px-md-4" style="max-width: 1320px;">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="font-mono-tabular small fw-bold text-uppercase" style="color: var(--itb-slate); letter-spacing: 0.06em;">
                Telusuri per Program Studi ITB
            </div>
            <a href="{{ route('direktori.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--itb-cerulean-dark);">
                Lihat semua mahasiswa <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-2">
            @foreach ($programStudis as $idx => $prodi)
                <div class="col-6 col-md-4 col-lg" data-reveal data-reveal-delay="{{ $idx * 45 }}">
                    <a href="{{ route('direktori.index', ['prodi' => $prodi->id]) }}"
                       class="lok-card lok-card-interactive p-3 d-block text-decoration-none h-100">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="lok-badge-tech fw-bold">{{ $prodi->kode_prodi }}</span>
                            <span class="font-mono-tabular small fw-bold" style="color: var(--itb-cerulean-dark);">{{ $prodi->mahasiswas_count }}</span>
                        </div>
                        <div class="small fw-bold" style="color: var(--itb-midnight);">{{ $prodi->nama }}</div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Direktori Mahasiswa Unggulan --}}
<section class="py-5">
    <div class="container-fluid px-3 px-md-4" style="max-width: 1320px;">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal>
            <div>
                <span class="lok-reg-tag-light mb-2">PROFIL TERVERIFIKASI</span>
                <h2 class="h3 fw-bold mb-1" style="color: var(--itb-midnight);">Mahasiswa dengan Capaian Terdokumentasi</h2>
                <p class="small text-secondary mb-0">
                    Diurutkan berdasarkan jumlah sertifikat yang telah disahkan oleh verifikator BAAK ITB.
                </p>
            </div>
            <a href="{{ route('direktori.index') }}" class="btn btn-outline-slate btn-sm">
                <i class="bi bi-search me-1"></i>Buka Direktori Lengkap
            </a>
        </div>

        @if ($mahasiswaUnggulan->isEmpty())
            <x-empty-state icon="bi-people"
                           title="Belum ada profil mahasiswa terdaftar"
                           description="Akun mahasiswa aktif diterbitkan oleh BAAK Institut Teknologi Bangkalan."
                           :actionUrl="route('login')"
                           actionLabel="Masuk Portal Civitas" />
        @else
            <div class="row g-3">
                @foreach ($mahasiswaUnggulan as $idx => $mhs)
                    <div class="col-md-6 col-lg-4" data-reveal data-reveal-delay="{{ ($idx % 3) * 70 }}">
                        <div class="lok-card lok-card-interactive p-4 h-100 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="lok-avatar" style="width: 50px; height: 50px; font-size: 0.95rem;">
                                    @if ($mhs->fotoUrl())
                                        <img src="{{ $mhs->fotoUrl() }}" alt="{{ $mhs->user->name }}">
                                    @else
                                        {{ $mhs->inisial() }}
                                    @endif
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <h3 class="h6 fw-bold mb-0 text-truncate" style="color: var(--itb-midnight);">
                                        <a href="{{ route('profil.publik.nim', $mhs->nim) }}" class="text-decoration-none" style="color: inherit;">
                                            {{ $mhs->user->name }}
                                        </a>
                                    </h3>
                                    <div class="font-mono-tabular small text-secondary" style="font-size: 0.76rem;">
                                        {{ $mhs->nim }} · {{ $mhs->programStudi->kode_prodi }} '{{ substr((string) $mhs->angkatan, -2) }}
                                    </div>
                                    <div class="small text-secondary mt-1" style="line-height: 1.35;">
                                        {{ \Illuminate\Support\Str::limit($mhs->headline ?: $mhs->programStudi->nama, 68) }}
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-1 mb-3">
                                @foreach ($mhs->keahlians->take(3) as $skill)
                                    <span class="lok-badge-tech">{{ $skill->nama_keahlian }}</span>
                                @endforeach
                                @if ($mhs->keahlians_count > 3)
                                    <span class="lok-badge-tech">+{{ $mhs->keahlians_count - 3 }}</span>
                                @endif
                            </div>

                            <div class="mt-auto pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div class="d-flex gap-3 font-mono-tabular small">
                                    <span title="Sertifikat Terverifikasi" style="color: var(--status-approved);">
                                        <i class="bi bi-patch-check-fill me-1"></i>{{ $mhs->sertifikat_disetujui_count }}
                                    </span>
                                    <span title="Karya Portofolio" style="color: var(--itb-slate);">
                                        <i class="bi bi-kanban me-1"></i>{{ $mhs->portofolios_count }}
                                    </span>
                                </div>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-outline-slate btn-sm"
                                            data-copy-text="{{ route('profil.publik.nim', $mhs->nim) }}"
                                            data-copy-label="Tautan profil {{ $mhs->user->name }} disalin."
                                            title="Salin Tautan Profil">
                                        <i class="bi bi-share"></i>
                                    </button>
                                    <a href="{{ route('profil.publik.nim', $mhs->nim) }}" class="btn btn-mint btn-sm">
                                        Lihat Profil <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Sertifikat Terverifikasi Terbaru + Alur 4 Aktor --}}
<section class="py-5 border-top" style="background: rgba(255, 255, 255, 0.72); backdrop-filter: blur(6px); border-color: var(--border-subtle) !important;">
    <div class="container-fluid px-3 px-md-4" style="max-width: 1320px;">
        <div class="row g-4">
            <div class="col-lg-7" data-reveal>
                <span class="lok-reg-tag-light mb-2">ARSIP SAH BAAK ITB</span>
                <h2 class="h4 fw-bold mb-1" style="color: var(--itb-midnight);">Sertifikat Terverifikasi Terbaru</h2>
                <p class="small text-secondary mb-3">Klik pratinjau untuk memeriksa bukti dokumen resmi yang telah disetujui.</p>

                @if ($sertifikatTerverifikasi->isEmpty())
                    <div class="p-4 border rounded text-secondary small">Belum ada sertifikat terverifikasi.</div>
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach ($sertifikatTerverifikasi as $srt)
                            <div class="lok-card lok-card-interactive p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div class="min-w-0 flex-grow-1">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="lok-badge lok-badge-prodi">{{ $srt->kategori->nama }}</span>
                                        <span class="font-mono-tabular small text-secondary" style="font-size: 0.72rem;">
                                            {{ $srt->nomor_sertifikat }}
                                        </span>
                                    </div>
                                    <div class="fw-bold small" style="color: var(--itb-midnight);">{{ $srt->judul }}</div>
                                    <div class="small text-secondary">
                                        <a href="{{ route('profil.publik.nim', $srt->mahasiswa->nim) }}" class="fw-semibold text-decoration-none">
                                            {{ $srt->mahasiswa->user->name }}
                                        </a>
                                        · {{ $srt->penyelenggara }}
                                    </div>
                                </div>
                                <div class="d-flex gap-1">
                                    @if ($srt->fileUrl())
                                        <button type="button" class="btn btn-outline-slate btn-sm"
                                                data-cert-preview
                                                data-cert-title="{{ $srt->judul }}"
                                                data-cert-issuer="{{ $srt->penyelenggara }}"
                                                data-cert-number="{{ $srt->nomor_sertifikat }}"
                                                data-cert-date="{{ $srt->tanggal_terbit?->translatedFormat('d M Y') }}"
                                                data-cert-url="{{ $srt->fileUrl() }}"
                                                data-cert-pdf="{{ $srt->isPdf() ? '1' : '0' }}"
                                                data-cert-cred="{{ $srt->tautan_kredensial ?? '' }}">
                                            <i class="bi bi-eye me-1"></i>Pratinjau
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-5" data-reveal data-reveal-delay="120">
                <div class="lok-card p-4 h-100" style="background: var(--bg-canvas);">
                    <span class="lok-reg-tag-light mb-2">TATA KELOLA KAMPUS</span>
                    <h2 class="h5 fw-bold mb-3" style="color: var(--itb-midnight);">Alur Verifikasi 4 Aktor ITB</h2>

                    <div class="lok-timeline">
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="fw-bold small" style="color: var(--itb-midnight);">1. Mahasiswa Mengunggah Bukti</div>
                            <div class="small text-secondary">Unggah sertifikat PDF/gambar (maks. 4 MB), portofolio, keahlian, dan pengalaman.</div>
                        </div>
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="fw-bold small" style="color: var(--itb-midnight);">2. Admin BAAK Memverifikasi</div>
                            <div class="small text-secondary">Pemeriksaan keabsahan nomor dokumen dan berkas lengkap dengan log audit verifikator.</div>
                        </div>
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="fw-bold small" style="color: var(--itb-midnight);">3. Dosen Wali Memantau Progres</div>
                            <div class="small text-secondary">Peninjauan khusus mahasiswa perwalian serta pemberian catatan rekomendasi akademik.</div>
                        </div>
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="fw-bold small" style="color: var(--itb-midnight);">4. Publikasi Profil Terkurasi</div>
                            <div class="small text-secondary">Hanya sertifikat berstatus <strong>Disetujui</strong> yang tampil pada tautan publik <code>/m/{nim}</code>.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Seksi Eksplisit: Tujuan & Peruntukan LokEding Institut Teknologi Bangkalan --}}
<section class="py-5 border-top" style="border-color: var(--border-subtle) !important;">
    <div class="container-fluid px-3 px-md-4" style="max-width: 1320px;">
        <div class="mb-4" data-reveal>
            <span class="lok-reg-tag-light mb-2">TUJUAN &amp; PERUNTUKAN PLATFORM</span>
            <h2 class="h3 fw-bold mb-1" style="color: var(--itb-midnight);">Untuk Siapa LokEding Dibuat?</h2>
            <p class="small text-secondary mb-0" style="max-width: 720px;">
                LokEding dirancang khusus sebagai sistem dokumentasi sertifikat terverifikasi dan portofolio akademik resmi <strong>Institut Teknologi Bangkalan (ITB)</strong> bagi empat pihak utama berikut:
            </p>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-xl-3" data-reveal data-reveal-delay="40">
                <div class="lok-card lok-card-interactive p-4 h-100 d-flex flex-column">
                    <div class="lok-stat-icon mb-3"><i class="bi bi-person-vcard-fill"></i></div>
                    <h3 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">Mahasiswa Aktif ITB</h3>
                    <p class="small text-secondary mb-3 flex-grow-1">
                        Mengarsipkan sertifikat lomba, sertifikasi profesi, magang, portofolio karya, keahlian, dan pengalaman organisasi dalam satu profil publik terverifikasi (<code>/m/{nim}</code>) siap dibagikan untuk magang maupun wisuda.
                    </p>
                    <span class="font-mono-tabular small fw-semibold" style="color: var(--itb-cerulean-dark); font-size: 0.72rem;">AKUN DITERBITKAN BAAK</span>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-reveal data-reveal-delay="90">
                <div class="lok-card lok-card-interactive p-4 h-100 d-flex flex-column">
                    <div class="lok-stat-icon mb-3"><i class="bi bi-mortarboard-fill"></i></div>
                    <h3 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">Dosen Pembimbing Akademik</h3>
                    <p class="small text-secondary mb-3 flex-grow-1">
                        Memantau progres kompetensi dan portofolio khusus mahasiswa perwaliannya, memberi catatan rekomendasi terukur (dengan status keterbacaan), serta mencetak rekap laporan bimbingan akademik.
                    </p>
                    <span class="font-mono-tabular small fw-semibold" style="color: var(--itb-cerulean-dark); font-size: 0.72rem;">PERWALIAN &amp; EVALUASI</span>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-reveal data-reveal-delay="140">
                <div class="lok-card lok-card-interactive p-4 h-100 d-flex flex-column">
                    <div class="lok-stat-icon mb-3"><i class="bi bi-shield-check"></i></div>
                    <h3 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">Admin Kemahasiswaan / BAAK</h3>
                    <p class="small text-secondary mb-3 flex-grow-1">
                        Memverifikasi keaslian nomor dan berkas sertifikat mahasiswa dengan log audit verifikator, mengelola master prodi, kategori, akun civitas, perwalian dosen, serta mengekspor rekap CSV tingkat kampus.
                    </p>
                    <span class="font-mono-tabular small fw-semibold" style="color: var(--itb-cerulean-dark); font-size: 0.72rem;">VERIFIKASI &amp; TATA KELOLA</span>
                </div>
            </div>

            <div class="col-md-6 col-xl-3" data-reveal data-reveal-delay="190">
                <div class="lok-card lok-card-interactive p-4 h-100 d-flex flex-column">
                    <div class="lok-stat-icon mb-3"><i class="bi bi-briefcase-fill"></i></div>
                    <h3 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">Rekruter &amp; Panitia Beasiswa</h3>
                    <p class="small text-secondary mb-3 flex-grow-1">
                        Mengakses direktori mahasiswa ITB tanpa login, meninjau hanya sertifikat yang telah disahkan BAAK, menyalin tautan profil/portofolio, serta memvalidasi nomor sertifikat secara mandiri melalui menu Cek Sertifikat.
                    </p>
                    <span class="font-mono-tabular small fw-semibold" style="color: var(--itb-cerulean-dark); font-size: 0.72rem;">AKSES PUBLIK TANPA LOGIN</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
