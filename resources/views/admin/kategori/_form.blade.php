<div class="mb-3">
    <label for="nama" class="form-label">Nama Kategori</label>
    <input id="nama" type="text" name="nama" value="{{ old('nama', $kategori->nama ?? '') }}" required
           placeholder="Contoh: Sertifikasi Profesi"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="slug" class="form-label">Kode Tautan <span class="text-secondary fw-normal">(Otomatis dibuat bila kosong)</span></label>
    <input id="slug" type="text" name="slug" value="{{ old('slug', $kategori->slug ?? '') }}"
           placeholder="sertifikasi-profesi"
           class="form-control font-mono-tabular @error('slug') is-invalid @enderror">
    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="deskripsi" class="form-label">Deskripsi Kategori</label>
    <textarea id="deskripsi" name="deskripsi" rows="3"
              placeholder="Jelaskan cakupan sertifikat yang termasuk dalam kategori ini."
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
