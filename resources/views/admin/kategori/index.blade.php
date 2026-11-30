@extends('layouts.dashboard')

@section('title', 'Kategori Sertifikat — Admin LokEding ITB')
@section('page_title', 'Master Kategori Sertifikat')
@section('page_subtitle', 'Kelola klasifikasi sertifikat akademik & non-akademik Institut Teknologi Bangkalan.')

@section('page_actions')
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </a>
@endsection

@section('content')
<div class="lok-card p-3 mb-4" data-reveal>
    <form method="GET" action="{{ route('admin.kategori.index') }}" class="row g-2 align-items-center">
        <div class="col-md-9">
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama atau deskripsi kategori..." class="form-control form-control-sm">
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
            @if ($cari !== '')
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-slate btn-sm"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

@if ($kategoris->isEmpty())
    <x-empty-state icon="bi-tags" title="Belum ada kategori sertifikat"
                   description="Tambahkan kategori seperti Kompetisi & Lomba atau Sertifikasi Profesi."
                   :actionUrl="route('admin.kategori.create')" actionLabel="Tambah Kategori" />
@else
    <div class="lok-card overflow-hidden" data-reveal>
        <div class="table-responsive">
            <table class="table lok-table mb-0">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th class="text-center">Sertifikat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kategoris as $kat)
                        <tr>
                            <td class="fw-semibold" style="color: var(--itb-midnight);">{{ $kat->nama }}</td>
                            <td class="font-mono-tabular small text-secondary">{{ $kat->slug }}</td>
                            <td class="small text-secondary">{{ \Illuminate\Support\Str::limit($kat->deskripsi, 90) ?: '-' }}</td>
                            <td class="text-center font-mono-tabular fw-bold">{{ $kat->sertifikats_count }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.kategori.edit', $kat) }}" class="btn btn-outline-slate btn-sm"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.kategori.destroy', $kat) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $kategoris->links() }}</div>
@endif
@endsection
