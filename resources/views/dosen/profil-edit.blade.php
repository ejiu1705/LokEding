@extends('layouts.dashboard')

@section('title', 'Profil Dosen Pembimbing — LokEding ITB')
@section('page_title', 'Profil Dosen Pembimbing')
@section('page_subtitle', 'Kelola informasi jabatan akademik dan kontak pembimbing Anda.')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="lok-card p-4" data-reveal>
            <form method="POST" action="{{ route('dosen.profil.update') }}" data-submit-loading>
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="name" class="form-label">Nama &amp; Gelar Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $dosen->user->name) }}" required
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">NIDN (Terkunci BAAK)</label>
                        <input type="text" value="{{ $dosen->nidn }}" class="form-control font-mono-tabular bg-light" disabled>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Program Studi Homebase</label>
                    <input type="text" value="[{{ $dosen->programStudi->kode_prodi }}] {{ $dosen->programStudi->nama }}" class="form-control bg-light" disabled>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-7">
                        <label for="jabatan" class="form-label">Jabatan Fungsional</label>
                        <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $dosen->jabatan) }}" required
                               class="form-control @error('jabatan') is-invalid @enderror">
                        @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label for="no_hp" class="form-label">Nomor HP / WA</label>
                        <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $dosen->no_hp) }}"
                               class="form-control font-mono-tabular @error('no_hp') is-invalid @enderror">
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('dosen.dashboard') }}" class="btn btn-outline-slate">Batal</a>
                    <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan...">
                        <i class="bi bi-check2 me-1"></i>Simpan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="lok-card p-4" data-reveal data-reveal-delay="80">
            <h2 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">Keamanan Akun Dosen</h2>
            <p class="small text-secondary mb-3">
                Anda dapat memperbarui kata sandi akun kapan saja tanpa harus menghubungi admin kampus.
            </p>
            <a href="{{ route('akun.password.edit') }}" class="btn btn-outline-slate btn-sm">
                <i class="bi bi-shield-lock me-1"></i>Ubah Kata Sandi
            </a>
        </div>
    </div>
</div>
@endsection
