<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="kode_prodi" class="form-label">Kode Prodi</label>
        <input id="kode_prodi" type="text" name="kode_prodi" value="{{ old('kode_prodi', $prodi->kode_prodi ?? '') }}" required
               placeholder="Contoh: TIF" class="form-control font-mono-tabular @error('kode_prodi') is-invalid @enderror">
        @error('kode_prodi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label for="nama" class="form-label">Nama Program Studi</label>
        <input id="nama" type="text" name="nama" value="{{ old('nama', $prodi->nama ?? '') }}" required
               placeholder="Contoh: Teknik Informatika" class="form-control @error('nama') is-invalid @enderror">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-8">
        <label for="fakultas" class="form-label">Fakultas</label>
        <input id="fakultas" type="text" name="fakultas" value="{{ old('fakultas', $prodi->fakultas ?? 'Fakultas Teknik & Informatika') }}" required
               class="form-control @error('fakultas') is-invalid @enderror">
        @error('fakultas')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="jenjang" class="form-label">Jenjang</label>
        <select id="jenjang" name="jenjang" class="form-select @error('jenjang') is-invalid @enderror">
            @foreach (['S1', 'D4', 'D3', 'S2'] as $j)
                <option value="{{ $j }}" @selected(old('jenjang', $prodi->jenjang ?? 'S1') === $j)>{{ $j }}</option>
            @endforeach
        </select>
        @error('jenjang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
