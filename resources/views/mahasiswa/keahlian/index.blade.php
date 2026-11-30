@extends('layouts.dashboard')

@section('title', 'Keahlian Saya — LokEding ITB')
@section('page_title', 'Daftar Keahlian & Kompetensi')
@section('page_subtitle', 'Catat kompetensi teknis dan non-teknis agar profil Anda mudah ditemukan pada pencarian direktori.')

@section('page_actions')
    <a href="{{ route('mahasiswa.keahlian.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Keahlian
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('mahasiswa.keahlian.index') }}" class="lok-filter-pill {{ ! $tingkat ? 'active' : '' }}">Semua</a>
            @foreach (\App\Models\Keahlian::TINGKAT_LIST as $lvl)
                <a href="{{ route('mahasiswa.keahlian.index', ['tingkat' => $lvl]) }}"
                   class="lok-filter-pill {{ $tingkat === $lvl ? 'active' : '' }}">{{ $lvl }}</a>
            @endforeach
        </div>

        @if ($keahlians->isEmpty())
            <x-empty-state icon="bi-sliders"
                           title="Belum ada keahlian tercatat"
                           description="Tambahkan keahlian seperti Laravel, SQL, Jaringan Cisco, atau Manajemen Rantai Pasok beserta tingkat kemahirannya."
                           :actionUrl="route('mahasiswa.keahlian.create')"
                           actionLabel="Tambah Keahlian" />
        @else
            <div class="row g-3">
                @foreach ($keahlians as $idx => $item)
                    <div class="col-md-6" data-reveal data-reveal-delay="{{ ($idx % 4) * 50 }}">
                        <div class="lok-card lok-card-interactive p-3 h-100">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <div class="fw-bold" style="color: var(--itb-midnight);">{{ $item->nama_keahlian }}</div>
                                    <span class="lok-badge lok-badge-prodi mt-1">{{ $item->tingkat }}</span>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('mahasiswa.keahlian.edit', $item) }}" class="btn btn-outline-slate btn-sm" title="Ubah">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('mahasiswa.keahlian.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus keahlian ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="lok-progress-track mt-3">
                                <div class="lok-progress-fill" data-bar-width="{{ $item->persentaseKemahiran() }}"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 d-flex justify-content-center">{{ $keahlians->links() }}</div>
        @endif
    </div>

    {{-- Form Tambah Cepat di Samping --}}
    <div class="col-lg-4">
        <div class="lok-card p-4" data-reveal data-reveal-delay="120">
            <h2 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">Tambah Keahlian Cepat</h2>
            <p class="small text-secondary mb-3">Langsung muncul pada profil publik dan filter direktori mahasiswa ITB.</p>
            <form method="POST" action="{{ route('mahasiswa.keahlian.store') }}" data-submit-loading>
                @csrf
                @include('mahasiswa.keahlian._form')
                <button type="submit" class="btn btn-primary btn-sm w-100" data-loading-text="Menyimpan...">
                    <i class="bi bi-plus-circle me-1"></i>Simpan Keahlian
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
