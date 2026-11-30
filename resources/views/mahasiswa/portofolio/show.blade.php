@extends('layouts.dashboard')

@section('title', $portofolio->judul . ' — LokEding ITB')
@section('page_title', 'Detail Portofolio')
@section('page_subtitle', 'Karya Tahun ' . $portofolio->tahun)

@section('page_actions')
    <a href="{{ route('mahasiswa.portofolio.edit', $portofolio) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil me-1"></i>Ubah</a>
    <a href="{{ route('mahasiswa.portofolio.index') }}" class="btn btn-outline-slate btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
@endsection

@section('content')
<div class="lok-card p-4" style="max-width: 860px;" data-reveal>
    @if ($portofolio->thumbnailUrl())
        <img src="{{ $portofolio->thumbnailUrl() }}" alt="{{ $portofolio->judul }}" class="img-fluid rounded border mb-4" style="max-height: 360px;">
    @endif
    <span class="lok-reg-tag-light mb-2">TAHUN {{ $portofolio->tahun }}</span>
    <h2 class="h4 fw-bold mb-3" style="color: var(--itb-midnight);">{{ $portofolio->judul }}</h2>
    <p class="text-secondary mb-4">{{ $portofolio->deskripsi }}</p>
    <div class="d-flex flex-wrap gap-2 mb-4">
        @foreach ($portofolio->daftarTeknologi() as $tech)
            <span class="lok-badge-tech">{{ $tech }}</span>
        @endforeach
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if ($portofolio->tautan_demo)
            <a href="{{ $portofolio->tautan_demo }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                <i class="bi bi-box-arrow-up-right me-1"></i>Buka Demo
            </a>
        @endif
        @if ($portofolio->tautan_repo)
            <a href="{{ $portofolio->tautan_repo }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-slate btn-sm">
                <i class="bi bi-github me-1"></i>Buka Repositori
            </a>
        @endif
    </div>
</div>
@endsection
