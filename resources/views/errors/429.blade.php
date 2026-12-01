@extends('layouts.public')

@section('title', '429 Terlalu Banyak Permintaan — LokEding Institut Teknologi Bangkalan')

@section('content')
<div class="container py-5">
    <div class="lok-card p-5 mx-auto text-center" style="max-width: 560px;" data-reveal>
        <span class="lok-badge lok-badge-ditolak font-mono-tabular mb-3">HTTP 429 · TOO MANY REQUESTS</span>
        <h1 class="h3 fw-bold mb-2" style="color: var(--itb-midnight);">Terlalu Banyak Percobaan</h1>
        <p class="small text-secondary mb-4">
            Sistem proteksi keamanan LokEding membatasi permintaan sementara waktu. Silakan tunggu sekitar satu menit sebelum mencoba kembali.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-primary btn-sm px-3">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
