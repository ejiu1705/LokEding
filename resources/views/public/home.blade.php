@extends('layouts.public')

@section('title', 'LokEding — Sistem Sertifikat & Portofolio Mahasiswa Institut Teknologi Bangkalan')

@section('content')
<section class="lok-blueprint-surface py-5">
    <div class="container-fluid px-3 px-md-4" style="max-width: 1220px;">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-7" data-reveal>
                <div class="small font-mono-tabular mb-2" style="color: var(--itb-mint); letter-spacing: 0.06em;">
                    INSTITUT TEKNOLOGI BANGKALAN
                </div>

                <h1 class="display-6 fw-bold text-white lh-sm mb-3" style="letter-spacing: -0.025em;">
                    Direktori Sertifikat Terverifikasi &amp; Portofolio Mahasiswa
                </h1>

                <p class="mb-4" style="color: rgba(208, 235, 226, 0.86); font-size: 0.98rem; max-width: 560px;">
                    Telusuri rekam jejak kompetensi, sertifikasi tervalidasi BAAK, dan karya portofolio mahasiswa aktif Institut Teknologi Bangkalan.
                </p>

                <form method="GET" action="{{ route('direktori.index') }}" class="p-2 rounded-3 bg-white shadow-sm" style="max-width: 580px;">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-transparent border-0 text-secondary">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" name="cari" placeholder="Cari nama, NIM, atau keahlian..."
                                       class="form-control border-0 shadow-none">
                            </div>
                        </div>
                        <div class="col-8 col-md-4">
                            <select name="prodi" class="form-select form-select-sm border-0 bg-light">
                                <option value="">Semua Program Studi</option>
                                @foreach ($programStudis as $prodi)
                                    <option value="{{ $prodi->id }}">{{ $prodi->kode_prodi }} — {{ $prodi->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-4 col-md-2 d-grid">
                            <button type="submit" class="btn btn-primary btn-sm" style="min-height: 34px;">Cari</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-5" data-reveal data-reveal-delay="100">
                <div class="rounded-3 p-4"
                     style="background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(208, 235, 226, 0.2);">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-2" style="background: rgba(11, 19, 38, 0.5); border: 1px solid rgba(91, 147, 164, 0.22);">
                                <div class="fs-3 fw-bold font-mono-tabular text-white lh-1 mb-1" data-count-to="{{ $statistik['sertifikat_disetujui'] }}">
                                    {{ $statistik['sertifikat_disetujui'] }}
                                </div>
                                <div class="small" style="color: var(--itb-mint); font-size: 0.78rem;">Sertifikat Disetujui</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-2" style="background: rgba(11, 19, 38, 0.5); border: 1px solid rgba(91, 147, 164, 0.22);">
                                <div class="fs-3 fw-bold font-mono-tabular text-white lh-1 mb-1" data-count-to="{{ $statistik['mahasiswa'] }}">
                                    {{ $statistik['mahasiswa'] }}
                                </div>
                                <div class="small" style="color: var(--itb-mint); font-size: 0.78rem;">Mahasiswa Aktif</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-2" style="background: rgba(11, 19, 38, 0.5); border: 1px solid rgba(91, 147, 164, 0.22);">
                                <div class="fs-3 fw-bold font-mono-tabular text-white lh-1 mb-1" data-count-to="{{ $statistik['portofolio'] }}">
                                    {{ $statistik['portofolio'] }}
                                </div>
                                <div class="small" style="color: var(--itb-mint); font-size: 0.78rem;">Karya Portofolio</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-2" style="background: rgba(11, 19, 38, 0.5); border: 1px solid rgba(91, 147, 164, 0.22);">
                                <div class="fs-3 fw-bold font-mono-tabular text-white lh-1 mb-1" data-count-to="{{ $statistik['prodi'] }}">
                                    {{ $statistik['prodi'] }}
                                </div>
                                <div class="small" style="color: var(--itb-mint); font-size: 0.78rem;">Program Studi</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2"
                         style="border-color: rgba(208, 235, 226, 0.16) !important;">
                        <span class="small" style="color: rgba(255,255,255,0.8);">Periksa nomor sertifikat resmi?</span>
                        <a href="{{ route('cek.sertifikat') }}" class="btn btn-mint btn-sm">
                            <i class="bi bi-shield-check me-1"></i>Cek Keaslian
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-3 border-bottom bg-white" style="border-color: var(--border-subtle) !important;">
    <div class="container-fluid px-3 px-md-4" style="max-width: 1220px;">
        <div class="d-flex align-items-center gap-2 lok-pill-scroll">
            <span class="small fw-semibold text-secondary me-1">Program Studi:</span>
            @foreach ($programStudis as $prodi)
                <a href="{{ route('direktori.index', ['prodi' => $prodi->id]) }}" class="lok-filter-pill py-1 px-3">
                    <span>{{ $prodi->nama }}</span>
                    <span class="font-mono-tabular small opacity-75">({{ $prodi->mahasiswas_count }})</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container-fluid px-3 px-md-4" style="max-width: 1220px;">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4" data-reveal>
            <div>
                <h2 class="h4 fw-bold mb-1" style="color: var(--itb-midnight);">Mahasiswa dengan Capaian Terdokumentasi</h2>
                <p class="small text-secondary mb-0">
                    Profil mahasiswa aktif dengan sertifikat yang telah diverifikasi BAAK ITB.
                </p>
            </div>
            <a href="{{ route('direktori.index') }}" class="btn btn-outline-slate btn-sm">
                Buka Direktori Lengkap <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if ($mahasiswaUnggulan->isEmpty())
            <x-empty-state icon="bi-people"
                           title="Belum ada profil mahasiswa terdaftar"
                           description="Akun mahasiswa aktif diterbitkan oleh BAAK Institut Teknologi Bangkalan."
                           :actionUrl="route('login')"
                           actionLabel="Masuk Portal Civitas" />
        @else
            <div class="lok-masonry-grid lok-masonry-lg-3">
                @foreach ($mahasiswaUnggulan as $idx => $mhs)
                    <div class="lok-masonry-item" data-reveal data-reveal-delay="{{ ($idx % 3) * 60 }}">
                        <div class="lok-card lok-card-interactive p-3 p-md-4 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="lok-avatar" style="width: 48px; height: 48px; font-size: 0.92rem;">
                                    @if ($mhs->fotoUrl())
                                        <img src="{{ $mhs->fotoUrl() }}" alt="{{ $mhs->user->name }}">
                                    @else
                                        {{ $mhs->inisial() }}
                                    @endif
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <h3 class="h6 fw-bold mb-0 lh-sm text-break" style="color: var(--itb-midnight);">
                                        <a href="{{ route('profil.publik.nim', $mhs->nim) }}" class="text-decoration-none" style="color: inherit;">
                                            {{ $mhs->user->name }}
                                        </a>
                                    </h3>
                                    <div class="font-mono-tabular small text-secondary" style="font-size: 0.75rem;">
                                        {{ $mhs->nim }} · {{ $mhs->programStudi->kode_prodi }} '{{ substr((string) $mhs->angkatan, -2) }}
                                    </div>
                                    <div class="small text-secondary mt-1" style="line-height: 1.4;">
                                        {{ \Illuminate\Support\Str::limit($mhs->headline ?: $mhs->programStudi->nama, 62) }}
                                    </div>
                                </div>
                            </div>

                            @if ($mhs->keahlians->isNotEmpty())
                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    @foreach ($mhs->keahlians->take(3) as $skill)
                                        <span class="lok-badge-tech">{{ $skill->nama_keahlian }}</span>
                                    @endforeach
                                    @if ($mhs->keahlians_count > 3)
                                        <span class="lok-badge-tech">+{{ $mhs->keahlians_count - 3 }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                <div class="d-flex gap-3 font-mono-tabular small">
                                    <span title="Sertifikat Terverifikasi" style="color: var(--status-approved);">
                                        <i class="bi bi-patch-check-fill me-1"></i>{{ $mhs->sertifikat_disetujui_count }}
                                    </span>
                                    <span title="Karya Portofolio" style="color: var(--itb-slate);">
                                        <i class="bi bi-kanban me-1"></i>{{ $mhs->portofolios_count }}
                                    </span>
                                </div>
                                <a href="{{ route('profil.publik.nim', $mhs->nim) }}" class="btn btn-mint btn-sm">
                                    Lihat Profil <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="py-5 border-top bg-white" style="border-color: var(--border-subtle) !important;">
    <div class="container-fluid px-3 px-md-4" style="max-width: 1220px;">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-7" data-reveal>
                <h2 class="h5 fw-bold mb-1" style="color: var(--itb-midnight);">Sertifikat Terverifikasi Terbaru</h2>
                <p class="small text-secondary mb-3">Klik pratinjau untuk melihat dokumen resmi yang telah disetujui BAAK.</p>

                @if ($sertifikatTerverifikasi->isEmpty())
                    <div class="p-4 border rounded text-secondary small">Belum ada sertifikat terverifikasi.</div>
                @else
                    <div class="d-flex flex-column gap-2">
                        @foreach ($sertifikatTerverifikasi as $srt)
                            <div class="lok-card p-3 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
                                <div class="min-w-0 flex-grow-1 w-100">
                                    <div class="fw-bold small lh-sm text-break" style="color: var(--itb-midnight);">{{ $srt->judul }}</div>
                                    <div class="small text-secondary mt-1 text-break">
                                        <a href="{{ route('profil.publik.nim', $srt->mahasiswa->nim) }}" class="fw-semibold text-decoration-none">
                                            {{ $srt->mahasiswa->user->name }}
                                        </a>
                                        · {{ $srt->penyelenggara }} · <span class="font-mono-tabular">{{ $srt->nomor_sertifikat }}</span>
                                    </div>
                                </div>
                                @if ($srt->fileUrl())
                                    <button type="button" class="btn btn-outline-slate btn-sm flex-shrink-0"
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
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="col-lg-5" data-reveal data-reveal-delay="100">
                <div class="lok-card p-4" style="background: var(--bg-canvas);">
                    <h2 class="h5 fw-bold mb-3" style="color: var(--itb-midnight);">Alur Verifikasi Sertifikat</h2>

                    <div class="lok-timeline">
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="fw-bold small" style="color: var(--itb-midnight);">1. Mahasiswa Mengunggah Bukti</div>
                            <div class="small text-secondary">Unggah sertifikat, karya portofolio, keahlian, dan pengalaman.</div>
                        </div>
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="fw-bold small" style="color: var(--itb-midnight);">2. Admin BAAK Memverifikasi</div>
                            <div class="small text-secondary">Pemeriksaan keabsahan nomor dan dokumen oleh staf verifikator.</div>
                        </div>
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="fw-bold small" style="color: var(--itb-midnight);">3. Dosen Wali Memantau Progres</div>
                            <div class="small text-secondary">Pemantauan perkembangan mahasiswa perwalian dan catatan bimbingan.</div>
                        </div>
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="fw-bold small" style="color: var(--itb-midnight);">4. Tampil di Profil Publik</div>
                            <div class="small text-secondary">Hanya sertifikat berstatus disetujui yang tampil di profil publik.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 border-top" style="border-color: var(--border-subtle) !important;">
    <div class="container-fluid px-3 px-md-4" style="max-width: 1220px;">
        <div class="mb-4" data-reveal>
            <h2 class="h4 fw-bold mb-1" style="color: var(--itb-midnight);">Untuk Siapa LokEding Dibuat?</h2>
            <p class="small text-secondary mb-0">
                Platform dokumentasi sertifikat dan portofolio resmi Institut Teknologi Bangkalan bagi seluruh civitas dan mitra.
            </p>
        </div>

        <div class="row g-3 g-md-4">
            <div class="col-6 col-xl-3" data-reveal data-reveal-delay="30">
                <div class="lok-card p-3 p-md-4 h-100">
                    <div class="lok-stat-icon mb-2 mb-md-3"><i class="bi bi-person-vcard-fill"></i></div>
                    <h3 class="h6 fw-bold mb-1 mb-md-2" style="color: var(--itb-midnight);">Mahasiswa Aktif</h3>
                    <p class="small text-secondary mb-0">
                        Mengarsipkan sertifikat, portofolio karya, keahlian, dan pengalaman dalam satu profil publik siap dibagikan.
                    </p>
                </div>
            </div>

            <div class="col-6 col-xl-3" data-reveal data-reveal-delay="70">
                <div class="lok-card p-3 p-md-4 h-100">
                    <div class="lok-stat-icon mb-2 mb-md-3"><i class="bi bi-mortarboard-fill"></i></div>
                    <h3 class="h6 fw-bold mb-1 mb-md-2" style="color: var(--itb-midnight);">Dosen Pembimbing</h3>
                    <p class="small text-secondary mb-0">
                        Memantau capaian mahasiswa perwalian, memberi catatan bimbingan, serta mencetak laporan progres.
                    </p>
                </div>
            </div>

            <div class="col-6 col-xl-3" data-reveal data-reveal-delay="110">
                <div class="lok-card p-3 p-md-4 h-100">
                    <div class="lok-stat-icon mb-2 mb-md-3"><i class="bi bi-shield-check"></i></div>
                    <h3 class="h6 fw-bold mb-1 mb-md-2" style="color: var(--itb-midnight);">Admin BAAK</h3>
                    <p class="small text-secondary mb-0">
                        Memverifikasi keaslian dokumen mahasiswa, mengelola data program studi, kategori, dan akun civitas.
                    </p>
                </div>
            </div>

            <div class="col-6 col-xl-3" data-reveal data-reveal-delay="150">
                <div class="lok-card p-3 p-md-4 h-100">
                    <div class="lok-stat-icon mb-2 mb-md-3"><i class="bi bi-briefcase-fill"></i></div>
                    <h3 class="h6 fw-bold mb-1 mb-md-2" style="color: var(--itb-midnight);">Rekruter &amp; Mitra</h3>
                    <p class="small text-secondary mb-0">
                        Menelusuri direktori mahasiswa dan memvalidasi nomor sertifikat resmi tanpa perlu login.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
