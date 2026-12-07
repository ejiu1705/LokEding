@extends('layouts.public')

@section('title', 'Sesi Kedaluwarsa — LokEding Institut Teknologi Bangkalan')

@section('content')
<div class="container py-5">
    <div class="lok-card p-5 mx-auto text-center" style="max-width: 520px;" data-reveal>
        <span class="lok-badge lok-badge-menunggu mb-3">Sesi Kedaluwarsa</span>
        <h1 class="h4 fw-bold mb-2" style="color: var(--itb-midnight);">Sesi Formulir Telah Berakhir</h1>
        <p class="small text-secondary mb-4">
            Halaman terbuka terlalu lama sehingga sesi formulir berakhir. Muat ulang halaman lalu kirim ulang formulir Anda.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <button type="button" onclick="window.location.reload()" class="btn btn-primary btn-sm px-3">Muat Ulang Halaman</button>
            @auth
                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-outline-slate btn-sm px-3">Kembali ke Dashboard</a>
            @else
                <a href="{{ route('home') }}" class="btn btn-outline-slate btn-sm px-3">Kembali ke Beranda</a>
            @endauth
        </div>
    </div>
</div>
@endsection
