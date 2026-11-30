@extends('layouts.dashboard')

@section('title', 'Ubah Sertifikat — LokEding ITB')
@section('page_title', 'Ubah Data Sertifikat')
@section('page_subtitle', 'Perbarui metadata atau unggah ulang berkas perbaikan sesuai catatan verifikator.')

@section('content')
<div class="lok-card p-4" style="max-width: 880px;" data-reveal>
    <form method="POST" action="{{ route('mahasiswa.sertifikat.update', $sertifikat) }}" enctype="multipart/form-data" data-submit-loading>
        @csrf
        @method('PUT')
        @include('mahasiswa.sertifikat._form', ['sertifikat' => $sertifikat])

        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="{{ route('mahasiswa.sertifikat.show', $sertifikat) }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan perubahan...">
                <i class="bi bi-check2 me-1"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
