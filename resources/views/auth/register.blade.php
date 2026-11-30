@extends('layouts.auth')

@section('title', 'Registrasi Mahasiswa — LokEding ITB')

@section('content')
<div class="lok-card p-4 p-md-5 shadow-sm" data-reveal>
    <div class="mb-4">
        <span class="lok-reg-tag-light mb-2">
            <i class="bi bi-person-badge"></i>
            <span>AKTIVASI AKUN MAHASISWA</span>
        </span>
        <h1 class="h4 fw-bold mb-1" style="color: var(--itb-midnight);">Registrasi Mahasiswa ITB</h1>
        <p class="small text-secondary mb-0">
            Daftarkan NIM dan program studi Anda untuk mulai mengelola sertifikat serta profil portofolio publik.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" data-submit-loading>
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                   placeholder="Contoh: Fajar Ramadhan"
                   class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="nim" class="form-label">Nomor Induk Mahasiswa (NIM)</label>
                <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required
                       placeholder="240411100199"
                       class="form-control font-mono-tabular @error('nim') is-invalid @enderror">
                @error('nim')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-5">
                <label for="angkatan" class="form-label">Angkatan</label>
                <input id="angkatan" type="number" name="angkatan" value="{{ old('angkatan', date('Y')) }}"
                       min="2018" max="{{ date('Y') + 1 }}" required
                       class="form-control font-mono-tabular @error('angkatan') is-invalid @enderror">
                @error('angkatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="program_studi_id" class="form-label">Program Studi</label>
            <select id="program_studi_id" name="program_studi_id" required
                    class="form-select @error('program_studi_id') is-invalid @enderror">
                <option value="">-- Pilih Program Studi ITB --</option>
                @foreach ($programStudis as $prodi)
                    <option value="{{ $prodi->id }}" @selected(old('program_studi_id') == $prodi->id)>
                        [{{ $prodi->kode_prodi }}] {{ $prodi->nama }}
                    </option>
                @endforeach
            </select>
            @error('program_studi_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Kampus</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                   placeholder="nama.mahasiswa@student.itb-bangkalan.ac.id"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="password" class="form-label">Kata Sandi</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       placeholder="Minimal 8 karakter"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Konfirmasi Sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       placeholder="Ulangi kata sandi"
                       class="form-control">
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2" data-loading-text="Mendaftarkan akun...">
            <i class="bi bi-check2-circle me-1"></i>Buat Akun Mahasiswa ITB
        </button>
    </form>

    <div class="text-center mt-4 pt-3 border-top small text-secondary">
        Sudah memiliki akun LokEding?
        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: var(--itb-slate);">
            Masuk di sini
        </a>
    </div>
</div>
@endsection
