@extends('layouts.public')

@section('title', 'Terlalu Banyak Permintaan — LokEding Institut Teknologi Bangkalan')

@section('content')
<div class="container py-5">
    <div class="lok-card p-5 mx-auto text-center" style="max-width: 520px;" data-reveal>
        <span class="lok-badge lok-badge-ditolak mb-3">Batas Percobaan</span>
        <h1 class="h4 fw-bold mb-2" style="color: var(--itb-midnight);">Terlalu Banyak Percobaan</h1>
        <p class="small text-secondary mb-4">
            Permintaan Anda dibatasi sementara waktu. Silakan tunggu sekitar satu menit sebelum mencoba kembali.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            @auth
                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-primary btn-sm px-3">Kembali ke Dashboard</a>
            @else
                <a href="{{ route('home') }}" class="btn btn-primary btn-sm px-3">Kembali ke Beranda</a>
            @endauth
        </div>
    </div>
</div>
@endsection
