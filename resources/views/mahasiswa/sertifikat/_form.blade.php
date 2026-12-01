<div class="row g-3 mb-3">
    <div class="col-md-8">
        <label for="judul" class="form-label">Judul Sertifikat</label>
        <input id="judul" type="text" name="judul" value="{{ old('judul', $sertifikat->judul ?? '') }}" required
               placeholder="Contoh: Junior Web Developer — Sertifikasi BNSP"
               class="form-control @error('judul') is-invalid @enderror">
        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="kategori_id" class="form-label">Kategori Sertifikat</label>
        <select id="kategori_id" name="kategori_id" required class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoris as $kat)
                <option value="{{ $kat->id }}" @selected(old('kategori_id', $sertifikat->kategori_id ?? '') == $kat->id)>
                    {{ $kat->nama }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="penyelenggara" class="form-label">Lembaga Penyelenggara</label>
        <input id="penyelenggara" type="text" name="penyelenggara" value="{{ old('penyelenggara', $sertifikat->penyelenggara ?? '') }}" required
               placeholder="Contoh: LSP Teknologi Digital Indonesia / BPTI"
               class="form-control @error('penyelenggara') is-invalid @enderror">
        @error('penyelenggara')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="nomor_sertifikat" class="form-label">Nomor Sertifikat (Unik)</label>
        <input id="nomor_sertifikat" type="text" name="nomor_sertifikat" value="{{ old('nomor_sertifikat', $sertifikat->nomor_sertifikat ?? '') }}" required
               placeholder="Contoh: BNSP-JWD-2026-00912"
               class="form-control font-mono-tabular @error('nomor_sertifikat') is-invalid @enderror">
        @error('nomor_sertifikat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="tanggal_terbit" class="form-label">Tanggal Terbit</label>
        <input id="tanggal_terbit" type="date" name="tanggal_terbit"
               value="{{ old('tanggal_terbit', isset($sertifikat) ? $sertifikat->tanggal_terbit?->format('Y-m-d') : '') }}" required
               class="form-control font-mono-tabular @error('tanggal_terbit') is-invalid @enderror">
        @error('tanggal_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="tanggal_kedaluwarsa" class="form-label">Tanggal Kedaluwarsa <span class="text-secondary fw-normal">(Opsional)</span></label>
        <input id="tanggal_kedaluwarsa" type="date" name="tanggal_kedaluwarsa"
               value="{{ old('tanggal_kedaluwarsa', isset($sertifikat) ? $sertifikat->tanggal_kedaluwarsa?->format('Y-m-d') : '') }}"
               class="form-control font-mono-tabular @error('tanggal_kedaluwarsa') is-invalid @enderror">
        @error('tanggal_kedaluwarsa')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="tautan_kredensial" class="form-label">Tautan Kredensial <span class="text-secondary fw-normal">(Opsional)</span></label>
        <input id="tautan_kredensial" type="url" name="tautan_kredensial"
               value="{{ old('tautan_kredensial', $sertifikat->tautan_kredensial ?? '') }}"
               placeholder="https://verifikasi.lembaga.id/..."
               class="form-control @error('tautan_kredensial') is-invalid @enderror">
        @error('tautan_kredensial')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4">
    <label class="form-label">
        Berkas Sertifikat (PDF, JPG, PNG — Maks. 4 MB)
        @if (! isset($sertifikat))
            <span class="text-danger">*</span>
        @else
            <span class="text-secondary fw-normal">(Kosongkan jika tidak mengganti berkas)</span>
        @endif
    </label>
    <div class="lok-dropzone" data-dropzone>
        <input type="file" name="file_sertifikat" accept=".pdf,.jpg,.jpeg,.png" class="d-none" data-required-file="{{ isset($sertifikat) ? '0' : '1' }}">
        <i class="bi bi-cloud-arrow-up fs-2 d-block mb-1" style="color: var(--itb-cerulean);"></i>
        <div class="small fw-semibold" style="color: var(--itb-midnight);">Klik atau seret berkas sertifikat ke sini</div>
        <div class="small text-secondary">Nama berkas akan diacak otomatis demi keamanan penyimpanan (Storage)</div>
        <div data-dropzone-preview></div>
    </div>
    @if (isset($sertifikat) && $sertifikat->fileUrl())
        <div class="mt-2 small text-secondary d-flex flex-wrap align-items-center gap-2">
            <span><i class="bi bi-paperclip me-1"></i>Berkas tersimpan saat ini:</span>
            <button type="button" class="btn btn-link btn-sm p-0 fw-semibold text-decoration-none"
                    data-cert-preview
                    data-cert-title="{{ $sertifikat->judul }}"
                    data-cert-issuer="{{ $sertifikat->penyelenggara }}"
                    data-cert-number="{{ $sertifikat->nomor_sertifikat }}"
                    data-cert-date="{{ $sertifikat->tanggal_terbit?->translatedFormat('d M Y') ?? '-' }}"
                    data-cert-url="{{ $sertifikat->fileUrl() }}"
                    data-cert-pdf="{{ $sertifikat->isPdf() ? '1' : '0' }}"
                    data-cert-cred="{{ $sertifikat->tautan_kredensial ?? '' }}">
                <i class="bi bi-eye me-1"></i>Pratinjau Dokumen
            </button>
            <span class="text-secondary">·</span>
            <a href="{{ $sertifikat->downloadUrl() }}" class="fw-semibold text-decoration-none" download>
                <i class="bi bi-download me-1"></i>Unduh
            </a>
        </div>
    @endif
    @error('file_sertifikat')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>
