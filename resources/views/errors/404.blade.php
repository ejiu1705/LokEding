@extends('layouts.public')

@section('title', '404 Halaman Tidak Ditemukan — LokEding ITB')

@section('content')
<div class="container py-5">
    <div class="lok-card p-5 mx-auto text-center" style="max-width: 560px;" data-reveal>
        <span class="lok-reg-tag-light mb-3">HTTP 404 · NOT FOUND</span>
        <h1 class="h3 fw-bold mb-2" style="color: var(--itb-midnight);">Halaman atau Profil Tidak Ditemukan</h1>
        <p class="small text-secondary mb-4">
            Tautan profil mahasiswa, dokumen, atau halaman yang Anda tuju tidak tersedia di direktori Institut Teknologi Bangkalan.
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ route('direktori.index') }}" class="btn btn-primary btn-sm px-3">Buka Direktori Mahasiswa</a>
            <a href="{{ route('home') }}" class="btn btn-outline-slate btn-sm px-3">Beranda</a>
        </div>
    </div>
</div>
@endsection
