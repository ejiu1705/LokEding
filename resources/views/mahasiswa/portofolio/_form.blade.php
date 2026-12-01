<div class="row g-3 mb-3">
    <div class="col-md-9">
        <label for="judul" class="form-label">Judul Karya / Proyek</label>
        <input id="judul" type="text" name="judul" value="{{ old('judul', $portofolio->judul ?? '') }}" required
               placeholder="Contoh: SiKapal Madura — Portal Jadwal Pelabuhan Kamal"
               class="form-control @error('judul') is-invalid @enderror">
        @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="tahun" class="form-label">Tahun</label>
        <input id="tahun" type="number" name="tahun" value="{{ old('tahun', $portofolio->tahun ?? date('Y')) }}"
               min="2018" max="{{ date('Y') + 1 }}" required
               class="form-control font-mono-tabular @error('tahun') is-invalid @enderror">
        @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi Karya &amp; Dampak</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" required
              placeholder="Jelaskan masalah yang diselesaikan, peran Anda, dan hasil konkret yang dicapai."
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $portofolio->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="teknologi" class="form-label">Teknologi / Perangkat yang Dipakai <span class="text-secondary fw-normal">(Pisahkan dengan koma)</span></label>
    <input id="teknologi" type="text" name="teknologi" value="{{ old('teknologi', $portofolio->teknologi ?? '') }}" required
           placeholder="Laravel 13, MySQL, Bootstrap 5, REST API"
           class="form-control @error('teknologi') is-invalid @enderror">
    @error('teknologi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="tautan_demo" class="form-label">Tautan Demo Langsung <span class="text-secondary fw-normal">(Opsional, http/https)</span></label>
        <input id="tautan_demo" type="url" name="tautan_demo" value="{{ old('tautan_demo', $portofolio->tautan_demo ?? '') }}"
               placeholder="https://demo.campus.itb.ac.id/karya"
               class="form-control @error('tautan_demo') is-invalid @enderror">
        @error('tautan_demo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="tautan_repo" class="form-label">Tautan Repositori Git <span class="text-secondary fw-normal">(Opsional, http/https)</span></label>
        <input id="tautan_repo" type="url" name="tautan_repo" value="{{ old('tautan_repo', $portofolio->tautan_repo ?? '') }}"
               placeholder="https://github.com/username/proyek"
               class="form-control @error('tautan_repo') is-invalid @enderror">
        @error('tautan_repo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4">
    <label class="form-label">Thumbnail Gambar <span class="text-secondary fw-normal">(Opsional, JPG/PNG/WEBP maks. 4 MB)</span></label>
    @if (isset($portofolio) && $portofolio->thumbnailUrl())
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-2 px-3 rounded border mb-2" style="background: var(--bg-canvas);">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ $portofolio->thumbnailUrl() }}" alt="{{ $portofolio->judul }}" class="rounded border" style="width: 56px; height: 40px; object-fit: cover;">
                <span class="small text-secondary">Thumbnail saat ini terpasang</span>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="hapus_thumbnail" id="hapus_thumbnail" value="1">
                <label class="form-check-label small text-danger fw-semibold" for="hapus_thumbnail">Hapus thumbnail</label>
            </div>
        </div>
    @endif
    <div class="lok-dropzone" data-dropzone>
        <input type="file" name="thumbnail_file" accept=".jpg,.jpeg,.png,.webp" class="d-none">
        <i class="bi bi-image fs-3 d-block mb-1" style="color: var(--itb-cerulean);"></i>
        <div class="small fw-semibold" style="color: var(--itb-midnight);">Klik atau seret gambar tangkapan layar karya ke sini</div>
        <div data-dropzone-preview></div>
    </div>
    @error('thumbnail_file')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>
