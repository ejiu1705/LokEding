@extends('layouts.dashboard')

@section('title', 'Ubah Kata Sandi — LokEding ITB')
@section('page_title', 'Keamanan Akun & Ubah Kata Sandi')
@section('page_subtitle', 'Perbarui kata sandi awal dari BAAK secara berkala untuk melindungi akun civitas Anda.')

@section('content')
<div class="row g-4 align-items-start">
    <div class="col-lg-6">
        <div class="lok-card p-4" data-reveal>
            <h2 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">Perbarui Kata Sandi</h2>
            <p class="small text-secondary mb-4">Gunakan kombinasi huruf, angka, dan minimal 8 karakter.</p>

            <form method="POST" action="{{ route('akun.password.update') }}" data-submit-loading>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label">Kata Sandi Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                           class="form-control @error('current_password') is-invalid @enderror">
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Kata Sandi Baru</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           placeholder="Ulangi kata sandi baru"
                           class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn btn-outline-slate">Kembali</a>
                    <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan...">
                        <i class="bi bi-shield-lock me-1"></i>Simpan Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="lok-card p-4" data-reveal data-reveal-delay="80">
            <h2 class="h6 fw-bold mb-2" style="color: var(--itb-midnight);">Informasi Akun Aktif</h2>
            <dl class="row small mb-0 g-2">
                <dt class="col-4 text-secondary">Nama</dt>
                <dd class="col-8 fw-semibold mb-0">{{ auth()->user()->name }}</dd>

                <dt class="col-4 text-secondary">Email Kampus</dt>
                <dd class="col-8 font-mono-tabular text-break mb-0">{{ auth()->user()->email }}</dd>

                <dt class="col-4 text-secondary">Peran Akses</dt>
                <dd class="col-8 text-uppercase font-mono-tabular mb-0">{{ auth()->user()->getRoleNames()->first() }}</dd>
            </dl>
            <div class="mt-3 pt-3 border-top small text-secondary">
                <i class="bi bi-info-circle me-1" style="color: var(--itb-cerulean);"></i>
                Jika lupa kata sandi saat ini, hubungi staf BAAK ITB (<code>baak@campus.itb.ac.id</code>) untuk reset kata sandi melalui panel Kelola Pengguna.
            </div>
        </div>
    </div>
</div>
@endsection
