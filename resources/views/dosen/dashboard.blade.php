@extends('layouts.dashboard')

@section('title', 'Dashboard Dosen Pembimbing — LokEding ITB')
@section('page_title', 'Mahasiswa Bimbingan Akademik')
@section('page_subtitle', $dosen->user->name . ' · NIDN ' . $dosen->nidn . ' · ' . $dosen->programStudi->nama)

@section('page_actions')
    <a href="{{ route('dosen.laporan.index') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-printer me-1"></i>Laporan Progres
    </a>
    <a href="{{ route('dosen.catatan.index') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-journal-text me-1"></i>Riwayat Catatan ({{ $ringkasan['total_catatan'] }})
    </a>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Mahasiswa Perwalian" :value="$ringkasan['total_bimbingan']"
                     icon="bi-people-fill" tone="midnight" hint="Di bawah bimbingan Anda" :delay="40" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Sertifikat Terverifikasi" :value="$ringkasan['total_sertifikat_disetujui']"
                     icon="bi-patch-check-fill" tone="approved" hint="Sah dari seluruh bimbingan" :delay="90" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Menunggu Verifikasi" :value="$ringkasan['total_sertifikat_menunggu']"
                     icon="bi-hourglass-split" tone="pending" hint="Sedang diperiksa BAAK" :delay="140" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Butuh Bimbingan Revisi" :value="$ringkasan['total_sertifikat_ditolak']"
                     icon="bi-exclamation-octagon-fill" tone="rejected" :hint="$ringkasan['total_catatan'] . ' catatan terkirim'" :delay="190" />
    </div>
</div>

{{-- Filter Status Perhatian Bimbingan --}}
<div class="d-flex flex-wrap gap-2 mb-3" data-reveal>
    <a href="{{ route('dosen.dashboard') }}" class="lok-filter-pill {{ $filter === '' ? 'active' : '' }}">Semua Bimbingan</a>
    <a href="{{ route('dosen.dashboard', ['filter' => 'perhatian']) }}" class="lok-filter-pill {{ $filter === 'perhatian' ? 'active' : '' }}">
        <i class="bi bi-exclamation-octagon"></i>Punya Sertifikat Ditolak
    </a>
    <a href="{{ route('dosen.dashboard', ['filter' => 'menunggu']) }}" class="lok-filter-pill {{ $filter === 'menunggu' ? 'active' : '' }}">
        <i class="bi bi-hourglass-split"></i>Menunggu Verifikasi
    </a>
    <a href="{{ route('dosen.dashboard', ['filter' => 'belum_sah']) }}" class="lok-filter-pill {{ $filter === 'belum_sah' ? 'active' : '' }}">
        <i class="bi bi-award"></i>Belum Ada Sertifikat Sah
    </a>
</div>

<div class="lok-card p-3 mb-4" data-reveal>
    <form method="GET" action="{{ route('dosen.dashboard') }}" class="row g-2 align-items-center">
        @if ($filter !== '')
            <input type="hidden" name="filter" value="{{ $filter }}">
        @endif
        <div class="col-md-9">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama mahasiswa bimbingan, NIM, atau keahlian..."
                       class="form-control border-start-0">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari Bimbingan</button>
            @if ($cari !== '' || $filter !== '')
                <a href="{{ route('dosen.dashboard') }}" class="btn btn-outline-slate btn-sm" title="Reset"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

@if ($mahasiswas->isEmpty())
    <x-empty-state icon="bi-mortarboard"
                   title="Tidak ada mahasiswa pada filter ini"
                   description="Coba ubah filter status atau kata kunci pencarian untuk melihat daftar mahasiswa perwalian Anda." />
@else
    <div class="row g-3">
        @foreach ($mahasiswas as $idx => $mhs)
            <div class="col-md-6" data-reveal data-reveal-delay="{{ ($idx % 4) * 60 }}">
                <div class="lok-card lok-card-interactive p-4 h-100 d-flex flex-column">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="lok-avatar" style="width: 48px; height: 48px; font-size: 0.95rem;">
                            @if ($mhs->fotoUrl())
                                <img src="{{ $mhs->fotoUrl() }}" alt="{{ $mhs->user->name }}">
                            @else
                                {{ $mhs->inisial() }}
                            @endif
                        </div>
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <h2 class="h6 fw-bold mb-0 text-truncate" style="color: var(--itb-midnight);">{{ $mhs->user->name }}</h2>
                                <span class="lok-badge lok-badge-prodi">{{ $mhs->programStudi->kode_prodi }} · {{ $mhs->angkatan }}</span>
                            </div>
                            <div class="font-mono-tabular small text-secondary">{{ $mhs->nim }}</div>
                            <div class="small text-secondary text-truncate mt-1">{{ $mhs->headline ?: 'Belum mengisi headline' }}</div>
                        </div>
                    </div>

                    @if ($mhs->ditolak_count > 0)
                        <div class="p-2 rounded mb-3 small d-flex align-items-center gap-2"
                             style="background: var(--status-rejected-bg); color: var(--status-rejected); font-size: 0.78rem;">
                            <i class="bi bi-exclamation-octagon-fill"></i>
                            <span><strong>{{ $mhs->ditolak_count }} sertifikat ditolak</strong> — perlu arahan perbaikan berkas.</span>
                        </div>
                    @endif

                    <div class="row g-2 text-center mb-3">
                        <div class="col-6 col-sm-3">
                            <div class="py-2 px-1 px-sm-2 rounded border" style="background: var(--bg-canvas);">
                                <div class="fw-bold font-mono-tabular" style="color: var(--status-approved);">{{ $mhs->disetujui_count }}</div>
                                <div style="font-size: 0.68rem;" class="text-secondary text-truncate">Disetujui</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="py-2 px-1 px-sm-2 rounded border" style="background: var(--bg-canvas);">
                                <div class="fw-bold font-mono-tabular" style="color: var(--status-pending);">{{ $mhs->menunggu_count }}</div>
                                <div style="font-size: 0.68rem;" class="text-secondary text-truncate">Menunggu</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="py-2 px-1 px-sm-2 rounded border" style="background: var(--bg-canvas);">
                                <div class="fw-bold font-mono-tabular" style="color: var(--itb-slate);">{{ $mhs->portofolios_count }}</div>
                                <div style="font-size: 0.68rem;" class="text-secondary text-truncate">Portofolio</div>
                            </div>
                        </div>
                        <div class="col-6 col-sm-3">
                            <div class="py-2 px-1 px-sm-2 rounded border" style="background: var(--bg-canvas);">
                                <div class="fw-bold font-mono-tabular" style="color: var(--itb-cerulean-dark);">{{ $mhs->keahlians_count }}</div>
                                <div style="font-size: 0.68rem;" class="text-secondary text-truncate">Keahlian</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-auto pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <a href="{{ route('profil.publik.nim', $mhs->nim) }}" target="_blank" rel="noopener" class="btn btn-outline-slate btn-sm">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Profil Publik
                        </a>
                        <a href="{{ route('dosen.bimbingan.show', $mhs) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-clipboard-data me-1"></i>Tinjau &amp; Catatan
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $mahasiswas->links() }}</div>
@endif
@endsection
