@extends(auth()->check() ? 'layouts.dashboard' : 'layouts.public')

@php
    $isOwner = auth()->check() && auth()->id() === $mahasiswa->user_id;
    $daftarSosmed = $mahasiswa->daftarTautanSosial();
@endphp

@section('title', $isOwner ? 'Profil Saya — ' . $mahasiswa->user->name : $mahasiswa->user->name . ' (' . $mahasiswa->nim . ') — Profil Publik LokEding Institut Teknologi Bangkalan')
@section('page_title', $isOwner ? 'Profil Saya' : 'Profil Mahasiswa')
@section('page_subtitle', $mahasiswa->user->name . ' · NIM ' . $mahasiswa->nim . ' · ' . $mahasiswa->programStudi->nama)

@push('meta')
    <meta name="description" content="{{ $mahasiswa->headline ?: 'Profil akademik dan sertifikat terverifikasi ' . $mahasiswa->user->name . ' — Institut Teknologi Bangkalan.' }}">
    <meta property="og:title" content="{{ $mahasiswa->user->name }} ({{ $mahasiswa->nim }}) — LokEding Institut Teknologi Bangkalan">
    <meta property="og:description" content="{{ $mahasiswa->headline ?: 'Mahasiswa ' . $mahasiswa->programStudi->nama . ' Institut Teknologi Bangkalan · ' . $mahasiswa->sertifikatDisetujui->count() . ' Sertifikat Terverifikasi.' }}">
    <meta property="og:type" content="profile">
    <meta property="og:url" content="{{ route('profil.publik.nim', $mahasiswa->nim) }}">
@endpush

@section('content')
@if (! $isOwner)
    <div class="lok-print-denied-banner">
        <strong>Cetak CV / Portofolio PDF Khusus Pemilik Akun</strong>
        <p class="small mb-0 mt-1">
            Demi privasi dan keaslian dokumen, pencetakan CV/Portofolio PDF resmi hanya dapat diakses oleh mahasiswa pemilik akun setelah login di LokEding Institut Teknologi Bangkalan.
        </p>
    </div>
@endif

<div class="{{ auth()->check() ? '' : 'container-fluid px-3 px-md-4 py-4' }} {{ ! $isOwner ? 'lok-print-owner-only' : '' }}" style="{{ auth()->check() ? '' : 'max-width: 1220px;' }}">
    <div class="lok-card overflow-hidden mb-4" data-reveal>
        <div class="lok-blueprint-surface lok-profile-banner p-4 d-flex justify-content-end align-items-start">
            <span class="font-mono-tabular small d-none d-sm-inline" style="color: rgba(208, 235, 226, 0.78); font-size: 0.74rem;">
                NIM {{ $mahasiswa->nim }}
            </span>
        </div>

        <div class="px-3 px-md-4 pb-3 pb-md-4">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-end justify-content-between gap-3">
                <div class="d-flex align-items-start align-items-sm-end gap-3 w-100 min-w-0">
                    <div class="lok-profile-avatar-wrap flex-shrink-0">
                        <div class="lok-avatar lok-profile-avatar shadow">
                            @if ($mahasiswa->fotoUrl())
                                <img src="{{ $mahasiswa->fotoUrl() }}" alt="{{ $mahasiswa->user->name }}">
                            @else
                                {{ $mahasiswa->inisial() }}
                            @endif
                        </div>
                    </div>
                    <div class="pt-2 min-w-0 flex-grow-1">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h1 class="h4 fw-bold mb-0 lh-sm text-break" style="color: var(--itb-midnight);">{{ $mahasiswa->user->name }}</h1>
                            @if ($mahasiswa->sertifikatDisetujui->isNotEmpty())
                                <span class="lok-badge lok-badge-disetujui flex-shrink-0">
                                    <i class="bi bi-patch-check-fill"></i>Terverifikasi BAAK
                                </span>
                            @endif
                        </div>
                        <p class="mb-1 small fw-medium lh-sm text-break" style="color: var(--itb-slate);">
                            {{ $mahasiswa->headline ?: 'Mahasiswa Aktif ' . $mahasiswa->programStudi->nama }}
                        </p>
                        <div class="d-flex flex-wrap gap-2 gap-md-3 small text-secondary font-mono-tabular" style="font-size: 0.76rem;">
                            <span><i class="bi bi-hash me-1"></i>{{ $mahasiswa->nim }}</span>
                            <span><i class="bi bi-building me-1"></i>{{ $mahasiswa->programStudi->jenjang }} {{ $mahasiswa->programStudi->nama }}</span>
                            <span><i class="bi bi-calendar-event me-1"></i>Angkatan {{ $mahasiswa->angkatan }}</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 flex-shrink-0 lok-no-print">
                    @if ($isOwner)
                        <a href="{{ route('mahasiswa.profil.edit') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil-square me-1"></i>Ubah Data Profil
                        </a>
                        <a href="{{ route('mahasiswa.profil.cetak') }}" class="btn btn-mint btn-sm">
                            <i class="bi bi-printer me-1"></i>Cetak CV / PDF
                        </a>
                    @endif
                    <button type="button" class="btn {{ $isOwner ? 'btn-outline-slate' : 'btn-primary' }} btn-sm"
                            data-copy-text="{{ route('profil.publik.nim', $mahasiswa->nim) }}"
                            data-copy-label="Tautan profil {{ $mahasiswa->user->name }} disalin ke clipboard.">
                        <i class="bi bi-share me-1"></i>Salin Tautan Profil
                    </button>
                    @if (! $isOwner)
                        <a href="{{ route('direktori.index') }}" class="btn btn-outline-slate btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Direktori
                        </a>
                    @endif
                </div>
            </div>

            <div class="d-flex gap-2 mt-3 mt-md-4 pt-3 border-top lok-no-print lok-pill-scroll" id="profileSectionTabs">
                <button type="button" class="lok-filter-pill active" data-tab="semua">Semua Bagian</button>
                <button type="button" class="lok-filter-pill" data-tab="sertifikat">
                    Sertifikat Terverifikasi ({{ $mahasiswa->sertifikatDisetujui->count() }})
                </button>
                <button type="button" class="lok-filter-pill" data-tab="portofolio">
                    Portofolio Karya ({{ $mahasiswa->portofolios->count() }})
                </button>
                <button type="button" class="lok-filter-pill" data-tab="pengalaman">
                    Pengalaman ({{ $mahasiswa->pengalamans->count() }})
                </button>
            </div>
        </div>
    </div>

    <div class="row g-3 g-md-4 align-items-start">
        <div class="col-lg-8 d-flex flex-column gap-3 gap-md-4">
            <section class="lok-card p-4" data-section-panel="tentang" data-reveal>
                <h2 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">
                    <i class="bi bi-person-lines-fill me-2" style="color: var(--itb-cerulean);"></i>Tentang Mahasiswa
                </h2>
                <p class="small text-secondary mb-0" style="line-height: 1.7;">
                    {{ $mahasiswa->bio ?: 'Mahasiswa aktif Program Studi ' . $mahasiswa->programStudi->nama . ' Institut Teknologi Bangkalan angkatan ' . $mahasiswa->angkatan . '.' }}
                </p>
            </section>

            <section class="lok-card p-4" data-section-panel="sertifikat" data-reveal data-reveal-delay="60">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">
                            <i class="bi bi-patch-check-fill me-2" style="color: var(--status-approved);"></i>Sertifikat Terverifikasi BAAK
                        </h2>
                        <div class="small text-secondary">Seluruh dokumen di bawah ini telah melalui validasi resmi kampus.</div>
                    </div>
                    <span class="lok-badge lok-badge-disetujui font-mono-tabular">
                        {{ $mahasiswa->sertifikatDisetujui->count() }} Dokumen Sah
                    </span>
                </div>

                @if ($mahasiswa->sertifikatDisetujui->isEmpty())
                    <x-empty-state icon="bi-award"
                                   :boxed="false"
                                   title="Belum ada sertifikat terverifikasi"
                                   description="Sertifikat akan tampil pada halaman ini setelah disetujui oleh Admin BAAK ITB." />
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach ($mahasiswa->sertifikatDisetujui as $srt)
                            <div class="p-3 rounded-3 border lok-card-interactive bg-white">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                                    <div class="d-flex flex-wrap align-items-center gap-1">
                                        <span class="lok-badge lok-badge-prodi">{{ $srt->kategori->nama }}</span>
                                        @if ($srt->tanggal_kedaluwarsa)
                                            @if ($srt->isKedaluwarsa())
                                                <span class="lok-badge lok-badge-ditolak" style="font-size: 0.7rem;">Kedaluwarsa</span>
                                            @else
                                                <span class="lok-badge lok-badge-disetujui" style="font-size: 0.7rem;">Aktif s/d {{ $srt->tanggal_kedaluwarsa->translatedFormat('M Y') }}</span>
                                            @endif
                                        @endif
                                    </div>
                                    <span class="font-mono-tabular small text-secondary" style="font-size: 0.74rem;">
                                        Terbit {{ $srt->tanggal_terbit?->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">{{ $srt->judul }}</h3>
                                <div class="small text-secondary mb-2">{{ $srt->penyelenggara }}</div>
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                                    <span class="font-mono-tabular small text-secondary" style="font-size: 0.75rem;">
                                        No. {{ $srt->nomor_sertifikat }}
                                    </span>
                                    <div class="d-flex flex-wrap gap-2">
                                        @if ($srt->tautan_kredensial)
                                            <a href="{{ $srt->tautan_kredensial }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-slate btn-sm">
                                                <i class="bi bi-box-arrow-up-right me-1"></i>Kredensial
                                            </a>
                                        @endif
                                        @if ($srt->fileUrl())
                                            <button type="button" class="btn btn-mint btn-sm"
                                                    data-cert-preview
                                                    data-cert-title="{{ $srt->judul }}"
                                                    data-cert-issuer="{{ $srt->penyelenggara }}"
                                                    data-cert-number="{{ $srt->nomor_sertifikat }}"
                                                    data-cert-date="{{ $srt->tanggal_terbit?->translatedFormat('d M Y') }}"
                                                    data-cert-url="{{ $srt->fileUrl() }}"
                                                    data-cert-pdf="{{ $srt->isPdf() ? '1' : '0' }}"
                                                    data-cert-cred="{{ $srt->tautan_kredensial ?? '' }}">
                                                <i class="bi bi-eye me-1"></i>Pratinjau Dokumen
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="lok-card p-4" data-section-panel="portofolio" data-reveal data-reveal-delay="100">
                <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">
                    <i class="bi bi-kanban-fill me-2" style="color: var(--itb-cerulean);"></i>Portofolio Karya
                </h2>

                @if ($mahasiswa->portofolios->isEmpty())
                    <x-empty-state icon="bi-kanban"
                                   :boxed="false"
                                   title="Belum ada karya portofolio"
                                   description="Mahasiswa belum menambahkan proyek atau karya publik." />
                @else
                    <div class="lok-masonry-grid">
                        @foreach ($mahasiswa->portofolios as $porto)
                            <div class="lok-masonry-item" id="portofolio-{{ $porto->id }}">
                                <div class="lok-card lok-card-interactive lok-portfolio-anchor d-flex flex-column overflow-hidden">
                                    @if ($porto->thumbnailUrl())
                                        <div style="height: 145px; overflow: hidden; border-bottom: 1px solid var(--border-subtle);">
                                            <img src="{{ $porto->thumbnailUrl() }}" alt="{{ $porto->judul }}" class="w-100 h-100 object-fit-cover">
                                        </div>
                                    @endif
                                    <div class="p-3 d-flex flex-column">
                                        <span class="font-mono-tabular small fw-semibold mb-1" style="color: var(--itb-cerulean);">{{ $porto->tahun }}</span>
                                        <h3 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">{{ $porto->judul }}</h3>
                                        <p class="small text-secondary mb-3">{{ $porto->deskripsi }}</p>
                                        @if (! empty($porto->daftarTeknologi()))
                                            <div class="d-flex flex-wrap gap-1 mb-3">
                                                @foreach ($porto->daftarTeknologi() as $tech)
                                                    <span class="lok-badge-tech">{{ $tech }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                        <div class="d-flex flex-wrap gap-2 pt-2 border-top lok-no-print">
                                            @if ($porto->tautan_demo)
                                                <a href="{{ $porto->tautan_demo }}" target="_blank" rel="noopener noreferrer" class="btn btn-mint btn-sm">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i>Demo
                                                </a>
                                            @endif
                                            @if ($porto->tautan_repo)
                                                <a href="{{ $porto->tautan_repo }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-slate btn-sm">
                                                    <i class="bi bi-github me-1"></i>Repositori
                                                </a>
                                            @endif
                                            <button type="button" class="btn btn-outline-slate btn-sm ms-auto"
                                                    data-copy-text="{{ route('profil.publik.nim', $mahasiswa->nim) }}#portofolio-{{ $porto->id }}"
                                                    data-copy-label="Tautan karya '{{ $porto->judul }}' disalin."
                                                    title="Salin Tautan Karya Portofolio Ini">
                                                <i class="bi bi-link-45deg me-1"></i>Salin Link
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="lok-card p-4" data-section-panel="pengalaman" data-reveal data-reveal-delay="140">
                <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">
                    <i class="bi bi-briefcase-fill me-2" style="color: var(--itb-cerulean);"></i>Pengalaman &amp; Pencapaian
                </h2>

                @if ($mahasiswa->pengalamans->isEmpty())
                    <div class="small text-secondary">Belum ada riwayat pengalaman yang dicantumkan.</div>
                @else
                    <div class="lok-timeline">
                        @foreach ($mahasiswa->pengalamans as $exp)
                            <div class="lok-timeline-item">
                                <span class="lok-timeline-dot"></span>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h3 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">{{ $exp->judul_posisi }}</h3>
                                    <span class="lok-badge lok-badge-prodi">{{ $exp->jenis }}</span>
                                </div>
                                <div class="small fw-semibold text-secondary">{{ $exp->organisasi }}</div>
                                <div class="font-mono-tabular small mb-1" style="font-size: 0.74rem; color: var(--itb-cerulean);">
                                    {{ $exp->rentangPeriode() }}
                                </div>
                                @if ($exp->deskripsi)
                                    <p class="small text-secondary mb-0">{{ $exp->deskripsi }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3 gap-md-4">
            <div class="lok-card p-4" data-reveal data-reveal-delay="80">
                <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Statistik Ringkas</h2>
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="p-2 rounded border" style="background: var(--bg-canvas);">
                            <div class="fs-4 fw-bold font-mono-tabular" style="color: var(--status-approved);"
                                 data-count-to="{{ $mahasiswa->sertifikatDisetujui->count() }}">{{ $mahasiswa->sertifikatDisetujui->count() }}</div>
                            <div style="font-size: 0.7rem;" class="text-secondary">Sertifikat</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded border" style="background: var(--bg-canvas);">
                            <div class="fs-4 fw-bold font-mono-tabular" style="color: var(--itb-slate);"
                                 data-count-to="{{ $mahasiswa->portofolios->count() }}">{{ $mahasiswa->portofolios->count() }}</div>
                            <div style="font-size: 0.7rem;" class="text-secondary">Portofolio</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded border" style="background: var(--bg-canvas);">
                            <div class="fs-4 fw-bold font-mono-tabular" style="color: var(--itb-cerulean-dark);"
                                 data-count-to="{{ $mahasiswa->keahlians->count() }}">{{ $mahasiswa->keahlians->count() }}</div>
                            <div style="font-size: 0.7rem;" class="text-secondary">Keahlian</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lok-card p-4" data-reveal data-reveal-delay="120">
                <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Keahlian</h2>
                @if ($mahasiswa->keahlians->isEmpty())
                    <div class="small text-secondary">Belum ada keahlian dicantumkan.</div>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach ($mahasiswa->keahlians as $skill)
                            <div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="fw-semibold" style="color: var(--itb-midnight);">{{ $skill->nama_keahlian }}</span>
                                    <span class="font-mono-tabular text-secondary" style="font-size: 0.74rem;">{{ $skill->tingkat }}</span>
                                </div>
                                <div class="lok-progress-track">
                                    <div class="lok-progress-fill" data-bar-width="{{ $skill->persentaseKemahiran() }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lok-card p-4" data-reveal data-reveal-delay="160">
                <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Kontak &amp; Media Sosial</h2>
                @if (empty($daftarSosmed) && ! (($mahasiswa->tampilkan_no_hp || $isOwner) && $mahasiswa->no_hp))
                    <div class="small text-secondary">Belum ada kontak atau tautan media sosial yang ditampilkan.</div>
                @else
                    <div class="d-grid gap-2">
                        @if ($mahasiswa->no_hp && ($mahasiswa->tampilkan_no_hp || $isOwner))
                            @if ($mahasiswa->tampilkan_no_hp && $mahasiswa->whatsappUrl())
                                <a href="{{ $mahasiswa->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="btn btn-mint btn-sm text-start d-flex align-items-center justify-content-between">
                                    <span><i class="bi bi-whatsapp me-2"></i>{{ $mahasiswa->no_hp }}</span>
                                    <i class="bi bi-box-arrow-up-right small"></i>
                                </a>
                            @else
                                <div class="small font-mono-tabular px-2 py-2 rounded border bg-light d-flex align-items-center justify-content-between gap-2">
                                    <span class="text-truncate"><i class="bi bi-telephone me-2"></i>{{ $mahasiswa->no_hp }}</span>
                                    @if ($isOwner && ! $mahasiswa->tampilkan_no_hp)
                                        <span class="badge text-bg-secondary" style="font-size: 0.65rem;">Privat</span>
                                    @endif
                                </div>
                            @endif
                        @endif
                        @foreach ($daftarSosmed as $sosmed)
                            <a href="{{ $sosmed['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-slate btn-sm text-start d-flex align-items-center justify-content-between">
                                <span class="text-truncate"><i class="bi {{ $sosmed['icon'] }} me-2"></i>{{ $sosmed['label'] }}</span>
                                <i class="bi bi-box-arrow-up-right small flex-shrink-0 ms-2"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lok-card p-4" data-reveal data-reveal-delay="200">
                <h2 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">Dosen Pembimbing Akademik</h2>
                @if ($mahasiswa->dosen)
                    <div class="d-flex align-items-center gap-3">
                        <div class="lok-avatar" style="width: 44px; height: 44px; font-size: 0.85rem;">
                            @if ($mahasiswa->dosen->fotoUrl())
                                <img src="{{ $mahasiswa->dosen->fotoUrl() }}" alt="{{ $mahasiswa->dosen->user->name }}">
                            @else
                                {{ $mahasiswa->dosen->inisial() }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="fw-semibold small text-truncate" style="color: var(--itb-slate);">{{ $mahasiswa->dosen->user->name }}</div>
                            <div class="font-mono-tabular text-secondary" style="font-size: 0.74rem;">NIDN {{ $mahasiswa->dosen->nidn }}</div>
                            <div class="small text-secondary">{{ $mahasiswa->dosen->jabatan }}</div>
                        </div>
                    </div>
                @else
                    <div class="small text-secondary">Pembimbing akademik belum ditetapkan.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('#profileSectionTabs [data-tab]');
    const panels = document.querySelectorAll('[data-section-panel]');

    tabs.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-tab');
            tabs.forEach((t) => t.classList.remove('active'));
            btn.classList.add('active');

            panels.forEach((panel) => {
                const name = panel.getAttribute('data-section-panel');
                const show = target === 'semua' || name === target;
                panel.classList.toggle('d-none', !show);
            });
            window.LokEding?.refreshAnimations?.();
        });
    });
});
</script>
@endpush
