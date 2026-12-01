@extends('layouts.public')

@section('title', '500 Gangguan Server — LokEding Institut Teknologi Bangkalan')

@section('content')
<div class="container py-5">
    <div class="lok-card p-5 mx-auto text-center" style="max-width: 560px;" data-reveal>
        <span class="lok-badge lok-badge-ditolak font-mono-tabular mb-3">HTTP 500 · SERVER ERROR</span>
        <h1 class="h3 fw-bold mb-2" style="color: var(--itb-midnight);">Terjadi Gangguan Sementara</h1>
        <p class="small text-secondary mb-4">
            Permintaan Anda tidak dapat diproses saat ini. Silakan coba beberapa saat lagi atau hubungi BAAK Institut Teknologi Bangkalan (<code>baak@campus.itb.ac.id</code>).
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-primary btn-sm px-3">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
