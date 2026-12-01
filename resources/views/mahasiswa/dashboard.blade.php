@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa — LokEding ITB')
@section('page_title', 'Dashboard Mahasiswa')
@section('page_subtitle', $mahasiswa->user->name . ' · NIM ' . $mahasiswa->nim . ' · ' . $mahasiswa->programStudi->nama)

@section('page_actions')
    <a href="{{ route('mahasiswa.sertifikat.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-cloud-arrow-up me-1"></i>Unggah Sertifikat
    </a>
    <a href="{{ route('mahasiswa.profil.cetak') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-printer me-1"></i>Cetak CV / PDF
    </a>
    <a href="{{ route('profil.publik.nim', $mahasiswa->nim) }}" target="_blank" rel="noopener" class="btn btn-mint btn-sm">
        <i class="bi bi-box-arrow-up-right me-1"></i>Profil Publik
    </a>
@endsection

@section('content')
{{-- Ringkasan Identitas & Tautan Profil Publik --}}
<div class="lok-blueprint-surface rounded-3 p-4 mb-4" data-reveal>
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3">
                <div class="lok-avatar shadow-sm" style="width: 62px; height: 62px; font-size: 1.25rem;">
                    @if ($mahasiswa->fotoUrl())
                        <img src="{{ $mahasiswa->fotoUrl() }}" alt="{{ $mahasiswa->user->name }}">
                    @else
                        {{ $mahasiswa->inisial() }}
                    @endif
                </div>
                <div class="min-w-0 flex-grow-1">
                    <div class="lok-reg-tag mb-1">
                        <i class="bi bi-mortarboard-fill"></i>
                        <span>{{ $mahasiswa->programStudi->kode_prodi }} · ANGKATAN {{ $mahasiswa->angkatan }}</span>
                    </div>
                    <h2 class="h4 fw-bold text-white mb-1">{{ $mahasiswa->user->name }}</h2>
                    <div class="small" style="color: rgba(208, 235, 226, 0.85);">
                        {{ $mahasiswa->headline ?: 'Tambahkan headline profesional pada menu Profil Akademik.' }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="small font-mono-tabular mb-2" style="color: var(--itb-mint); font-size: 0.76rem;">
                Tautan Publik Terverifikasi:
            </div>
            <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                <button type="button" class="btn btn-mint btn-sm"
                        data-copy-text="{{ route('profil.publik.nim', $mahasiswa->nim) }}"
                        data-copy-label="Tautan profil publik berhasil disalin.">
                    <i class="bi bi-clipboard-check me-1"></i>Salin Tautan /m/{{ $mahasiswa->nim }}
                </button>
            </div>
        </div>
    </div>
</div>

{{-- 4 KPI Utama dengan Count-Up Tabular --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Sertifikat Disetujui" :value="$mahasiswa->sertifikat_disetujui_count"
                     icon="bi-patch-check" tone="approved" hint="Tampil di profil publik" :delay="40" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Menunggu Verifikasi" :value="$mahasiswa->sertifikat_menunggu_count"
                     icon="bi-hourglass-split" tone="pending" hint="Dalam antrean BAAK ITB" :delay="90" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Perlu Perbaikan (Ditolak)" :value="$mahasiswa->sertifikat_ditolak_count"
                     icon="bi-exclamation-octagon" tone="rejected" hint="Periksa catatan verifikator" :delay="140" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Portofolio & Keahlian" :value="$mahasiswa->portofolios_count"
                     icon="bi-kanban" tone="cerulean" :hint="$mahasiswa->keahlians_count . ' keahlian · ' . $mahasiswa->pengalamans_count . ' pengalaman'" :delay="190" />
    </div>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Sertifikat Terbaru + Catatan Pembimbing --}}
    <div class="col-lg-8">
        <div class="lok-card mb-4" data-reveal data-reveal-delay="80">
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
                <div class="p-4">
                    <x-empty-state icon="bi-award"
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

        {{-- Catatan Dosen Pembimbing --}}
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

    {{-- Kolom Kanan: Ring Kelengkapan Profil & Pintasan Cepat --}}
    <div class="col-lg-4">
        <div class="lok-card p-4 mb-4" data-reveal data-reveal-delay="120">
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

        <div class="lok-card p-4" data-reveal data-reveal-delay="180">
            <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Aksi Cepat Portofolio</h2>
            <div class="d-grid gap-2">
                <a href="{{ route('mahasiswa.sertifikat.create') }}" class="btn btn-primary btn-sm text-start d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-award me-2"></i>Tambah Sertifikat</span>
                    <i class="bi bi-chevron-right"></i>
                </a>
                <a href="{{ route('mahasiswa.portofolio.create') }}" class="btn btn-outline-slate btn-sm text-start d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-kanban me-2"></i>Tambah Karya Portofolio</span>
                    <i class="bi bi-chevron-right"></i>
                </a>
                <a href="{{ route('mahasiswa.keahlian.index') }}" class="btn btn-outline-slate btn-sm text-start d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-sliders me-2"></i>Kelola Daftar Keahlian</span>
                    <i class="bi bi-chevron-right"></i>
                </a>
                <a href="{{ route('mahasiswa.pengalaman.create') }}" class="btn btn-outline-slate btn-sm text-start d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-briefcase me-2"></i>Catat Pengalaman Baru</span>
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
