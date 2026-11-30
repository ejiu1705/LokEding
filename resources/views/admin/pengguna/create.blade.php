@extends('layouts.dashboard')

@section('title', 'Tambah Pengguna — Admin LokEding ITB')
@section('page_title', 'Tambah Akun Pengguna')

@section('content')
<div class="lok-card p-4" style="max-width: 820px;" data-reveal>
    <form method="POST" action="{{ route('admin.pengguna.store') }}" data-submit-loading>
        @csrf
        @include('admin.pengguna._form')
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan...">Simpan Pengguna</button>
        </div>
    </form>
</div>
@endsection
