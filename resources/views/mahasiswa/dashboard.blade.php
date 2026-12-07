@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa — LokEding ITB')
@section('page_title', 'Dashboard Mahasiswa')
@section('page_subtitle', 'Ringkasan sertifikat, catatan pembimbing, dan kelengkapan profil Anda.')

@section('page_actions')
    <a href="{{ route('mahasiswa.sertifikat.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-cloud-arrow-up me-1"></i>Unggah Sertifikat
    </a>
@endsection

@section('content')
<div class="lok-blueprint-surface rounded-3 p-3 p-md-4 mb-4" data-reveal>
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
        <div class="d-flex align-items-start align-items-sm-center gap-3 w-100 min-w-0">
            <div class="lok-avatar shadow-sm flex-shrink-0" style="width: 52px; height: 52px; font-size: 1.1rem;">
                @if ($mahasiswa->fotoUrl())
                    <img src="{{ $mahasiswa->fotoUrl() }}" alt="{{ $mahasiswa->user->name }}">
                @else
                    {{ $mahasiswa->inisial() }}
                @endif
            </div>
            <div class="min-w-0 flex-grow-1">
                <h2 class="h5 fw-bold text-white mb-1 lh-sm text-break">{{ $mahasiswa->user->name }}</h2>
                <div class="font-mono-tabular small lh-sm text-break" style="color: var(--itb-mint); font-size: 0.78rem;">
                    {{ $mahasiswa->nim }} · {{ $mahasiswa->programStudi->nama }} ({{ $mahasiswa->angkatan }})
                </div>
                @if ($mahasiswa->headline)
                    <div class="small mt-1 lh-sm text-break" style="color: rgba(208, 235, 226, 0.84);">
                        {{ $mahasiswa->headline }}
                    </div>
                @endif
            </div>
        </div>
        <button type="button" class="btn btn-mint btn-sm flex-shrink-0"
                data-copy-text="{{ route('profil.publik.nim', $mahasiswa->nim) }}"
                data-copy-label="Tautan profil publik berhasil disalin.">
            <i class="bi bi-clipboard-check me-1"></i>Salin Tautan Profil
        </button>
    </div>
</div>

<div class="row g-2 g-md-3 mb-3 mb-md-4">
    <div class="col-6 col-xl-3">
        <x-stat-card label="Sertifikat Disetujui" :value="$mahasiswa->sertifikat_disetujui_count"
                     icon="bi-patch-check" tone="approved" hint="Tampil di profil publik" :delay="40" />
    </div>
    <div class="col-6 col-xl-3">
        <x-stat-card label="Menunggu Verifikasi" :value="$mahasiswa->sertifikat_menunggu_count"
                     icon="bi-hourglass-split" tone="pending" hint="Dalam antrean BAAK ITB" :delay="90" />
    </div>
    <div class="col-6 col-xl-3">
        <x-stat-card label="Perlu Perbaikan (Ditolak)" :value="$mahasiswa->sertifikat_ditolak_count"
                     icon="bi-exclamation-octagon" tone="rejected" hint="Periksa catatan verifikator" :delay="140" />
    </div>
    <div class="col-6 col-xl-3">
        <x-stat-card label="Portofolio & Keahlian" :value="$mahasiswa->portofolios_count"
                     icon="bi-kanban" tone="cerulean" :hint="$mahasiswa->keahlians_count . ' keahlian · ' . $mahasiswa->pengalamans_count . ' pengalaman'" :delay="190" />
    </div>
</div>

<div class="row g-3 g-md-4 align-items-start">
    <div class="col-lg-8 d-flex flex-column gap-3 gap-md-4">
        <div class="lok-card" data-reveal data-reveal-delay="80">
            <div class="lok-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">Sertifikat Terbaru</h2>
                    <div class="small text-secondary">Status pemeriksaan oleh staf BAAK Institut Teknologi Bangkalan</div>
                </div>
                <a href="{{ route('mahasiswa.sertifikat.index') }}" class="btn btn-outline-slate btn-sm">
                    Lihat Semua
                </a>
            </div>

            @if ($sertifikatTerbaru->isEmpty())
                <div class="p-3">
                    <x-empty-state icon="bi-award"
                                   :boxed="false"
                                   title="Belum ada sertifikat diunggah"
                                   description="Mulai unggah sertifikat lomba, sertifikasi profesi, seminar, atau magang agar diverifikasi BAAK ITB."
                                   :actionUrl="route('mahasiswa.sertifikat.create')"
                                   actionLabel="Unggah Sertifikat Pertama" />
                </div>
            @else
                <div class="table-responsive">
                    <table class="table lok-table mb-0">
                        <thead>
                            <tr>
                                <th>Sertifikat</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sertifikatTerbaru as $sertifikat)
                                <tr>
                                    <td>
                                        <div class="fw-semibold small" style="color: var(--itb-midnight);">{{ $sertifikat->judul }}</div>
                                        <div class="font-mono-tabular text-secondary" style="font-size: 0.74rem;">
                                            {{ $sertifikat->nomor_sertifikat }} · {{ $sertifikat->penyelenggara }}
                                        </div>
                                        @if ($sertifikat->verifikasiTerakhir?->catatan)
                                            <div class="mt-1 small" style="font-size: 0.75rem; color: var(--text-secondary);">
                                                <i class="bi bi-chat-left-text me-1"></i>{{ $sertifikat->verifikasiTerakhir->catatan }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="lok-badge lok-badge-prodi">{{ $sertifikat->kategori->nama }}</span>
                                    </td>
                                    <td>
                                        <x-status-badge :status="$sertifikat->status_verifikasi" />
                                    </td>
                                    <td class="text-end text-nowrap">
                                        @if ($sertifikat->fileUrl())
                                            <button type="button" class="btn btn-outline-slate btn-sm"
                                                    data-cert-preview
                                                    data-cert-title="{{ $sertifikat->judul }}"
                                                    data-cert-issuer="{{ $sertifikat->penyelenggara }}"
                                                    data-cert-number="{{ $sertifikat->nomor_sertifikat }}"
                                                    data-cert-date="{{ $sertifikat->tanggal_terbit?->translatedFormat('d M Y') }}"
                                                    data-cert-url="{{ $sertifikat->fileUrl() }}"
                                                    data-cert-pdf="{{ $sertifikat->isPdf() ? '1' : '0' }}"
                                                    data-cert-cred="{{ $sertifikat->tautan_kredensial ?? '' }}"
                                                    title="Pratinjau Dokumen">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        @endif
                                        <a href="{{ route('mahasiswa.sertifikat.show', $sertifikat) }}" class="btn btn-outline-slate btn-sm" title="Detail">
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="lok-card" data-reveal data-reveal-delay="140">
            <div class="lok-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">Catatan &amp; Rekomendasi Dosen Pembimbing</h2>
                    <div class="small text-secondary">
                        Dosen Wali: {{ $mahasiswa->dosen?->user?->name ?? 'Belum ditentukan oleh BAAK' }}
                    </div>
                </div>
                <span class="lok-reg-tag-light">{{ $catatanPembimbing->count() }} Catatan</span>
            </div>
            <div class="p-3 p-md-4">
                @if ($catatanPembimbing->isEmpty())
                    <div class="text-center py-3 text-secondary small">
                        <i class="bi bi-journal-text fs-4 d-block mb-1" style="color: var(--itb-cerulean);"></i>
                        Belum ada catatan bimbingan terbaru dari dosen pembimbing Anda.
                    </div>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach ($catatanPembimbing as $catatan)
                            <div class="p-3 rounded-3 border" style="background: var(--bg-canvas); border-color: var(--border-subtle) !important;">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="lok-badge lok-badge-prodi">{{ $catatan->kategori_catatan }}</span>
                                        @if (isset($catatanBelumDibacaIds) && $catatanBelumDibacaIds->contains($catatan->id))
                                            <span class="lok-badge lok-badge-menunggu">Baru</span>
                                        @endif
                                    </div>
                                    <span class="font-mono-tabular text-secondary" style="font-size: 0.72rem;">
                                        {{ $catatan->created_at?->translatedFormat('d M Y, H:i') }}
                                    </span>
                                </div>
                                <p class="small mb-1" style="color: var(--itb-midnight);">{{ $catatan->isi_catatan }}</p>
                                <div class="small text-secondary" style="font-size: 0.75rem;">
                                    — {{ $catatan->dosen->user->name }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4 d-flex flex-column gap-3 gap-md-4">
        <div class="lok-card p-4" data-reveal data-reveal-delay="120">
            <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Kelengkapan Profil Publik</h2>

            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="position-relative flex-shrink-0" style="width: 96px; height: 96px;">
                    <svg width="96" height="96" viewBox="0 0 96 96" style="transform: rotate(-90deg);">
                        <circle cx="48" cy="48" r="40" fill="none" stroke-width="8" class="lok-ring-track" />
                        <circle cx="48" cy="48" r="40" fill="none" stroke-width="8" class="lok-ring-value"
                                data-ring-progress="{{ $kelengkapan['persen'] }}" />
                    </svg>
                    <div class="position-absolute top-50 start-50 translate-middle text-center">
                        <div class="fw-bold font-mono-tabular" style="font-size: 1.05rem; color: var(--itb-midnight);">
                            {{ $kelengkapan['persen'] }}%
                        </div>
                    </div>
                </div>
                <div class="small text-secondary">
                    Profil yang lengkap meningkatkan keterbacaan pencapaian Anda bagi dosen pembimbing dan rekruter industri.
                </div>
            </div>

            <ul class="list-unstyled small mb-3 d-flex flex-column gap-2">
                @foreach ($kelengkapan['item'] as $cek)
                    <li class="d-flex align-items-center gap-2">
                        @if ($cek['selesai'])
                            <i class="bi bi-check-circle-fill" style="color: var(--status-approved);"></i>
                            <span style="color: var(--itb-midnight);">{{ $cek['label'] }}</span>
                        @else
                            <i class="bi bi-circle text-secondary"></i>
                            <span class="text-secondary">{{ $cek['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>

            <a href="{{ route('mahasiswa.profil.edit') }}" class="btn btn-outline-slate btn-sm w-100">
                <i class="bi bi-pencil-square me-1"></i>Lengkapi Profil Akademik
            </a>
        </div>
    </div>
</div>
@endsection
