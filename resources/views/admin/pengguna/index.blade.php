@extends('layouts.dashboard')

@section('title', 'Kelola Pengguna — Admin LokEding ITB')
@section('page_title', 'Manajemen Akun Civitas ITB')
@section('page_subtitle', 'Kelola akun Admin, Dosen Pembimbing, Mahasiswa, serta penetapan perwalian.')

@section('page_actions')
    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i>Tambah Pengguna
    </a>
@endsection

@section('content')
<div class="d-flex gap-2 mb-3 lok-pill-scroll" data-reveal>
    <a href="{{ route('admin.pengguna.index') }}" class="lok-filter-pill {{ $role === '' && ! $tanpaDosen ? 'active' : '' }}">Semua Peran</a>
    <a href="{{ route('admin.pengguna.index', ['role' => 'admin']) }}" class="lok-filter-pill {{ $role === 'admin' ? 'active' : '' }}">Admin</a>
    <a href="{{ route('admin.pengguna.index', ['role' => 'dosen']) }}" class="lok-filter-pill {{ $role === 'dosen' ? 'active' : '' }}">Dosen Pembimbing</a>
    <a href="{{ route('admin.pengguna.index', ['role' => 'mahasiswa']) }}" class="lok-filter-pill {{ $role === 'mahasiswa' && ! $tanpaDosen ? 'active' : '' }}">Mahasiswa</a>
    <a href="{{ route('admin.pengguna.index', ['role' => 'mahasiswa', 'tanpa_dosen' => 1]) }}" class="lok-filter-pill {{ $tanpaDosen ? 'active' : '' }}">
        <i class="bi bi-person-exclamation"></i>Tanpa Dosen Wali <span class="font-mono-tabular">({{ $jumlahTanpaDosen }})</span>
    </a>
</div>

<div class="lok-card p-3 mb-4" data-reveal>
    <form method="GET" action="{{ route('admin.pengguna.index') }}" class="row g-2 align-items-center">
        @if ($role !== '')
            <input type="hidden" name="role" value="{{ $role }}">
        @endif
        @if ($tanpaDosen)
            <input type="hidden" name="tanpa_dosen" value="1">
        @endif
        <div class="col-md-9">
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama, email, NIM, atau NIDN..." class="form-control form-control-sm">
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Cari</button>
            @if ($cari !== '')
                <a href="{{ route('admin.pengguna.index', $role ? ['role' => $role] : []) }}" class="btn btn-outline-slate btn-sm"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

<div class="lok-card overflow-hidden" data-reveal>
    <div class="table-responsive">
        <table class="table lok-table mb-0">
            <thead>
                <tr>
                    <th>Nama &amp; Email</th>
                    <th>Peran</th>
                    <th>Identitas Akademik</th>
                    <th>Dosen Wali</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    @php $r = $u->getRoleNames()->first() ?? '-'; @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold small" style="color: var(--itb-midnight);">{{ $u->name }}</div>
                            <div class="font-mono-tabular text-secondary" style="font-size: 0.74rem;">{{ $u->email }}</div>
                        </td>
                        <td>
                            <span class="lok-badge lok-badge-prodi text-uppercase">{{ $r }}</span>
                        </td>
                        <td class="small">
                            @if ($u->mahasiswa)
                                <div class="font-mono-tabular fw-semibold">{{ $u->mahasiswa->nim }}</div>
                                <div class="text-secondary" style="font-size: 0.75rem;">{{ $u->mahasiswa->programStudi?->nama }} ({{ $u->mahasiswa->angkatan }})</div>
                            @elseif ($u->dosen)
                                <div class="font-mono-tabular fw-semibold">NIDN {{ $u->dosen->nidn }}</div>
                                <div class="text-secondary" style="font-size: 0.75rem;">{{ $u->dosen->programStudi?->nama }}</div>
                            @else
                                <span class="text-secondary">Staf BAAK ITB</span>
                            @endif
                        </td>
                        <td class="small text-secondary">
                            {{ $u->mahasiswa?->dosen?->user?->name ?? '-' }}
                        </td>
                        <td class="text-end text-nowrap">
                            @if ($u->mahasiswa)
                                <a href="{{ route('profil.publik.nim', $u->mahasiswa->nim) }}" target="_blank" rel="noopener" class="btn btn-outline-slate btn-sm" title="Lihat Profil Publik">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            @endif
                            <a href="{{ route('admin.pengguna.edit', $u) }}" class="btn btn-outline-slate btn-sm" title="Ubah"><i class="bi bi-pencil"></i></a>
                            @if (auth()->id() !== $u->id)
                                <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" class="d-inline"
                                      data-confirm-delete="Hapus akun pengguna ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-secondary">Tidak ada pengguna ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4 d-flex justify-content-center">{{ $users->links() }}</div>
@endsection
