@extends('layouts.dashboard')

@section('title', 'Profil Akademik — LokEding Institut Teknologi Bangkalan')
@section('page_title', 'Profil Akademik Mahasiswa')
@section('page_subtitle', 'Biodata resmi, kontak, foto profil, dan tautan media sosial publik Anda.')

@section('page_actions')
    <a href="{{ route('mahasiswa.profil.cetak') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-printer me-1"></i>Cetak CV / PDF
    </a>
    <a href="{{ route('profil.publik.nim', $mahasiswa->nim) }}" target="_blank" rel="noopener" class="btn btn-mint btn-sm">
        <i class="bi bi-box-arrow-up-right me-1"></i>Pratinjau Profil Publik
    </a>
@endsection

@section('content')
@php
    $sosmedList = old('sosial_media', $mahasiswa->sosial_media ?? []);
    if (! is_array($sosmedList)) {
        $sosmedList = [];
    }
    $platforms = \App\Models\Mahasiswa::SOSMED_PLATFORMS;
@endphp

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
                        <label class="form-label">NIM <span class="text-secondary fw-normal">(Terkunci BAAK)</span></label>
                        <input type="text" value="{{ $mahasiswa->nim }}" class="form-control font-mono-tabular bg-light" disabled>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-7">
                        <label class="form-label">Program Studi <span class="text-secondary fw-normal">(Terkunci BAAK)</span></label>
                        <input type="text" value="[{{ $mahasiswa->programStudi->kode_prodi }}] {{ $mahasiswa->programStudi->jenjang }} {{ $mahasiswa->programStudi->nama }}"
                               class="form-control bg-light" disabled>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Tahun Angkatan <span class="text-secondary fw-normal">(Terkunci BAAK)</span></label>
                        <input type="text" value="{{ $mahasiswa->angkatan }}" class="form-control font-mono-tabular bg-light" disabled>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="no_hp" class="form-label"><i class="bi bi-telephone me-1"></i>Nomor Telepon / WhatsApp</label>
                        <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $mahasiswa->no_hp) }}"
                               placeholder="Contoh: 081234567890"
                               class="form-control font-mono-tabular @error('no_hp') is-invalid @enderror">
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="tampilkan_no_hp" name="tampilkan_no_hp" value="1"
                                   @checked(old('tampilkan_no_hp', $mahasiswa->tampilkan_no_hp))>
                            <label class="form-check-label small text-secondary" for="tampilkan_no_hp">
                                Tampilkan nomor telepon / WhatsApp di profil publik <span class="text-muted">(Dosen Wali &amp; BAAK selalu dapat melihatnya)</span>
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="slug" class="form-label">Slug URL Profil Publik</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light font-mono-tabular small text-secondary">/profil/</span>
                            <input id="slug" type="text" name="slug" value="{{ old('slug', $mahasiswa->slug) }}" required
                                   class="form-control font-mono-tabular @error('slug') is-invalid @enderror">
                            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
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
                              placeholder="Tuliskan fokus riset, bidang peminatan teknik, dan pencapaian utama selama berkuliah di Institut Teknologi Bangkalan."
                              class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $mahasiswa->bio) }}</textarea>
                    @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Foto Profil + Pratinjau & Hapus Foto --}}
                <div class="mb-4">
                    <label class="form-label">Foto Profil <span class="text-secondary fw-normal">(JPG/PNG/WEBP, maks 4 MB)</span></label>
                    @if ($mahasiswa->fotoUrl())
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 rounded-3 border mb-2" style="background: var(--bg-canvas);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="lok-avatar" style="width: 52px; height: 52px;">
                                    <img src="{{ $mahasiswa->fotoUrl() }}" alt="{{ $mahasiswa->user->name }}">
                                </div>
                                <div>
                                    <div class="small fw-semibold" style="color: var(--itb-midnight);">Foto profil aktif terpasang</div>
                                    <div class="small text-secondary">Unggah gambar baru di bawah untuk mengganti, atau centang hapus.</div>
                                </div>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="hapus_foto" id="hapus_foto" value="1">
                                <label class="form-check-label small text-danger fw-semibold" for="hapus_foto">
                                    Hapus foto saat ini
                                </label>
                            </div>
                        </div>
                    @endif
                    <div class="lok-dropzone" data-dropzone>
                        <input type="file" name="foto_profil" accept=".jpg,.jpeg,.png,.webp" class="d-none">
                        <i class="bi bi-person-bounding-box fs-3 d-block mb-1" style="color: var(--itb-cerulean);"></i>
                        <div class="small fw-semibold" style="color: var(--itb-midnight);">Klik atau seret foto profil ke area ini</div>
                        <div class="small text-secondary">Disarankan rasio 1:1 agar tampil rapi pada kartu profil publik &amp; sidebar</div>
                        <div data-dropzone-preview></div>
                    </div>
                    @error('foto_profil')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                {{-- Tautan Utama (GitHub, LinkedIn, Website) --}}
                <h3 class="h6 fw-bold mb-3 pt-3 border-top" style="color: var(--itb-midnight);">Tautan Utama &amp; Media Sosial (http/https)</h3>
                <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="tautan_github" class="form-label"><i class="bi bi-github me-1"></i>GitHub</label>
                            <input id="tautan_github" type="url" name="tautan_github" value="{{ old('tautan_github', $mahasiswa->tautan_github) }}"
                                   placeholder="https://github.com/username"
                                   data-primary-domains="github.com" data-primary-label="GitHub"
                                   class="form-control @error('tautan_github') is-invalid @enderror">
                            <div class="invalid-feedback" data-client-error>@error('tautan_github'){{ $message }}@enderror</div>
                        </div>
                        <div class="col-md-4">
                            <label for="tautan_linkedin" class="form-label"><i class="bi bi-linkedin me-1"></i>LinkedIn</label>
                            <input id="tautan_linkedin" type="url" name="tautan_linkedin" value="{{ old('tautan_linkedin', $mahasiswa->tautan_linkedin) }}"
                                   placeholder="https://linkedin.com/in/username"
                                   data-primary-domains="linkedin.com,lnkd.in" data-primary-label="LinkedIn"
                                   class="form-control @error('tautan_linkedin') is-invalid @enderror">
                            <div class="invalid-feedback" data-client-error>@error('tautan_linkedin'){{ $message }}@enderror</div>
                        </div>
                    <div class="col-md-4">
                        <label for="tautan_website" class="form-label"><i class="bi bi-globe me-1"></i>Website Pribadi</label>
                        <input id="tautan_website" type="url" name="tautan_website" value="{{ old('tautan_website', $mahasiswa->tautan_website) }}"
                               placeholder="https://domainanda.id"
                               class="form-control @error('tautan_website') is-invalid @enderror">
                        @error('tautan_website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- Repeater Dinamis Media Sosial Lainnya --}}
                <div class="p-3 rounded-3 border mb-4" style="background: var(--bg-canvas);">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div>
                            <div class="small fw-bold" style="color: var(--itb-midnight);">Media Sosial Tambahan</div>
                            <div class="small text-secondary">Tambahkan Instagram, X/Twitter, TikTok, YouTube, Dribbble, Behance, Medium, dll. (maks. 8 tautan).</div>
                        </div>
                        <button type="button" id="addSosmedBtn" class="btn btn-mint btn-sm">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Sosmed
                        </button>
                    </div>

                    <div id="sosmedContainer" class="d-flex flex-column gap-2">
                        @foreach ($sosmedList as $idx => $sm)
                            @php
                                $selectedKey = $sm['platform'] ?? 'instagram';
                                $selectedMeta = $platforms[$selectedKey] ?? $platforms['lainnya'];
                            @endphp
                            <div class="row g-2 align-items-start sosmed-row bg-white p-2 rounded border mx-0">
                                <div class="col-md-3">
                                    <select name="sosial_media[{{ $idx }}][platform]" class="form-select form-select-sm sosmed-platform-select">
                                        @foreach ($platforms as $key => $meta)
                                            <option value="{{ $key }}" @selected($selectedKey === $key)>{{ $meta['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="sosial_media[{{ $idx }}][label]" value="{{ $sm['label'] ?? '' }}"
                                           placeholder="Label (opsional)" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-5">
                                    <input type="url" name="sosial_media[{{ $idx }}][url]" value="{{ $sm['url'] ?? '' }}"
                                           placeholder="{{ $selectedMeta['placeholder'] }}"
                                           class="form-control form-control-sm sosmed-url-input @error("sosial_media.{$idx}.url") is-invalid @enderror">
                                    <div class="invalid-feedback" data-sosmed-error>@error("sosial_media.{$idx}.url"){{ $message }}@enderror</div>
                                </div>
                                <div class="col-md-1 d-grid">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-sosmed-btn" title="Hapus baris">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div id="sosmedEmptyHint" class="small text-secondary text-center py-2 {{ count($sosmedList) > 0 ? 'd-none' : '' }}">
                        Belum ada media sosial tambahan. Klik <strong>+ Tambah Sosmed</strong> untuk menambahkan Instagram, YouTube, Dribbble, atau lainnya.
                    </div>
                    @error('sosial_media')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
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
                <div class="small mt-1" style="color: rgba(208, 235, 226, 0.78); font-size: 0.74rem;">{{ $mahasiswa->user->email }}</div>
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
                    <button type="button" class="btn btn-mint btn-sm w-100 mb-2"
                            data-copy-text="{{ route('profil.publik.nim', $mahasiswa->nim) }}"
                            data-copy-label="URL profil publik disalin.">
                        <i class="bi bi-clipboard me-1"></i>Salin Tautan Profil
                    </button>
                    <a href="{{ route('mahasiswa.profil.cetak') }}" class="btn btn-outline-slate btn-sm w-100">
                        <i class="bi bi-printer me-1"></i>Cetak CV / Portofolio PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('sosmedContainer');
    const addBtn = document.getElementById('addSosmedBtn');
    const emptyHint = document.getElementById('sosmedEmptyHint');
    const form = container?.closest('form');
    if (!container || !addBtn || !form) return;

    const platforms = @json($platforms);
    let nextIndex = container.querySelectorAll('.sosmed-row').length;

    const hostMatchesDomains = (rawUrl, allowedDomains) => {
        if (!allowedDomains || allowedDomains.length === 0) return true;
        try {
            const parsed = new URL(rawUrl.trim());
            if (parsed.protocol !== 'http:' && parsed.protocol !== 'https:') return false;
            const host = parsed.hostname.toLowerCase().replace(/\.$/, '');
            return allowedDomains.some((d) => {
                const domain = d.toLowerCase();
                return host === domain || host.endsWith('.' + domain);
            });
        } catch {
            return false;
        }
    };

    const setFieldError = (input, errorEl, message) => {
        if (message) {
            input.classList.add('is-invalid');
            if (errorEl) errorEl.textContent = message;
            return false;
        }
        input.classList.remove('is-invalid');
        if (errorEl) errorEl.textContent = '';
        return true;
    };

    const validatePrimaryInput = (input) => {
        const val = input.value.trim();
        const errorEl = input.parentElement?.querySelector('[data-client-error]');
        if (val === '') return setFieldError(input, errorEl, '');
        const domains = (input.dataset.primaryDomains || '').split(',').filter(Boolean);
        const label = input.dataset.primaryLabel || 'Platform';
        if (!hostMatchesDomains(val, domains)) {
            return setFieldError(input, errorEl, `Tautan ${label} harus berasal dari domain resmi: ${domains.join(', ')}.`);
        }
        return setFieldError(input, errorEl, '');
    };

    const validateSosmedRow = (row) => {
        const select = row.querySelector('.sosmed-platform-select');
        const urlInput = row.querySelector('.sosmed-url-input');
        const errorEl = row.querySelector('[data-sosmed-error]');
        if (!select || !urlInput) return true;

        const meta = platforms[select.value] || platforms.lainnya;
        urlInput.placeholder = meta.placeholder || 'https://...';

        const val = urlInput.value.trim();
        if (val === '') return setFieldError(urlInput, errorEl, '');

        if (!hostMatchesDomains(val, meta.domains || [])) {
            const list = (meta.domains || []).join(', ');
            return setFieldError(
                urlInput,
                errorEl,
                `Tautan tidak sesuai dengan platform ${meta.label}. Gunakan domain resmi: ${list}.`
            );
        }
        return setFieldError(urlInput, errorEl, '');
    };

    const syncHint = () => {
        if (emptyHint) {
            emptyHint.classList.toggle('d-none', container.querySelectorAll('.sosmed-row').length > 0);
        }
    };

    const buildOptions = () => Object.entries(platforms)
        .map(([k, v]) => `<option value="${k}">${window.LokEding.esc(v.label)}</option>`)
        .join('');

    form.querySelectorAll('[data-primary-domains]').forEach((input) => {
        input.addEventListener('input', () => validatePrimaryInput(input));
        input.addEventListener('blur', () => validatePrimaryInput(input));
    });

    container.addEventListener('change', (e) => {
        if (e.target.classList.contains('sosmed-platform-select')) {
            const row = e.target.closest('.sosmed-row');
            if (row) validateSosmedRow(row);
        }
    });

    container.addEventListener('input', (e) => {
        if (e.target.classList.contains('sosmed-url-input')) {
            const row = e.target.closest('.sosmed-row');
            if (row) validateSosmedRow(row);
        }
    });

    addBtn.addEventListener('click', () => {
        if (container.querySelectorAll('.sosmed-row').length >= 8) {
            window.LokEding.showToast('Maksimal 8 media sosial tambahan.', 'error');
            return;
        }
        const i = nextIndex++;
        const firstMeta = platforms.instagram || Object.values(platforms)[0];
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-start sosmed-row bg-white p-2 rounded border mx-0';
        row.innerHTML = `
            <div class="col-md-3">
                <select name="sosial_media[${i}][platform]" class="form-select form-select-sm sosmed-platform-select">${buildOptions()}</select>
            </div>
            <div class="col-md-3">
                <input type="text" name="sosial_media[${i}][label]" placeholder="Label (opsional)" class="form-control form-control-sm">
            </div>
            <div class="col-md-5">
                <input type="url" name="sosial_media[${i}][url]" placeholder="${window.LokEding.esc(firstMeta.placeholder)}" class="form-control form-control-sm sosmed-url-input">
                <div class="invalid-feedback" data-sosmed-error></div>
            </div>
            <div class="col-md-1 d-grid">
                <button type="button" class="btn btn-outline-danger btn-sm remove-sosmed-btn" title="Hapus baris">
                    <i class="bi bi-trash"></i>
                </button>
            </div>`;
        container.appendChild(row);
        syncHint();
    });

    container.addEventListener('click', (e) => {
        const rm = e.target.closest('.remove-sosmed-btn');
        if (!rm) return;
        rm.closest('.sosmed-row')?.remove();
        syncHint();
    });

    // Capture-phase guard agar form tidak terkirim & tombol tidak terkunci bila ada tautan tidak cocok platform
    form.addEventListener('submit', (e) => {
        let firstInvalid = null;

        form.querySelectorAll('[data-primary-domains]').forEach((input) => {
            if (!validatePrimaryInput(input) && !firstInvalid) {
                firstInvalid = input;
            }
        });

        container.querySelectorAll('.sosmed-row').forEach((row) => {
            if (!validateSosmedRow(row) && !firstInvalid) {
                firstInvalid = row.querySelector('.sosmed-url-input');
            }
        });

        if (firstInvalid) {
            e.preventDefault();
            firstInvalid.focus();
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            window.LokEding.showToast('Pastikan setiap tautan media sosial sesuai dengan platform yang dipilih.', 'error');
        }
    }, true);
});
</script>
@endpush
