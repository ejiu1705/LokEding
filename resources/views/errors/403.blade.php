@extends('layouts.public')

@section('title', '403 Akses Ditolak — LokEding ITB')

@section('content')
<div class="container py-5">
    <div class="lok-card p-5 mx-auto text-center" style="max-width: 560px;" data-reveal>
        <span class="lok-badge lok-badge-ditolak font-mono-tabular mb-3">HTTP 403 · FORBIDDEN</span>
        <h1 class="h3 fw-bold mb-2" style="color: var(--itb-midnight);">Akses Tidak Diizinkan</h1>
        <p class="small text-secondary mb-4">
            Kebijakan otorisasi (RBAC / Policy) LokEding melindungi halaman atau data ini agar hanya dapat diakses oleh pemilik sah atau peran berwenang.
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-primary btn-sm px-3">Kembali ke Beranda</a>
            @auth
                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-outline-slate btn-sm px-3">Ke Dashboard Saya</a>
            @endauth
        </div>
    </div>
</div>
@endsection
