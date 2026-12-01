@extends('layouts.dashboard')

@section('title', 'Verifikasi Sertifikat — Admin LokEding ITB')
@section('page_title', 'Verifikasi Sertifikat Mahasiswa')
@section('page_subtitle', 'Periksa keabsahan nomor sertifikat dan berkas unggahan sebelum tampil di profil publik mahasiswa.')

@section('page_actions')
    <a href="{{ route('admin.verifikasi.riwayat') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-clock-history me-1"></i>Riwayat Log
    </a>
    <a href="{{ route('admin.verifikasi.ekspor', array_filter(['status' => $status, 'kategori' => $kategoriId, 'prodi' => $prodiId, 'cari' => $cari])) }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Ekspor CSV
    </a>
@endsection

@section('content')
@if ($ringkasanStatus['menunggu'] > 0)
    <div class="alert border-0 shadow-sm d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3"
         style="background: var(--status-pending-bg); color: var(--status-pending); border-left: 3px solid var(--status-pending) !important;">
        <div class="small fw-semibold">
            <i class="bi bi-bell-fill me-2"></i>Ada <strong>{{ $ringkasanStatus['menunggu'] }} pengajuan sertifikat</strong> berstatus <em>menunggu</em> yang memerlukan keputusan verifikator.
        </div>
        @if ($status !== 'menunggu')
            <a href="{{ route('admin.verifikasi.index', ['status' => 'menunggu']) }}" class="btn btn-primary btn-sm">Tampilkan Antrean Menunggu</a>
        @endif
    </div>
@endif

{{-- Tab Status dengan Counter --}}
<div class="d-flex flex-wrap gap-2 mb-3" data-reveal>
    <a href="{{ route('admin.verifikasi.index') }}" class="lok-filter-pill {{ $status === '' ? 'active' : '' }}">
        Semua <span class="font-mono-tabular">({{ $ringkasanStatus['semua'] }})</span>
    </a>
    <a href="{{ route('admin.verifikasi.index', ['status' => 'menunggu']) }}" class="lok-filter-pill {{ $status === 'menunggu' ? 'active' : '' }}">
        <i class="bi bi-hourglass-split"></i>Menunggu <span class="font-mono-tabular">({{ $ringkasanStatus['menunggu'] }})</span>
    </a>
    <a href="{{ route('admin.verifikasi.index', ['status' => 'disetujui']) }}" class="lok-filter-pill {{ $status === 'disetujui' ? 'active' : '' }}">
        <i class="bi bi-patch-check"></i>Disetujui <span class="font-mono-tabular">({{ $ringkasanStatus['disetujui'] }})</span>
    </a>
    <a href="{{ route('admin.verifikasi.index', ['status' => 'ditolak']) }}" class="lok-filter-pill {{ $status === 'ditolak' ? 'active' : '' }}">
        <i class="bi bi-x-octagon"></i>Ditolak <span class="font-mono-tabular">({{ $ringkasanStatus['ditolak'] }})</span>
    </a>
</div>

<div class="lok-card p-3 mb-4" data-reveal>
    <form method="GET" action="{{ route('admin.verifikasi.index') }}" class="row g-2 align-items-center">
        @if ($status !== '')
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama mahasiswa, NIM, judul, atau nomor sertifikat..."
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
            <select name="prodi" class="form-select form-select-sm">
                <option value="">Semua Prodi</option>
                @foreach ($programStudis as $prodi)
                    <option value="{{ $prodi->id }}" @selected((string) $prodiId === (string) $prodi->id)>{{ $prodi->kode_prodi }} — {{ $prodi->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Terapkan</button>
            @if ($cari !== '' || $kategoriId || $prodiId)
                <a href="{{ route('admin.verifikasi.index', $status ? ['status' => $status] : []) }}" class="btn btn-outline-slate btn-sm">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </div>
    </form>
</div>

@if ($sertifikats->isEmpty())
    <x-empty-state icon="bi-patch-check"
                   title="Tidak ada dokumen pada filter ini"
                   description="Coba ubah tab status atau kata kunci pencarian untuk melihat data sertifikat lainnya." />
@else
    <div class="lok-card overflow-hidden" data-reveal>
        <div class="table-responsive">
            <table class="table lok-table mb-0">
                <thead>
                    <tr>
                        <th>Mahasiswa</th>
                        <th>Judul &amp; Nomor Sertifikat</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sertifikats as $item)
                        <tr>
                            <td>
                                <div class="fw-semibold small" style="color: var(--itb-midnight);">{{ $item->mahasiswa->user->name }}</div>
                                <div class="font-mono-tabular text-secondary" style="font-size: 0.74rem;">
                                    {{ $item->mahasiswa->nim }} · {{ $item->mahasiswa->programStudi->kode_prodi }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold small" style="color: var(--itb-midnight);">{{ $item->judul }}</div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                    <span class="lok-badge-tech fw-bold"><i class="bi bi-hash me-1"></i>{{ $item->nomor_sertifikat }}</span>
                                    <span class="small text-secondary">{{ $item->penyelenggara }}</span>
                                    @if ($item->isKedaluwarsa())
                                        <span class="lok-badge lok-badge-ditolak" style="font-size: 0.68rem;">Kedaluwarsa</span>
                                    @endif
                                </div>
                            </td>
                            <td><span class="lok-badge lok-badge-prodi">{{ $item->kategori->nama }}</span></td>
                            <td><x-status-badge :status="$item->status_verifikasi" /></td>
                            <td class="text-end text-nowrap">
                                @if ($item->fileUrl())
                                    <button type="button" class="btn btn-outline-slate btn-sm"
                                            data-cert-preview
                                            data-cert-title="{{ $item->judul }}"
                                            data-cert-issuer="{{ $item->penyelenggara }}"
                                            data-cert-number="{{ $item->nomor_sertifikat }}"
                                            data-cert-date="{{ $item->tanggal_terbit?->translatedFormat('d M Y') }}"
                                            data-cert-url="{{ $item->fileUrl() }}"
                                            data-cert-pdf="{{ $item->isPdf() ? '1' : '0' }}"
                                            data-cert-cred="{{ $item->tautan_kredensial ?? '' }}"
                                            title="Pratinjau Cepat">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                @endif
                                <a href="{{ route('admin.verifikasi.show', $item) }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-clipboard-check me-1"></i>Verifikasi
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $sertifikats->links() }}</div>
@endif
@endsection
