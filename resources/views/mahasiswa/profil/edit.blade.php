@extends('layouts.dashboard')

@section('title', 'Profil Akademik — LokEding ITB')
@section('page_title', 'Profil Akademik Mahasiswa')
@section('page_subtitle', 'Biodata resmi ITB, ringkasan profesional, foto profil, dan tautan publik.')

@section('page_actions')
    <a href="{{ route('profil.publik.nim', $mahasiswa->nim) }}" target="_blank" rel="noopener" class="btn btn-mint btn-sm">
        <i class="bi bi-box-arrow-up-right me-1"></i>Pratinjau Profil Publik
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="lok-card p-4" data-reveal>
            <form method="POST" action="{{ route('mahasiswa.profil.update') }}" enctype="multipart/form-data" data-submit-loading>
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $mahasiswa->user->name) }}" required
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">NIM (Terkunci BAAK)</label>
                        <input type="text" value="{{ $mahasiswa->nim }}" class="form-control font-mono-tabular bg-light" disabled>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label for="program_studi_id" class="form-label">Program Studi</label>
                        <select id="program_studi_id" name="program_studi_id" required
                                class="form-select @error('program_studi_id') is-invalid @enderror">
                            @foreach ($programStudis as $prodi)
                                <option value="{{ $prodi->id }}" @selected(old('program_studi_id', $mahasiswa->program_studi_id) == $prodi->id)>
                                    [{{ $prodi->kode_prodi }}] {{ $prodi->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('program_studi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <label for="angkatan" class="form-label">Tahun Angkatan</label>
                        <input id="angkatan" type="number" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}"
                               min="2018" max="{{ date('Y') + 1 }}" required
                               class="form-control font-mono-tabular @error('angkatan') is-invalid @enderror">
                        @error('angkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug URL Profil Publik</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light font-mono-tabular small text-secondary">/profil/</span>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $mahasiswa->slug) }}" required
                               class="form-control font-mono-tabular @error('slug') is-invalid @enderror">
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="headline" class="form-label">Headline Profesional</label>
                    <input id="headline" type="text" name="headline" value="{{ old('headline', $mahasiswa->headline) }}"
                           placeholder="Contoh: Backend Engineer Laravel & Asisten Lab RPL ITB"
                           class="form-control @error('headline') is-invalid @enderror">
                    @error('headline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="bio" class="form-label">Tentang Saya (Ringkasan Akademik &amp; Minat)</label>
                    <textarea id="bio" name="bio" rows="4"
                              placeholder="Tuliskan fokus riset, bidang peminatan teknik, dan pencapaian utama selama berkuliah di ITB."
                              class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $mahasiswa->bio) }}</textarea>
                    @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Profil <span class="text-secondary fw-normal">(JPG/PNG/WEBP, maks 2 MB)</span></label>
                    <div class="lok-dropzone" data-dropzone>
                        <input type="file" name="foto_profil" accept=".jpg,.jpeg,.png,.webp" class="d-none">
                        <i class="bi bi-person-bounding-box fs-3 d-block mb-1" style="color: var(--itb-cerulean);"></i>
                        <div class="small fw-semibold" style="color: var(--itb-midnight);">Klik atau seret foto profil ke area ini</div>
                        <div class="small text-secondary">Disarankan rasio 1:1 agar tampil rapi pada kartu profil publik</div>
                        <div data-dropzone-preview></div>
                    </div>
                    @error('foto_profil')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <h3 class="h6 fw-bold mb-3 pt-3 border-top" style="color: var(--itb-midnight);">Tautan Eksternal Tervalidasi (http/https)</h3>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="tautan_github" class="form-label"><i class="bi bi-github me-1"></i>GitHub</label>
                        <input id="tautan_github" type="url" name="tautan_github" value="{{ old('tautan_github', $mahasiswa->tautan_github) }}"
                               placeholder="https://github.com/username"
                               class="form-control @error('tautan_github') is-invalid @enderror">
                        @error('tautan_github')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="tautan_linkedin" class="form-label"><i class="bi bi-linkedin me-1"></i>LinkedIn</label>
                        <input id="tautan_linkedin" type="url" name="tautan_linkedin" value="{{ old('tautan_linkedin', $mahasiswa->tautan_linkedin) }}"
                               placeholder="https://linkedin.com/in/username"
                               class="form-control @error('tautan_linkedin') is-invalid @enderror">
                        @error('tautan_linkedin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="tautan_website" class="form-label"><i class="bi bi-globe me-1"></i>Website Pribadi</label>
                        <input id="tautan_website" type="url" name="tautan_website" value="{{ old('tautan_website', $mahasiswa->tautan_website) }}"
                               placeholder="https://domainanda.id"
                               class="form-control @error('tautan_website') is-invalid @enderror">
                        @error('tautan_website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-outline-slate">Batal</a>
                    <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan profil...">
                        <i class="bi bi-check2 me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="lok-card overflow-hidden" data-reveal data-reveal-delay="100">
            <div class="lok-blueprint-surface p-4 text-center">
                <div class="lok-avatar mx-auto mb-2 shadow" style="width: 82px; height: 82px; font-size: 1.5rem;">
                    @if ($mahasiswa->fotoUrl())
                        <img src="{{ $mahasiswa->fotoUrl() }}" alt="{{ $mahasiswa->user->name }}">
                    @else
                        {{ $mahasiswa->inisial() }}
                    @endif
                </div>
                <div class="fw-bold text-white">{{ $mahasiswa->user->name }}</div>
                <div class="font-mono-tabular small" style="color: var(--itb-mint);">{{ $mahasiswa->nim }}</div>
            </div>
            <div class="p-4 small">
                <div class="mb-3">
                    <div class="text-secondary mb-1">Dosen Pembimbing Akademik</div>
                    <div class="fw-semibold" style="color: var(--itb-midnight);">
                        {{ $mahasiswa->dosen?->user?->name ?? 'Belum ditetapkan' }}
                    </div>
                    @if ($mahasiswa->dosen)
                        <div class="font-mono-tabular text-secondary" style="font-size: 0.74rem;">
                            NIDN {{ $mahasiswa->dosen->nidn }}
                        </div>
                    @endif
                </div>
                <div class="border-top pt-3">
                    <div class="text-secondary mb-2">URL Profil Publik Anda:</div>
                    <div class="p-2 rounded bg-light font-mono-tabular text-break mb-2" style="font-size: 0.74rem;">
                        {{ route('profil.publik.nim', $mahasiswa->nim) }}
                    </div>
                    <button type="button" class="btn btn-mint btn-sm w-100"
                            data-copy-text="{{ route('profil.publik.nim', $mahasiswa->nim) }}"
                            data-copy-label="URL profil publik disalin.">
                        <i class="bi bi-clipboard me-1"></i>Salin Tautan Profil
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
