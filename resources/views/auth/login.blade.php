@extends('layouts.auth')

@section('title', 'Masuk — LokEding Institut Teknologi Bangkalan')

@section('content')
<div class="lok-card p-4 p-md-5 shadow-sm" data-reveal>
    <div class="mb-4">
        <span class="lok-reg-tag-light mb-2">
            <i class="bi bi-lock-fill"></i>
            <span>PORTAL CIVITAS ITB</span>
        </span>
        <h1 class="h4 fw-bold mb-1" style="color: var(--itb-midnight);">Masuk ke LokEding</h1>
        <p class="small text-secondary mb-0">
            Gunakan email resmi Institut Teknologi Bangkalan untuk mengakses dashboard sesuai peran Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('login') }}" data-submit-loading>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email Kampus</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary">
                    <i class="bi bi-envelope"></i>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       placeholder="nama@student.itb-bangkalan.ac.id"
                       class="form-control border-start-0 @error('email') is-invalid @enderror">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary">
                    <i class="bi bi-key"></i>
                </span>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
                       class="form-control border-start-0 @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small text-secondary" for="remember">Ingat sesi saya</label>
            </div>
            <span class="small font-mono-tabular text-secondary" style="font-size: 0.72rem;">Proteksi 5x/menit</span>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2" data-loading-text="Memverifikasi sesi...">
            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk ke Dashboard
        </button>
    </form>

    <div class="mt-4 pt-3 border-top small text-secondary d-flex align-items-start gap-2">
        <i class="bi bi-building-lock flex-shrink-0 mt-1" style="color: var(--itb-cerulean);"></i>
        <div>
            Akun <strong>LokEding</strong> diterbitkan resmi oleh <strong>BAAK Institut Teknologi Bangkalan</strong> untuk civitas akademika aktif. Jika belum memiliki akun atau lupa kata sandi, hubungi <span class="font-mono-tabular">baak@itb-bangkalan.ac.id</span>.
        </div>
    </div>
</div>
@endsection
