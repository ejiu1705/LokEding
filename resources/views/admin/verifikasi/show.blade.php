@extends('layouts.dashboard')

@section('title', 'Periksa Sertifikat — Admin LokEding ITB')
@section('page_title', 'Pemeriksaan & Keputusan Verifikasi')
@section('page_subtitle', $sertifikat->mahasiswa->user->name . ' (' . $sertifikat->mahasiswa->nim . ') · ' . $sertifikat->nomor_sertifikat)

@section('page_actions')
    @if ($antreanBerikutnya)
        <a href="{{ route('admin.verifikasi.show', $antreanBerikutnya) }}" class="btn btn-mint btn-sm">
            Antrean Berikutnya <i class="bi bi-arrow-right ms-1"></i>
        </a>
    @endif
    <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Antrean
    </a>
@endsection

@section('content')
<div class="row g-4">
    {{-- Kolom Kiri: Pratinjau Berkas Dokumen --}}
    <div class="col-lg-7">
        <div class="lok-card overflow-hidden mb-4" data-reveal>
            <div class="lok-card-header">
                <span class="fw-bold small" style="color: var(--itb-midnight);">
                    <i class="bi bi-file-earmark-medical me-1"></i>Dokumen Sertifikat Terunggah
                </span>
                <div class="d-flex gap-2">
                    @if ($sertifikat->tautan_kredensial)
                        <a href="{{ $sertifikat->tautan_kredensial }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-slate btn-sm">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Cek Kredensial
                        </a>
                    @endif
                    @if ($sertifikat->fileUrl())
                        <a href="{{ $sertifikat->downloadUrl() }}" class="btn btn-mint btn-sm" download>
                            <i class="bi bi-download me-1"></i>Unduh Berkas
                        </a>
                    @endif
                </div>
            </div>
            <div class="p-3" style="background: var(--bg-canvas);">
                @if (! $sertifikat->fileUrl())
                    <div class="p-5 text-center text-secondary small">
                        <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>Tidak ada berkas terlampir pada sertifikat ini.
                    </div>
                @elseif ($sertifikat->isPdf())
                    <div data-pdf-viewer
                         data-pdf-url="{{ $sertifikat->fileUrl() }}"
                         data-pdf-title="{{ $sertifikat->judul }}">
                        <div class="p-5 text-center text-secondary small">Memuat pratinjau dokumen PDF...</div>
                    </div>
                @else
                    <img src="{{ $sertifikat->fileUrl() }}" alt="{{ $sertifikat->judul }}"
                         class="img-fluid rounded border d-block mx-auto" style="max-height: 520px;">
                @endif
            </div>
        </div>

        {{-- Riwayat Audit Verifikasi --}}
        <div class="lok-card p-4" data-reveal data-reveal-delay="120">
            <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Riwayat Log Verifikasi</h2>
            @if ($sertifikat->verifikasis->isEmpty())
                <div class="small text-secondary">Belum pernah diperiksa sebelumnya.</div>
            @else
                <div class="lok-timeline">
                    @foreach ($sertifikat->verifikasis as $log)
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <x-status-badge :status="$log->status" />
                                <span class="font-mono-tabular text-secondary" style="font-size: 0.74rem;">
                                    {{ $log->diverifikasi_pada?->translatedFormat('d M Y, H:i') }}
                                </span>
                            </div>
                            <div class="small fw-semibold">{{ $log->admin?->name ?? 'Admin BAAK' }}</div>
                            <div class="small text-secondary">{{ $log->catatan ?: '-' }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Kolom Kanan: Metadata + Formulir Keputusan Verifikasi --}}
    <div class="col-lg-5">
        <div class="lok-card p-4 mb-4" data-reveal data-reveal-delay="80">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="lok-badge lok-badge-prodi">{{ $sertifikat->kategori->nama }}</span>
                <x-status-badge :status="$sertifikat->status_verifikasi" />
            </div>

            <h2 class="h5 fw-bold mb-1" style="color: var(--itb-midnight);">{{ $sertifikat->judul }}</h2>
            <div class="small text-secondary mb-3">{{ $sertifikat->penyelenggara }}</div>

            {{-- Kotak Sorotan Khusus Nomor Sertifikat + Tombol Salin untuk Validasi Eksternal --}}
            <div class="p-3 rounded-3 mb-3 d-flex align-items-center justify-content-between gap-2"
                 style="background: var(--itb-mint-soft); border: 1px solid var(--itb-cerulean);">
                <div class="min-w-0">
                    <div class="font-mono-tabular text-uppercase fw-semibold" style="font-size: 0.66rem; color: var(--itb-slate); letter-spacing: 0.08em;">
                        Nomor Sertifikat (Wajib Cocok dengan Berkas)
                    </div>
                    <div class="font-mono-tabular fw-bold text-break" style="font-size: 1rem; color: var(--itb-midnight);">
                        {{ $sertifikat->nomor_sertifikat }}
                    </div>
                </div>
                <button type="button" class="btn btn-mint btn-sm flex-shrink-0"
                        data-copy-text="{{ $sertifikat->nomor_sertifikat }}"
                        data-copy-label="Nomor sertifikat {{ $sertifikat->nomor_sertifikat }} disalin.">
                    <i class="bi bi-clipboard me-1"></i>Salin
                </button>
            </div>

            <dl class="row small mb-0 g-2 border-top pt-3">
                <dt class="col-5 text-secondary">Pemilik</dt>
                <dd class="col-7 fw-semibold mb-0">{{ $sertifikat->mahasiswa->user->name }}</dd>

                <dt class="col-5 text-secondary">NIM / Prodi</dt>
                <dd class="col-7 font-mono-tabular mb-0">{{ $sertifikat->mahasiswa->nim }} · {{ $sertifikat->mahasiswa->programStudi->kode_prodi }}</dd>

                <dt class="col-5 text-secondary">Dosen Wali</dt>
                <dd class="col-7 mb-0">{{ $sertifikat->mahasiswa->dosen?->user?->name ?? '-' }}</dd>

                <dt class="col-5 text-secondary">Nomor Sertifikat</dt>
                <dd class="col-7 font-mono-tabular fw-bold text-break mb-0">{{ $sertifikat->nomor_sertifikat }}</dd>

                <dt class="col-5 text-secondary">Tanggal Terbit</dt>
                <dd class="col-7 font-mono-tabular mb-0">{{ $sertifikat->tanggal_terbit?->translatedFormat('d F Y') }}</dd>

                <dt class="col-5 text-secondary">Masa Berlaku</dt>
                <dd class="col-7 font-mono-tabular mb-0">
                    @if ($sertifikat->tanggal_kedaluwarsa)
                        {{ $sertifikat->tanggal_kedaluwarsa->translatedFormat('d F Y') }}
                        @if ($sertifikat->isKedaluwarsa())
                            <span class="lok-badge lok-badge-ditolak ms-1" style="font-size: 0.68rem;">Kedaluwarsa</span>
                        @else
                            <span class="lok-badge lok-badge-disetujui ms-1" style="font-size: 0.68rem;">Aktif</span>
                        @endif
                    @else
                        Seumur hidup
                    @endif
                </dd>
            </dl>
        </div>

        <div class="lok-card p-4" data-reveal data-reveal-delay="140">
            <h3 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">Keputusan Verifikator BAAK</h3>
            <p class="small text-secondary mb-3">
                Sertifikat berstatus <strong>Disetujui</strong> akan langsung tampil di halaman profil publik mahasiswa.
            </p>

            <form method="POST" action="{{ route('admin.verifikasi.proses', $sertifikat) }}" data-submit-loading>
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Keputusan</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="status" id="stDisetujui" value="disetujui"
                                   @checked(old('status', 'disetujui') === 'disetujui')>
                            <label class="btn btn-outline-success w-100 py-2 small" for="stDisetujui">
                                <i class="bi bi-patch-check-fill me-1"></i>Setujui
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="status" id="stDitolak" value="ditolak"
                                   @checked(old('status') === 'ditolak')>
                            <label class="btn btn-outline-danger w-100 py-2 small" for="stDitolak">
                                <i class="bi bi-x-octagon-fill me-1"></i>Tolak
                            </label>
                        </div>
                    </div>
                    @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-2">
                    <label for="catatan" class="form-label">Catatan Verifikasi <span class="text-secondary fw-normal">(Wajib jika ditolak)</span></label>
                    <textarea id="catatan" name="catatan" rows="4"
                              placeholder="Tuliskan hasil pemeriksaan nomor dokumen atau alasan penolakan..."
                              class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan') }}</textarea>
                    @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex flex-wrap gap-1 mb-4">
                    <button type="button" class="lok-filter-pill py-1 px-2" style="font-size: 0.72rem;"
                            onclick="document.getElementById('catatan').value='Dokumen sah, nomor registrasi cocok, dan identitas mahasiswa sesuai.'; document.getElementById('stDisetujui').checked=true;">
                        + Catatan Sah
                    </button>
                    <button type="button" class="lok-filter-pill py-1 px-2" style="font-size: 0.72rem;"
                            onclick="document.getElementById('catatan').value='Berkas sertifikat kurang terbaca atau terpotong. Mohon unggah ulang dalam format PDF yang jelas.'; document.getElementById('stDitolak').checked=true;">
                        + Berkas Tidak Jelas
                    </button>
                    <button type="button" class="lok-filter-pill py-1 px-2" style="font-size: 0.72rem;"
                            onclick="document.getElementById('catatan').value='Nomor sertifikat atau tanggal terbit tidak cocok dengan dokumen yang dilampirkan.'; document.getElementById('stDitolak').checked=true;">
                        + Metadata Tidak Cocok
                    </button>
                </div>

                @if ($antreanBerikutnya)
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="lanjut_berikutnya" id="lanjut_berikutnya" value="1" checked>
                        <label class="form-check-label small text-secondary" for="lanjut_berikutnya">
                            Otomatis lanjut ke antrean berikutnya (<span class="font-mono-tabular">{{ $antreanBerikutnya->nomor_sertifikat }}</span>)
                        </label>
                    </div>
                @endif

                <button type="submit" class="btn btn-primary w-100 py-2" data-loading-text="Menyimpan keputusan...">
                    <i class="bi bi-shield-check me-1"></i>Simpan Keputusan Verifikasi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
