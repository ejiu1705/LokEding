@extends('layouts.dashboard')

@section('title', 'Portofolio Karya — LokEding ITB')
@section('page_title', 'Portofolio Karya Mahasiswa')
@section('page_subtitle', 'Dokumentasikan proyek perangkat lunak, riset, desain, atau purwarupa teknik yang telah Anda buat.')

@section('page_actions')
    <a href="{{ route('mahasiswa.portofolio.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Portofolio
    </a>
@endsection

@section('content')
<div class="lok-card p-3 mb-4" data-reveal>
    <form method="GET" action="{{ route('mahasiswa.portofolio.index') }}" class="row g-2 align-items-center">
        <div class="col-12 col-md-7">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari judul karya atau teknologi..." class="form-control border-start-0">
            </div>
        </div>
        <div class="col-7 col-md-3">
            <input type="number" name="tahun" value="{{ $tahun }}" placeholder="Filter tahun (mis. 2026)" class="form-control form-control-sm font-mono-tabular">
        </div>
        <div class="col-5 col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
            @if ($cari !== '' || $tahun)
                <a href="{{ route('mahasiswa.portofolio.index') }}" class="btn btn-outline-slate btn-sm"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

@if ($portofolios->isEmpty())
    <x-empty-state icon="bi-kanban"
                   title="Belum ada karya portofolio"
                   description="Tambahkan proyek tugas akhir, aplikasi kampus, karya lomba, atau purwarupa teknik lengkap dengan tautan repositori."
                   :actionUrl="route('mahasiswa.portofolio.create')"
                   actionLabel="Tambah Karya Pertama" />
@else
    <div class="row g-3">
        @foreach ($portofolios as $idx => $item)
            <div class="col-md-6 col-xl-4" data-reveal data-reveal-delay="{{ ($idx % 3) * 60 }}">
                <div class="lok-card lok-card-interactive h-100 d-flex flex-column overflow-hidden">
                    @if ($item->thumbnailUrl())
                        <div style="height: 165px; overflow: hidden; border-bottom: 1px solid var(--border-subtle);">
                            <img src="{{ $item->thumbnailUrl() }}" alt="{{ $item->judul }}" class="w-100 h-100 object-fit-cover">
                        </div>
                    @else
                        <div class="lok-blueprint-surface p-3 d-flex align-items-end justify-content-between" style="height: 112px;">
                            <span class="lok-reg-tag">KARYA {{ $item->tahun }}</span>
                            <i class="bi bi-code-square fs-3" style="color: var(--itb-mint); opacity: 0.75;"></i>
                        </div>
                    @endif

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <span class="font-mono-tabular small fw-semibold" style="color: var(--itb-cerulean);">{{ $item->tahun }}</span>
                        </div>
                        <h2 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">{{ $item->judul }}</h2>
                        <p class="small text-secondary mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($item->deskripsi, 130) }}</p>

                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach ($item->daftarTeknologi() as $tech)
                                <span class="lok-badge-tech">{{ $tech }}</span>
                            @endforeach
                        </div>

                        <div class="pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex gap-1">
                                @if ($item->tautan_demo)
                                    <a href="{{ $item->tautan_demo }}" target="_blank" rel="noopener noreferrer" class="btn btn-mint btn-sm">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Demo
                                    </a>
                                @endif
                                @if ($item->tautan_repo)
                                    <a href="{{ $item->tautan_repo }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-slate btn-sm">
                                        <i class="bi bi-github me-1"></i>Repo
                                    </a>
                                @endif
                            </div>
                            <div class="d-flex gap-1">
                                <a href="{{ route('mahasiswa.portofolio.edit', $item) }}" class="btn btn-outline-slate btn-sm" title="Ubah">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('mahasiswa.portofolio.destroy', $item) }}"
                                      data-confirm-delete="Hapus karya portofolio ini?">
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
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $portofolios->links() }}</div>
@endif
@endsection
