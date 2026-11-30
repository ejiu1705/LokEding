<div class="row g-3 mb-3">
    <div class="col-md-8">
        <label for="judul_posisi" class="form-label">Judul Posisi / Peran / Pencapaian</label>
        <input id="judul_posisi" type="text" name="judul_posisi" value="{{ old('judul_posisi', $pengalaman->judul_posisi ?? '') }}" required
               placeholder="Contoh: Asisten Praktikum Pemrograman Web Lanjut"
               class="form-control @error('judul_posisi') is-invalid @enderror">
        @error('judul_posisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="jenis" class="form-label">Jenis Pengalaman</label>
        <select id="jenis" name="jenis" required class="form-select @error('jenis') is-invalid @enderror">
            @foreach (\App\Models\Pengalaman::JENIS_LIST as $itemJenis)
                <option value="{{ $itemJenis }}" @selected(old('jenis', $pengalaman->jenis ?? 'Organisasi') === $itemJenis)>
                    {{ $itemJenis }}
                </option>
            @endforeach
        </select>
        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="organisasi" class="form-label">Organisasi / Perusahaan / Laboratorium</label>
    <input id="organisasi" type="text" name="organisasi" value="{{ old('organisasi', $pengalaman->organisasi ?? '') }}" required
           placeholder="Contoh: Laboratorium RPL Institut Teknologi Bangkalan"
           class="form-control @error('organisasi') is-invalid @enderror">
    @error('organisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
        <input id="tanggal_mulai" type="date" name="tanggal_mulai"
               value="{{ old('tanggal_mulai', isset($pengalaman) ? $pengalaman->tanggal_mulai?->format('Y-m-d') : '') }}" required
               class="form-control font-mono-tabular @error('tanggal_mulai') is-invalid @enderror">
        @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="tanggal_selesai" class="form-label">Tanggal Selesai <span class="text-secondary fw-normal">(Kosongkan jika masih berlangsung)</span></label>
        <input id="tanggal_selesai" type="date" name="tanggal_selesai"
               value="{{ old('tanggal_selesai', isset($pengalaman) ? $pengalaman->tanggal_selesai?->format('Y-m-d') : '') }}"
               class="form-control font-mono-tabular @error('tanggal_selesai') is-invalid @enderror">
        @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4">
    <label for="deskripsi" class="form-label">Ringkasan Tanggung Jawab &amp; Capaian</label>
    <textarea id="deskripsi" name="deskripsi" rows="4"
              placeholder="Uraikan kontribusi terukur selama menjalankan peran ini."
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $pengalaman->deskripsi ?? '') }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
