@extends('layouts.dashboard')

@section('title', 'Ubah Pengguna — Admin LokEding ITB')
@section('page_title', 'Ubah Akun Pengguna')
@section('page_subtitle', $pengguna->name . ' · ' . $pengguna->email)

@section('content')
<div class="lok-card p-4" style="max-width: 820px;" data-reveal>
    <form method="POST" action="{{ route('admin.pengguna.update', $pengguna) }}" data-submit-loading>
        @csrf
        @method('PUT')
        @include('admin.pengguna._form', ['pengguna' => $pengguna])
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
