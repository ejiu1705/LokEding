@extends('layouts.public')

@section('title', 'Cek Keaslian Sertifikat — LokEding Institut Teknologi Bangkalan')

@section('content')
<section class="lok-blueprint-surface py-4">
    <div class="container-fluid px-3 px-md-4 py-2" style="max-width: 1320px;">
        <span class="lok-reg-tag mb-2">
            <span class="lok-live-dot"></span>
            <span>VERIFIKASI KEASLIAN DOKUMEN ITB</span>
        </span>
        <h1 class="h2 fw-bold text-white mb-1">Cek Keaslian Nomor Sertifikat</h1>
        <p class="small mb-0" style="color: rgba(208, 235, 226, 0.86); max-width: 660px;">
            Rekruter, panitia beasiswa, atau instansi mitra dapat memeriksa keabsahan nomor sertifikat mahasiswa Institut Teknologi Bangkalan yang telah diverifikasi resmi oleh BAAK.
        </p>
    </div>
</section>

<div class="container-fluid px-3 px-md-4 py-4" style="max-width: 960px;">
    <div class="lok-card p-4 mb-4" data-reveal>
        <form method="GET" action="{{ route('cek.sertifikat') }}" class="row g-2 align-items-end">
            <div class="col-md-9">
                <label for="nomorSertif" class="form-label">Masukkan Nomor Sertifikat Resmi</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-hash"></i></span>
                    <input id="nomorSertif" type="text" name="nomor" value="{{ $nomor }}" required
                           placeholder="Contoh: BNSP-JWD-2025-00841"
                           class="form-control border-start-0 font-mono-tabular">
                </div>
            </div>
            <div class="col-md-3 d-grid">
                <button type="submit" class="btn btn-primary py-2">
                    <i class="bi bi-patch-check me-1"></i>Periksa Nomor
                </button>
            </div>
        </form>

        @if ($contohNomor->isNotEmpty())
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3 small">
                <span class="text-secondary">Contoh nomor terverifikasi:</span>
                @foreach ($contohNomor as $kode)
                    <a href="{{ route('cek.sertifikat', ['nomor' => $kode]) }}" class="lok-badge-tech text-decoration-none">
                        {{ $kode }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    @if ($nomor !== '')
        @if ($hasil)
            <div class="lok-card overflow-hidden" data-reveal>
                <div class="p-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2"
                     style="background: var(--status-approved-bg); border-bottom: 1px solid rgba(21, 128, 61, 0.22);">
                    <div class="d-flex align-items-center gap-2 fw-bold" style="color: var(--status-approved);">
                        <i class="bi bi-patch-check-fill fs-5"></i>
                        <span>Sertifikat Sah &amp; Terdaftar di Repositori BAAK ITB</span>
                    </div>
                    @if ($hasil->isKedaluwarsa())
                        <span class="lok-badge lok-badge-ditolak">Masa Berlaku Kedaluwarsa</span>
                    @else
                        <span class="lok-badge lok-badge-disetujui">Masa Berlaku Aktif</span>
                    @endif
                </div>

                <div class="p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                        <div class="min-w-0 flex-grow-1">
                            <span class="lok-badge lok-badge-prodi mb-2">{{ $hasil->kategori->nama }}</span>
                            <h2 class="h4 fw-bold mb-1" style="color: var(--itb-midnight);">{{ $hasil->judul }}</h2>
                            <div class="small text-secondary">{{ $hasil->penyelenggara }}</div>
                            <div class="mt-2">
                                <span class="lok-badge-tech fw-bold fs-6 text-break">{{ $hasil->nomor_sertifikat }}</span>
                            </div>
                        </div>
                        @if (! empty($qrCodeSvg))
                            <div class="text-center p-2 rounded-3 border bg-white flex-shrink-0" style="width: 112px;">
                                <img src="{{ $qrCodeSvg }}" alt="QR Verifikasi {{ $hasil->nomor_sertifikat }}" class="img-fluid d-block mx-auto" style="width: 88px; height: 88px;">
                                <div class="font-mono-tabular text-secondary mt-1" style="font-size: 0.62rem;">SCAN VERIFIKASI</div>
                            </div>
                        @endif
                    </div>

                    <dl class="row small g-2 border-top pt-3 mb-4">
                        <dt class="col-sm-4 text-secondary">Pemilik Sertifikat</dt>
                        <dd class="col-sm-8 fw-semibold mb-0">
                            <a href="{{ route('profil.publik.nim', $hasil->mahasiswa->nim) }}" class="text-decoration-none">
                                {{ $hasil->mahasiswa->user->name }}
                            </a>
                        </dd>

                        <dt class="col-sm-4 text-secondary">NIM &amp; Program Studi</dt>
                        <dd class="col-sm-8 font-mono-tabular mb-0">
                            {{ $hasil->mahasiswa->nim }} · {{ $hasil->mahasiswa->programStudi->jenjang }} {{ $hasil->mahasiswa->programStudi->nama }} ({{ $hasil->mahasiswa->angkatan }})
                        </dd>

                        <dt class="col-sm-4 text-secondary">Tanggal Terbit</dt>
                        <dd class="col-sm-8 font-mono-tabular mb-0">{{ $hasil->tanggal_terbit?->translatedFormat('d F Y') }}</dd>

                        <dt class="col-sm-4 text-secondary">Masa Berlaku</dt>
                        <dd class="col-sm-8 font-mono-tabular mb-0">{{ $hasil->tanggal_kedaluwarsa?->translatedFormat('d F Y') ?? 'Seumur hidup' }}</dd>

                        <dt class="col-sm-4 text-secondary">Diverifikasi Oleh</dt>
                        <dd class="col-sm-8 mb-0">
                            {{ $hasil->verifikasiTerakhir?->admin?->name ?? 'Staf BAAK ITB' }}
                            @if ($hasil->verifikasiTerakhir?->diverifikasi_pada)
                                <span class="font-mono-tabular text-secondary">({{ $hasil->verifikasiTerakhir->diverifikasi_pada->translatedFormat('d M Y, H:i') }} WIB)</span>
                            @endif
                        </dd>
                    </dl>

                    <div class="d-flex flex-wrap gap-2">
                        @if ($hasil->fileUrl())
                            <button type="button" class="btn btn-primary btn-sm"
                                    data-cert-preview
                                    data-cert-title="{{ $hasil->judul }}"
                                    data-cert-issuer="{{ $hasil->penyelenggara }}"
                                    data-cert-number="{{ $hasil->nomor_sertifikat }}"
                                    data-cert-date="{{ $hasil->tanggal_terbit?->translatedFormat('d M Y') }}"
                                    data-cert-url="{{ $hasil->fileUrl() }}"
                                    data-cert-pdf="{{ $hasil->isPdf() ? '1' : '0' }}"
                                    data-cert-cred="{{ $hasil->tautan_kredensial ?? '' }}">
                                <i class="bi bi-eye me-1"></i>Pratinjau Dokumen
                            </button>
                        @endif
                        <a href="{{ route('profil.publik.nim', $hasil->mahasiswa->nim) }}" class="btn btn-mint btn-sm">
                            <i class="bi bi-person-vcard me-1"></i>Lihat Profil Mahasiswa
                        </a>
                        <button type="button" class="btn btn-outline-slate btn-sm"
                                data-copy-text="{{ route('cek.sertifikat', ['nomor' => $hasil->nomor_sertifikat]) }}"
                                data-copy-label="Tautan hasil verifikasi sertifikat disalin.">
                            <i class="bi bi-share me-1"></i>Salin Tautan Verifikasi
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="lok-card p-4 text-center" data-reveal>
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                     style="width: 56px; height: 56px; background: var(--status-rejected-bg); color: var(--status-rejected);">
                    <i class="bi bi-shield-x fs-3"></i>
                </div>
                <h2 class="h5 fw-bold mb-1" style="color: var(--itb-midnight);">Nomor Sertifikat Tidak Ditemukan</h2>
                <p class="small text-secondary mb-0 mx-auto" style="max-width: 480px;">
                    Nomor <span class="font-mono-tabular fw-bold">{{ $nomor }}</span> tidak tercatat pada daftar sertifikat yang telah <strong>disetujui</strong> oleh BAAK Institut Teknologi Bangkalan. Pastikan ejaan nomor dokumen sudah tepat.
                </p>
            </div>
        @endif
    @endif
</div>
@endsection
