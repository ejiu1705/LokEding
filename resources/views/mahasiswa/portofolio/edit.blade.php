@extends('layouts.dashboard')

@section('title', 'Ubah Portofolio — LokEding ITB')
@section('page_title', 'Ubah Karya Portofolio')
@section('page_subtitle', $portofolio->judul)

@section('content')
<div class="lok-card p-4" style="max-width: 860px;" data-reveal>
    <form method="POST" action="{{ route('mahasiswa.portofolio.update', $portofolio) }}" enctype="multipart/form-data" data-submit-loading>
        @csrf
        @method('PUT')
        @include('mahasiswa.portofolio._form', ['portofolio' => $portofolio])

        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="{{ route('mahasiswa.portofolio.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary px-4" data-loading-text="Memperbarui...">
                <i class="bi bi-check2 me-1"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
