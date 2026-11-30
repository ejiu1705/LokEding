@extends('layouts.dashboard')

@section('title', 'Tambah Portofolio — LokEding ITB')
@section('page_title', 'Tambah Karya Portofolio')
@section('page_subtitle', 'Tambahkan karya unggulan untuk ditampilkan pada profil publik LokEding.')

@section('content')
<div class="lok-card p-4" style="max-width: 860px;" data-reveal>
    <form method="POST" action="{{ route('mahasiswa.portofolio.store') }}" enctype="multipart/form-data" data-submit-loading>
        @csrf
        @include('mahasiswa.portofolio._form')

        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="{{ route('mahasiswa.portofolio.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan karya...">
                <i class="bi bi-check2 me-1"></i>Simpan Portofolio
            </button>
        </div>
    </form>
</div>
@endsection
