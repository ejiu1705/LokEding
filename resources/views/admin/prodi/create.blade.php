@extends('layouts.dashboard')

@section('title', 'Tambah Program Studi — Admin LokEding ITB')
@section('page_title', 'Tambah Program Studi')

@section('content')
<div class="lok-card p-4" style="max-width: 680px;" data-reveal>
    <form method="POST" action="{{ route('admin.prodi.store') }}" data-submit-loading>
        @csrf
        @include('admin.prodi._form')
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.prodi.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Prodi</button>
        </div>
    </form>
</div>
@endsection
