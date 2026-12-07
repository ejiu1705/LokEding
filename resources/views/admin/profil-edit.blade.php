@extends('layouts.dashboard')

@section('title', 'Profil Admin BAAK — LokEding Institut Teknologi Bangkalan')
@section('page_title', 'Profil Staf Admin BAAK')
@section('page_subtitle', 'Kelola nama tampilan verifikator dan email akun admin aktif Anda.')

@section('content')
<div class="row g-4 align-items-start">
    <div class="col-lg-6">
        <div class="lok-card p-4" data-reveal>
            <form method="POST" action="{{ route('admin.profil.update') }}" data-submit-loading>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap Staf / Verifikator</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $admin->name) }}" required
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Email Kampus</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" required
                           class="form-control font-mono-tabular @error('email') is-invalid @enderror">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-slate">Batal</a>
                    <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan...">
                        <i class="bi bi-check2 me-1"></i>Simpan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="lok-card p-4" data-reveal data-reveal-delay="80">
            <h2 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">Keamanan Akun BAAK</h2>
            <p class="small text-secondary mb-3">
                Nama Anda dicatat secara otomatis pada setiap entri Log Audit Verifikasi ketika menyetujui atau menolak sertifikat mahasiswa.
            </p>
            <a href="{{ route('akun.password.edit') }}" class="btn btn-outline-slate btn-sm">
                <i class="bi bi-shield-lock me-1"></i>Ubah Kata Sandi
            </a>
        </div>
    </div>
</div>
@endsection
