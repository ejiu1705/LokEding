@extends('layouts.dashboard')

@section('title', 'Tambah Keahlian — LokEding ITB')
@section('page_title', 'Tambah Keahlian Baru')

@section('content')
<div class="lok-card p-4" style="max-width: 560px;" data-reveal>
    <form method="POST" action="{{ route('mahasiswa.keahlian.store') }}" data-submit-loading>
        @csrf
        @include('mahasiswa.keahlian._form')
        <div class="d-flex justify-content-end gap-2 pt-2">
            <a href="{{ route('mahasiswa.keahlian.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Keahlian</button>
        </div>
    </form>
</div>
@endsection
