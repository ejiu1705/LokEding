@extends('layouts.dashboard')

@section('title', 'Tambah Pengalaman — LokEding ITB')
@section('page_title', 'Tambah Riwayat Pengalaman')

@section('content')
<div class="lok-card p-4" style="max-width: 820px;" data-reveal>
    <form method="POST" action="{{ route('mahasiswa.pengalaman.store') }}" data-submit-loading>
        @csrf
        @include('mahasiswa.pengalaman._form')
        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="{{ route('mahasiswa.pengalaman.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan...">Simpan Pengalaman</button>
        </div>
    </form>
</div>
@endsection
