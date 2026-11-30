@extends('layouts.dashboard')

@section('title', 'Ubah Pengalaman — LokEding ITB')
@section('page_title', 'Ubah Riwayat Pengalaman')

@section('content')
<div class="lok-card p-4" style="max-width: 820px;" data-reveal>
    <form method="POST" action="{{ route('mahasiswa.pengalaman.update', $pengalaman) }}" data-submit-loading>
        @csrf
        @method('PUT')
        @include('mahasiswa.pengalaman._form', ['pengalaman' => $pengalaman])
        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="{{ route('mahasiswa.pengalaman.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
