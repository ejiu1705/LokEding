@extends('layouts.dashboard')

@section('title', 'Profil Dosen Pembimbing — LokEding Institut Teknologi Bangkalan')
@section('page_title', 'Profil Dosen Pembimbing')
@section('page_subtitle', 'Kelola foto profil, jabatan akademik, dan kontak pembimbing Anda.')

@section('content')
<div class="row g-4 align-items-start">
    <div class="col-lg-7">
        <div class="lok-card p-4" data-reveal>
            <form method="POST" action="{{ route('dosen.profil.update') }}" enctype="multipart/form-data" data-submit-loading>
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

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="jabatan" class="form-label">Jabatan Fungsional</label>
                        <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $dosen->jabatan) }}" required
                               class="form-control @error('jabatan') is-invalid @enderror">
                        @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label for="no_hp" class="form-label">Nomor HP / WA</label>
                        <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $dosen->no_hp) }}"
                               placeholder="081234567890"
                               class="form-control font-mono-tabular @error('no_hp') is-invalid @enderror">
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Profil Dosen <span class="text-secondary fw-normal">(JPG/PNG/WEBP, maks 4 MB)</span></label>
                    @if ($dosen->fotoUrl())
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-3 rounded-3 border mb-2" style="background: var(--bg-canvas);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="lok-avatar" style="width: 48px; height: 48px;">
                                    <img src="{{ $dosen->fotoUrl() }}" alt="{{ $dosen->user->name }}">
                                </div>
                                <span class="small text-secondary">Foto profil dosen aktif</span>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="hapus_foto" id="hapus_foto" value="1">
                                <label class="form-check-label small text-danger fw-semibold" for="hapus_foto">Hapus foto saat ini</label>
                            </div>
                        </div>
                    @endif
                    <div class="lok-dropzone" data-dropzone>
                        <input type="file" name="foto_profil" accept=".jpg,.jpeg,.png,.webp" class="d-none">
                        <i class="bi bi-person-bounding-box fs-3 d-block mb-1" style="color: var(--itb-cerulean);"></i>
                        <div class="small fw-semibold" style="color: var(--itb-midnight);">Klik atau seret foto profil dosen ke area ini</div>
                        <div data-dropzone-preview></div>
                    </div>
                    @error('foto_profil')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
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

    <div class="col-lg-5 d-flex flex-column gap-4">
        <div class="lok-card overflow-hidden" data-reveal data-reveal-delay="60">
            <div class="lok-blueprint-surface p-4 text-center">
                <div class="lok-avatar mx-auto mb-2 shadow" style="width: 78px; height: 78px; font-size: 1.4rem;">
                    @if ($dosen->fotoUrl())
                        <img src="{{ $dosen->fotoUrl() }}" alt="{{ $dosen->user->name }}">
                    @else
                        {{ $dosen->inisial() }}
                    @endif
                </div>
                <div class="fw-bold text-white text-break">{{ $dosen->user->name }}</div>
                <div class="font-mono-tabular small text-break" style="color: var(--itb-mint);">NIDN {{ $dosen->nidn }}</div>
            </div>
            <div class="p-4 small text-secondary">
                <div><strong>Email:</strong> <span class="font-mono-tabular">{{ $dosen->user->email }}</span></div>
                <div class="mt-1"><strong>Jabatan:</strong> {{ $dosen->jabatan }}</div>
            </div>
        </div>

        <div class="lok-card p-4" data-reveal data-reveal-delay="100">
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
