@extends('layouts.dashboard')

@section('title', $sertifikat->judul . ' — LokEding ITB')
@section('page_title', 'Detail Sertifikat')
@section('page_subtitle', $sertifikat->nomor_sertifikat . ' · ' . $sertifikat->kategori->nama)

@section('page_actions')
    <a href="{{ route('mahasiswa.sertifikat.edit', $sertifikat) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-pencil me-1"></i>Ubah
    </a>
    <a href="{{ route('mahasiswa.sertifikat.index') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
@endsection

@section('content')
<div class="row g-3 g-md-4 align-items-start">
    <div class="col-lg-7">
        <div class="lok-card p-4" data-reveal>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <span class="lok-badge lok-badge-prodi">{{ $sertifikat->kategori->nama }}</span>
                <x-status-badge :status="$sertifikat->status_verifikasi" />
            </div>

            <h2 class="h4 fw-bold mb-2" style="color: var(--itb-midnight);">{{ $sertifikat->judul }}</h2>
            <p class="text-secondary mb-4">{{ $sertifikat->penyelenggara }}</p>

            <div class="row g-3 small mb-4">
                <div class="col-sm-6">
                    <div class="text-secondary">Nomor Sertifikat</div>
                    <div class="fw-bold font-mono-tabular" style="color: var(--itb-midnight);">{{ $sertifikat->nomor_sertifikat }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-secondary">Tanggal Terbit</div>
                    <div class="fw-semibold font-mono-tabular">{{ $sertifikat->tanggal_terbit?->translatedFormat('d F Y') }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-secondary">Masa Berlaku</div>
                    <div class="fw-semibold font-mono-tabular">
                        {{ $sertifikat->tanggal_kedaluwarsa ? $sertifikat->tanggal_kedaluwarsa->translatedFormat('d F Y') : 'Tidak kedaluwarsa' }}
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="text-secondary">Tautan Kredensial</div>
                    @if ($sertifikat->tautan_kredensial)
                        <a href="{{ $sertifikat->tautan_kredensial }}" target="_blank" rel="noopener noreferrer" class="fw-semibold text-break">
                            Buka Verifikasi Eksternal <i class="bi bi-box-arrow-up-right ms-1"></i>
                        </a>
                    @else
                        <span class="text-secondary">Tidak dilampirkan</span>
                    @endif
                </div>
            </div>

            <div class="border-top pt-3">
                <h3 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Riwayat Verifikasi BAAK ITB</h3>
                @if ($sertifikat->verifikasis->isEmpty())
                    <div class="p-3 rounded small" style="background: var(--status-pending-bg); color: var(--status-pending);">
                        <i class="bi bi-hourglass-split me-1"></i>
                        Sertifikat sedang menunggu pemeriksaan oleh Staf Kemahasiswaan / BAAK ITB.
                    </div>
                @else
                    <div class="lok-timeline">
                        @foreach ($sertifikat->verifikasis as $log)
                            <div class="lok-timeline-item">
                                <span class="lok-timeline-dot"></span>
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                    <x-status-badge :status="$log->status" />
                                    <span class="font-mono-tabular text-secondary" style="font-size: 0.74rem;">
                                        {{ $log->diverifikasi_pada?->translatedFormat('d M Y, H:i') }}
                                    </span>
                                </div>
                                <div class="small fw-semibold mb-1" style="color: var(--itb-midnight);">
                                    Verifikator: {{ $log->admin?->name ?? 'Admin BAAK' }}
                                </div>
                                <p class="small text-secondary mb-0">
                                    {{ $log->catatan ?: 'Tidak ada catatan tambahan.' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="lok-card overflow-hidden" data-reveal data-reveal-delay="100">
            <div class="lok-card-header">
                <span class="fw-bold small" style="color: var(--itb-midnight);">
                    <i class="bi bi-file-earmark-check me-1"></i>Pratinjau Dokumen Terunggah
                </span>
                @if ($sertifikat->fileUrl())
                    <a href="{{ $sertifikat->downloadUrl() }}" class="btn btn-mint btn-sm" download>
                        <i class="bi bi-download me-1"></i>Unduh
                    </a>
                @endif
            </div>
            <div class="p-3" style="background: var(--bg-canvas);">
                @if (! $sertifikat->fileUrl())
                    <div class="p-5 text-center text-secondary small">
                        <i class="bi bi-file-earmark-x fs-2 d-block mb-2"></i>Belum ada berkas terlampir.
                    </div>
                @elseif ($sertifikat->isPdf())
                    <div data-pdf-viewer
                         data-pdf-url="{{ $sertifikat->fileUrl() }}"
                         data-pdf-title="{{ $sertifikat->judul }}">
                        <div class="p-5 text-center text-secondary small">Memuat pratinjau dokumen PDF...</div>
                    </div>
                @else
                    <img src="{{ $sertifikat->fileUrl() }}" alt="{{ $sertifikat->judul }}"
                         class="img-fluid rounded border d-block mx-auto" style="max-height: 460px;">
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
