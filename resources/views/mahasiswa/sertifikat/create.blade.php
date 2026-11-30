@extends('layouts.dashboard')

@section('title', 'Unggah Sertifikat — LokEding ITB')
@section('page_title', 'Unggah Sertifikat Baru')
@section('page_subtitle', 'Lengkapi metadata resmi sertifikat dan unggah berkas PDF/JPG/PNG untuk verifikasi BAAK.')

@section('content')
<div class="lok-card p-4" style="max-width: 880px;" data-reveal>
    <form method="POST" action="{{ route('mahasiswa.sertifikat.store') }}" enctype="multipart/form-data" data-submit-loading>
        @csrf
        @include('mahasiswa.sertifikat._form')

        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="{{ route('mahasiswa.sertifikat.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary px-4" data-loading-text="Mengunggah sertifikat...">
                <i class="bi bi-cloud-arrow-up me-1"></i>Simpan &amp; Ajukan Verifikasi
            </button>
        </div>
    </form>
</div>
@endsection
