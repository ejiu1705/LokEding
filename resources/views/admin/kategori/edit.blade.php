@extends('layouts.dashboard')

@section('title', 'Ubah Kategori — Admin LokEding ITB')
@section('page_title', 'Ubah Kategori Sertifikat')

@section('content')
<div class="lok-card p-4" style="max-width: 680px;" data-reveal>
    <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" data-submit-loading>
        @csrf
        @method('PUT')
        @include('admin.kategori._form', ['kategori' => $kategori])
        <div class="d-flex justify-content-end gap-2 pt-2">
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
