@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan — LokEding Institut Teknologi Bangkalan')

@section('content')
<div class="container py-5">
    <div class="lok-card p-5 mx-auto text-center" style="max-width: 520px;" data-reveal>
        <span class="lok-reg-tag-light mb-3">404 · Tidak Ditemukan</span>
        <h1 class="h4 fw-bold mb-2" style="color: var(--itb-midnight);">Halaman atau Profil Tidak Ditemukan</h1>
        <p class="small text-secondary mb-4">
            Tautan profil mahasiswa, dokumen, atau halaman yang Anda tuju tidak tersedia.
        </p>
        <div class="d-flex justify-content-center gap-2">
            @auth
                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-primary btn-sm px-3">Kembali ke Dashboard</a>
            @else
                <a href="{{ route('direktori.index') }}" class="btn btn-primary btn-sm px-3">Buka Direktori Mahasiswa</a>
                <a href="{{ route('home') }}" class="btn btn-outline-slate btn-sm px-3">Beranda</a>
            @endauth
        </div>
    </div>
</div>
@endsection
