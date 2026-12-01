@extends('layouts.dashboard')

@section('title', 'Program Studi — Admin LokEding ITB')
@section('page_title', 'Master Program Studi ITB')
@section('page_subtitle', 'Daftar program studi resmi Institut Teknologi Bangkalan.')

@section('page_actions')
    <a href="{{ route('admin.prodi.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Prodi
    </a>
@endsection

@section('content')
<div class="lok-card p-3 mb-4" data-reveal>
    <form method="GET" action="{{ route('admin.prodi.index') }}" class="row g-2 align-items-center">
        <div class="col-md-9">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama atau kode program studi (mis. TIF, Informatika)..." class="form-control border-start-0">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari Prodi</button>
            @if ($cari !== '')
                <a href="{{ route('admin.prodi.index') }}" class="btn btn-outline-slate btn-sm" title="Reset"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

<div class="lok-card overflow-hidden" data-reveal>
    <div class="table-responsive">
        <table class="table lok-table mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Program Studi</th>
                    <th>Fakultas</th>
                    <th class="text-center">Mahasiswa</th>
                    <th class="text-center">Dosen</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($prodis as $prodi)
                    <tr>
                        <td><span class="lok-badge-tech fw-bold">{{ $prodi->kode_prodi }}</span></td>
                        <td class="fw-semibold" style="color: var(--itb-midnight);">{{ $prodi->jenjang }} {{ $prodi->nama }}</td>
                        <td class="small text-secondary">{{ $prodi->fakultas }}</td>
                        <td class="text-center font-mono-tabular fw-bold">{{ $prodi->mahasiswas_count }}</td>
                        <td class="text-center font-mono-tabular fw-bold">{{ $prodi->dosens_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.prodi.edit', $prodi) }}" class="btn btn-outline-slate btn-sm"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.prodi.destroy', $prodi) }}" class="d-inline"
                                  data-confirm-delete="Hapus program studi ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada data program studi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4 d-flex justify-content-center">{{ $prodis->links() }}</div>
@endsection
