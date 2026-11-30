@extends('layouts.dashboard')

@section('title', 'Ubah Keahlian — LokEding ITB')
@section('page_title', 'Ubah Keahlian')

@section('content')
<div class="lok-card p-4" style="max-width: 560px;" data-reveal>
    <form method="POST" action="{{ route('mahasiswa.keahlian.update', $keahlian) }}" data-submit-loading>
        @csrf
        @method('PUT')
        @include('mahasiswa.keahlian._form', ['keahlian' => $keahlian])
        <div class="d-flex justify-content-end gap-2 pt-2">
            <a href="{{ route('mahasiswa.keahlian.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
