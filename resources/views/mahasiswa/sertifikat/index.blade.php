@extends('layouts.dashboard')

@section('title', 'Sertifikat Saya — LokEding ITB')
@section('page_title', 'Arsip Sertifikat Saya')
@section('page_subtitle', 'Unggah bukti sertifikat akademik maupun non-akademik untuk diverifikasi BAAK ITB.')

@section('page_actions')
    <a href="{{ route('mahasiswa.sertifikat.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Sertifikat
    </a>
@endsection

@section('content')
{{-- Filter & Pencarian (Modul III: when + withQueryString) --}}
<div class="lok-card p-3 mb-4" data-reveal>
    <form method="GET" action="{{ route('mahasiswa.sertifikat.index') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul, penyelenggara, atau nomor sertifikat..."
                       class="form-control border-start-0">
            </div>
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat->id }}" @selected((string) $kategoriId === (string) $kat->id)>{{ $kat->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
                <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
            @if ($cari !== '' || $status || $kategoriId)
                <a href="{{ route('mahasiswa.sertifikat.index') }}" class="btn btn-outline-slate btn-sm" title="Reset">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

@if ($sertifikats->isEmpty())
    <x-empty-state icon="bi-award"
                   title="Belum ada sertifikat ditemukan"
                   description="Unggah berkas sertifikat PDF atau gambar (maks. 4 MB) untuk masuk antrean verifikasi resmi BAAK ITB."
                   :actionUrl="route('mahasiswa.sertifikat.create')"
                   actionLabel="Unggah Sertifikat" />
@else
    <div class="row g-3">
        @foreach ($sertifikats as $idx => $sertifikat)
            <div class="col-md-6 col-xl-4" data-reveal data-reveal-delay="{{ ($idx % 3) * 60 }}">
                <div class="lok-card lok-card-interactive h-100 d-flex flex-column p-4">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="d-flex flex-wrap gap-1">
                            <span class="lok-badge lok-badge-prodi">{{ $sertifikat->kategori->nama }}</span>
                            @if ($sertifikat->isKedaluwarsa())
                                <span class="lok-badge lok-badge-ditolak" style="font-size: 0.68rem;">Kedaluwarsa</span>
                            @endif
                        </div>
                        <x-status-badge :status="$sertifikat->status_verifikasi" />
                    </div>

                    <h2 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">
                        <a href="{{ route('mahasiswa.sertifikat.show', $sertifikat) }}" class="text-decoration-none" style="color: inherit;">
                            {{ $sertifikat->judul }}
                        </a>
                    </h2>
                    <div class="small text-secondary mb-2">{{ $sertifikat->penyelenggara }}</div>

                    <div class="font-mono-tabular small mb-3" style="font-size: 0.75rem; color: var(--text-muted);">
                        <div><i class="bi bi-hash me-1"></i>{{ $sertifikat->nomor_sertifikat }}</div>
                        <div><i class="bi bi-calendar3 me-1"></i>Terbit {{ $sertifikat->tanggal_terbit?->translatedFormat('d M Y') }}</div>
                    </div>

                    @if ($sertifikat->status_verifikasi === 'ditolak' && $sertifikat->verifikasiTerakhir?->catatan)
                        <div class="p-2 rounded mb-3 small" style="background: var(--status-rejected-bg); color: var(--status-rejected); font-size: 0.78rem;">
                            <div class="mb-1"><i class="bi bi-info-circle me-1"></i>{{ $sertifikat->verifikasiTerakhir->catatan }}</div>
                            <a href="{{ route('mahasiswa.sertifikat.edit', $sertifikat) }}" class="fw-bold text-decoration-underline" style="color: inherit;">
                                Perbaiki &amp; Ajukan Ulang <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    @endif

                    <div class="mt-auto pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex gap-1">
                            @if ($sertifikat->fileUrl())
                                <button type="button" class="btn btn-mint btn-sm"
                                        data-cert-preview
                                        data-cert-title="{{ $sertifikat->judul }}"
                                        data-cert-issuer="{{ $sertifikat->penyelenggara }}"
                                        data-cert-number="{{ $sertifikat->nomor_sertifikat }}"
                                        data-cert-date="{{ $sertifikat->tanggal_terbit?->translatedFormat('d M Y') }}"
                                        data-cert-url="{{ $sertifikat->fileUrl() }}"
                                        data-cert-pdf="{{ $sertifikat->isPdf() ? '1' : '0' }}"
                                        data-cert-cred="{{ $sertifikat->tautan_kredensial ?? '' }}">
                                    <i class="bi bi-eye me-1"></i>Pratinjau
                                </button>
                            @endif
                            <a href="{{ route('mahasiswa.sertifikat.show', $sertifikat) }}" class="btn btn-outline-slate btn-sm">Detail</a>
                        </div>

                        <div class="d-flex gap-1">
                            <a href="{{ route('mahasiswa.sertifikat.edit', $sertifikat) }}" class="btn btn-outline-slate btn-sm" title="Ubah">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('mahasiswa.sertifikat.destroy', $sertifikat) }}"
                                  data-confirm-delete="Hapus sertifikat ini secara permanen?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $sertifikats->links() }}
    </div>
@endif
@endsection
