@php
    $selectedRole = old('role', isset($pengguna) ? ($pengguna->getRoleNames()->first() ?? 'mahasiswa') : 'mahasiswa');
@endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name', $pengguna->name ?? '') }}" required
               class="form-control @error('name') is-invalid @enderror">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email Kampus</label>
        <input id="email" type="email" name="email" value="{{ old('email', $pengguna->email ?? '') }}" required
               placeholder="250411100101@campus.itb.ac.id"
               class="form-control @error('email') is-invalid @enderror">
        <div class="form-text small">Format mahasiswa: <code>NIM@campus.itb.ac.id</code> (terisi otomatis saat NIM diketik pada akun baru).</div>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="roleSelect" class="form-label">Peran (RBAC Spatie)</label>
        <select id="roleSelect" name="role" required class="form-select @error('role') is-invalid @enderror">
            <option value="mahasiswa" @selected($selectedRole === 'mahasiswa')>Mahasiswa</option>
            <option value="dosen" @selected($selectedRole === 'dosen')>Dosen Pembimbing</option>
            <option value="admin" @selected($selectedRole === 'admin')>Admin Kampus (BAAK)</option>
        </select>
        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="password" class="form-label">
            Kata Sandi
            @if (isset($pengguna))
                <span class="text-secondary fw-normal">(Kosongkan jika tetap)</span>
            @endif
        </label>
        <input id="password" type="password" name="password" @required(! isset($pengguna))
               placeholder="Minimal 8 karakter" class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div id="prodiFieldWrap" class="mb-3">
    <label for="program_studi_id" class="form-label">Program Studi</label>
    <select id="program_studi_id" name="program_studi_id" class="form-select @error('program_studi_id') is-invalid @enderror">
        <option value="">-- Pilih Program Studi --</option>
        @foreach ($programStudis as $prodi)
            @php
                $curProdi = old('program_studi_id', $pengguna->mahasiswa->program_studi_id ?? $pengguna->dosen->program_studi_id ?? '');
            @endphp
            <option value="{{ $prodi->id }}" @selected((string) $curProdi === (string) $prodi->id)>
                [{{ $prodi->kode_prodi }}] {{ $prodi->nama }}
            </option>
        @endforeach
    </select>
    @error('program_studi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

{{-- Bidang Khusus Mahasiswa --}}
<div id="mahasiswaFields" class="p-3 rounded-3 border mb-4" style="background: var(--bg-canvas);">
    <div class="small fw-bold mb-2" style="color: var(--itb-slate);">Data Akademik &amp; Perwalian Mahasiswa</div>
    <div class="row g-3">
        <div class="col-md-4">
            <label for="nim" class="form-label">NIM</label>
            <input id="nim" type="text" name="nim" value="{{ old('nim', $pengguna->mahasiswa->nim ?? '') }}"
                   class="form-control font-mono-tabular @error('nim') is-invalid @enderror">
            @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3">
            <label for="angkatan" class="form-label">Angkatan</label>
            <input id="angkatan" type="number" name="angkatan" value="{{ old('angkatan', $pengguna->mahasiswa->angkatan ?? date('Y')) }}"
                   class="form-control font-mono-tabular @error('angkatan') is-invalid @enderror">
            @error('angkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-5">
            <label for="dosen_id" class="form-label">Dosen Pembimbing</label>
            <select id="dosen_id" name="dosen_id" class="form-select @error('dosen_id') is-invalid @enderror">
                <option value="">-- Belum Ditetapkan --</option>
                @foreach ($dosens as $dsn)
                    <option value="{{ $dsn->id }}" @selected((string) old('dosen_id', $pengguna->mahasiswa->dosen_id ?? '') === (string) $dsn->id)>
                        {{ $dsn->user->name }} ({{ $dsn->programStudi->kode_prodi }})
                    </option>
                @endforeach
            </select>
            @error('dosen_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

{{-- Bidang Khusus Dosen --}}
<div id="dosenFields" class="p-3 rounded-3 border mb-4" style="background: var(--bg-canvas);">
    <div class="small fw-bold mb-2" style="color: var(--itb-slate);">Data Kepegawaian Dosen Pembimbing</div>
    <div class="row g-3">
        <div class="col-md-4">
            <label for="nidn" class="form-label">NIDN</label>
            <input id="nidn" type="text" name="nidn" value="{{ old('nidn', $pengguna->dosen->nidn ?? '') }}"
                   class="form-control font-mono-tabular @error('nidn') is-invalid @enderror">
            @error('nidn')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label for="jabatan" class="form-label">Jabatan Fungsional</label>
            <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $pengguna->dosen->jabatan ?? 'Lektor') }}"
                   class="form-control @error('jabatan') is-invalid @enderror">
        </div>
        <div class="col-md-4">
            <label for="no_hp" class="form-label">No. HP / WA</label>
            <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $pengguna->dosen->no_hp ?? '') }}"
                   class="form-control font-mono-tabular @error('no_hp') is-invalid @enderror">
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('roleSelect');
    const mhsWrap = document.getElementById('mahasiswaFields');
    const dsnWrap = document.getElementById('dosenFields');
    const prodiWrap = document.getElementById('prodiFieldWrap');
    const nimInput = document.getElementById('nim');
    const emailInput = document.getElementById('email');
    const isCreate = {{ isset($pengguna) ? 'false' : 'true' }};

    const sync = () => {
        const val = select.value;
        mhsWrap.classList.toggle('d-none', val !== 'mahasiswa');
        dsnWrap.classList.toggle('d-none', val !== 'dosen');
        prodiWrap.classList.toggle('d-none', val === 'admin');
    };
    select.addEventListener('change', sync);
    sync();

    if (isCreate && nimInput && emailInput) {
        nimInput.addEventListener('input', () => {
            if (select.value !== 'mahasiswa') return;
            const cleanNim = nimInput.value.replace(/\s+/g, '');
            if (cleanNim && (emailInput.value === '' || emailInput.dataset.autoFilled === '1')) {
                emailInput.value = `${cleanNim}@campus.itb.ac.id`;
                emailInput.dataset.autoFilled = '1';
            }
        });
        emailInput.addEventListener('input', () => {
            emailInput.dataset.autoFilled = '0';
        });
    }
});
</script>
@endpush
