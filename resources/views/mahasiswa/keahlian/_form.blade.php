<div class="mb-3">
    <label for="nama_keahlian" class="form-label">Nama Keahlian</label>
    <input id="nama_keahlian" type="text" name="nama_keahlian" value="{{ old('nama_keahlian', $keahlian->nama_keahlian ?? '') }}" required
           placeholder="Contoh: Pemrograman Web, Basis Data, Jaringan, UI/UX"
           class="form-control @error('nama_keahlian') is-invalid @enderror">
    @error('nama_keahlian')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="tingkat" class="form-label">Tingkat Kemahiran</label>
    <select id="tingkat" name="tingkat" required class="form-select @error('tingkat') is-invalid @enderror">
        @foreach (\App\Models\Keahlian::TINGKAT_LIST as $lvl)
            <option value="{{ $lvl }}" @selected(old('tingkat', $keahlian->tingkat ?? 'Menengah') === $lvl)>
                {{ $lvl }}
            </option>
        @endforeach
    </select>
    @error('tingkat')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
