@extends('layouts.public')

@section('title', '419 Sesi Kedaluwarsa — LokEding Institut Teknologi Bangkalan')

@section('content')
<div class="container py-5">
    <div class="lok-card p-5 mx-auto text-center" style="max-width: 560px;" data-reveal>
        <span class="lok-badge lok-badge-menunggu font-mono-tabular mb-3">HTTP 419 · PAGE EXPIRED</span>
        <h1 class="h3 fw-bold mb-2" style="color: var(--itb-midnight);">Sesi Formulir Telah Kedaluwarsa</h1>
        <p class="small text-secondary mb-4">
            Token keamanan CSRF telah berakhir karena halaman terbuka terlalu lama. Muat ulang halaman lalu kirim ulang formulir Anda.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <button type="button" onclick="window.location.reload()" class="btn btn-primary btn-sm px-3">Muat Ulang Halaman</button>
            <a href="{{ route('home') }}" class="btn btn-outline-slate btn-sm px-3">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
