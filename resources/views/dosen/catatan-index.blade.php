@extends('layouts.dashboard')

@section('title', 'Riwayat Catatan Pembimbing — LokEding ITB')
@section('page_title', 'Riwayat Catatan & Rekomendasi Pembimbing')
@section('page_subtitle', 'Pantau seluruh catatan bimbingan yang telah Anda kirim beserta status keterbacaannya.')

@section('page_actions')
    <a href="{{ route('dosen.dashboard') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Mahasiswa Bimbingan
    </a>
@endsection

@section('content')
<div class="d-flex gap-2 mb-3 lok-pill-scroll" data-reveal>
    <a href="{{ route('dosen.catatan.index') }}" class="lok-filter-pill {{ $kategori === '' && $statusBaca === '' && $cari === '' ? 'active' : '' }}">Semua</a>
    @foreach (\App\Models\CatatanPembimbing::KATEGORI_LIST as $kat)
        <a href="{{ route('dosen.catatan.index', ['kategori' => $kat, 'cari' => $cari]) }}"
           class="lok-filter-pill {{ $kategori === $kat ? 'active' : '' }}">{{ $kat }}</a>
    @endforeach
    <a href="{{ route('dosen.catatan.index', ['baca' => 'belum', 'cari' => $cari]) }}" class="lok-filter-pill {{ $statusBaca === 'belum' ? 'active' : '' }}">
        <i class="bi bi-clock"></i>Belum Dibaca
    </a>
    <a href="{{ route('dosen.catatan.index', ['baca' => 'sudah', 'cari' => $cari]) }}" class="lok-filter-pill {{ $statusBaca === 'sudah' ? 'active' : '' }}">
        <i class="bi bi-check2-all"></i>Sudah Dibaca
    </a>
</div>

<div class="lok-card p-3 mb-4" data-reveal>
    <form method="GET" action="{{ route('dosen.catatan.index') }}" class="row g-2 align-items-center">
        @if ($kategori !== '')<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
        @if ($statusBaca !== '')<input type="hidden" name="baca" value="{{ $statusBaca }}">@endif
        <div class="col-md-9">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama mahasiswa, NIM, atau isi catatan..." class="form-control border-start-0">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari Catatan</button>
            @if ($cari !== '' || $kategori !== '' || $statusBaca !== '')
                <a href="{{ route('dosen.catatan.index') }}" class="btn btn-outline-slate btn-sm" title="Reset"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

@if ($catatans->isEmpty())
    <x-empty-state icon="bi-journal-text"
                   title="Belum ada catatan pada filter ini"
                   description="Buka detail salah satu mahasiswa bimbingan Anda untuk mengirimkan rekomendasi, evaluasi, atau apresiasi."
                   :actionUrl="route('dosen.dashboard')"
                   actionLabel="Pilih Mahasiswa Bimbingan" />
@else
    <div class="d-flex flex-column gap-3" data-reveal>
        @foreach ($catatans as $cat)
            <div class="lok-card p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="lok-badge lok-badge-prodi">{{ $cat->kategori_catatan }}</span>
                        @if ($cat->dibaca_pada)
                            <span class="lok-badge lok-badge-disetujui">
                                <i class="bi bi-check2-all"></i>Dibaca {{ $cat->dibaca_pada->translatedFormat('d M Y, H:i') }}
                            </span>
                        @else
                            <span class="lok-badge lok-badge-menunggu">
                                <i class="bi bi-clock"></i>Belum dibaca mahasiswa
                            </span>
                        @endif
                    </div>
                    <span class="font-mono-tabular small text-secondary" style="font-size: 0.74rem;">
                        Dikirim {{ $cat->created_at?->translatedFormat('d M Y, H:i') }}
                    </span>
                </div>

                <div class="fw-bold small mb-1" style="color: var(--itb-midnight);">
                    Untuk: {{ $cat->mahasiswa->user->name }}
                    <span class="font-mono-tabular text-secondary fw-normal">({{ $cat->mahasiswa->nim }} · {{ $cat->mahasiswa->programStudi->kode_prodi }})</span>
                </div>
                <p class="small text-secondary mb-3">{{ $cat->isi_catatan }}</p>

                <div class="d-flex justify-content-end gap-2 border-top pt-2">
                    <a href="{{ route('dosen.bimbingan.show', $cat->mahasiswa_id) }}" class="btn btn-outline-slate btn-sm">
                        Buka Detail Mahasiswa <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $catatans->links() }}</div>
@endif
@endsection
