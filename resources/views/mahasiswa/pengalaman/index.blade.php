@extends('layouts.dashboard')

@section('title', 'Pengalaman & Pencapaian — LokEding ITB')
@section('page_title', 'Riwayat Pengalaman & Pencapaian')
@section('page_subtitle', 'Dokumentasikan kiprah organisasi kampus, magang, asisten praktikum, kepanitiaan, dan penghargaan.')

@section('page_actions')
    <a href="{{ route('mahasiswa.pengalaman.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Pengalaman
    </a>
@endsection

@section('content')
<div class="d-flex flex-wrap gap-2 mb-4" data-reveal>
    <a href="{{ route('mahasiswa.pengalaman.index') }}" class="lok-filter-pill {{ ! $jenis ? 'active' : '' }}">Semua</a>
    @foreach (\App\Models\Pengalaman::JENIS_LIST as $itemJenis)
        <a href="{{ route('mahasiswa.pengalaman.index', ['jenis' => $itemJenis]) }}"
           class="lok-filter-pill {{ $jenis === $itemJenis ? 'active' : '' }}">{{ $itemJenis }}</a>
    @endforeach
</div>

@if ($pengalamans->isEmpty())
    <x-empty-state icon="bi-briefcase"
                   title="Belum ada riwayat pengalaman"
                   description="Catat pengalaman magang industri, asisten laboratorium, organisasi kemahasiswaan, atau penghargaan selama berkuliah di ITB."
                   :actionUrl="route('mahasiswa.pengalaman.create')"
                   actionLabel="Tambah Pengalaman Pertama" />
@else
    <div class="lok-card p-4" data-reveal>
        <div class="lok-timeline">
            @foreach ($pengalamans as $item)
                <div class="lok-timeline-item">
                    <span class="lok-timeline-dot"></span>
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h2 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">{{ $item->judul_posisi }}</h2>
                                <span class="lok-badge lok-badge-prodi">{{ $item->jenis }}</span>
                            </div>
                            <div class="small fw-semibold text-secondary">{{ $item->organisasi }}</div>
                            <div class="font-mono-tabular small" style="font-size: 0.75rem; color: var(--itb-cerulean);">
                                <i class="bi bi-calendar-range me-1"></i>{{ $item->rentangPeriode() }}
                            </div>
                        </div>

                        <div class="d-flex gap-1">
                            <a href="{{ route('mahasiswa.pengalaman.edit', $item) }}" class="btn btn-outline-slate btn-sm" title="Ubah">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('mahasiswa.pengalaman.destroy', $item) }}"
                                  onsubmit="return confirm('Hapus riwayat pengalaman ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @if ($item->deskripsi)
                        <p class="small text-secondary mt-2 mb-0">{{ $item->deskripsi }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $pengalamans->links() }}</div>
@endif
@endsection
