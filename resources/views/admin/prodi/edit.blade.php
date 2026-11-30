@extends('layouts.dashboard')

@section('title', 'Ubah Program Studi — Admin LokEding ITB')
@section('page_title', 'Ubah Program Studi')

@section('content')
<div class="lok-card p-4" style="max-width: 680px;" data-reveal>
    <form method="POST" action="{{ route('admin.prodi.update', $prodi) }}" data-submit-loading>
        @csrf
        @method('PUT')
        @include('admin.prodi._form', ['prodi' => $prodi])
        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.prodi.index') }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
