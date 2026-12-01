@extends('layouts.dashboard')

@section('title', 'Cetak CV & Portofolio PDF — ' . $mahasiswa->user->name)
@section('page_title', 'Cetak CV & Portofolio Terverifikasi (PDF)')
@section('page_subtitle', 'Halaman cetak resmi khusus pemilik akun — dilengkapi QR Code verifikasi profil Institut Teknologi Bangkalan.')

@section('page_actions')
    <button type="button" onclick="window.print()" class="btn btn-primary btn-sm lok-no-print">
        <i class="bi bi-printer me-1"></i>Cetak / Simpan PDF
    </button>
    <a href="{{ route('mahasiswa.profil.edit') }}" class="btn btn-outline-slate btn-sm lok-no-print">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Profil
    </a>
@endsection

@section('content')
@php
    $daftarSosmed = $mahasiswa->daftarTautanSosial();
@endphp

<div class="lok-card p-4 p-md-5 mx-auto bg-white" style="max-width: 920px;" data-reveal>
    {{-- Kop Resmi Institut Teknologi Bangkalan --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-4 border-bottom" style="border-color: var(--itb-midnight) !important; border-width: 2px !important;">
        <div>
            <div class="font-mono-tabular small fw-bold text-uppercase" style="color: var(--itb-slate); letter-spacing: 0.08em;">
                Institut Teknologi Bangkalan · Dokumen Portofolio &amp; Kredensial Terverifikasi
            </div>
            <h2 class="h3 fw-bold mb-1" style="color: var(--itb-midnight);">{{ $mahasiswa->user->name }}</h2>
            <div class="small fw-medium mb-1" style="color: var(--itb-slate);">
                {{ $mahasiswa->headline ?: 'Mahasiswa Aktif ' . $mahasiswa->programStudi->nama }}
            </div>
            <div class="d-flex flex-wrap gap-3 small text-secondary font-mono-tabular" style="font-size: 0.78rem;">
                <span>NIM {{ $mahasiswa->nim }}</span>
                <span>{{ $mahasiswa->programStudi->jenjang }} {{ $mahasiswa->programStudi->nama }}</span>
                <span>Angkatan {{ $mahasiswa->angkatan }}</span>
            </div>
            <div class="d-flex flex-wrap gap-3 small text-secondary mt-1" style="font-size: 0.78rem;">
                <span><i class="bi bi-envelope me-1"></i>{{ $mahasiswa->user->email }}</span>
                @if ($mahasiswa->no_hp)
                    <span><i class="bi bi-telephone me-1"></i>{{ $mahasiswa->no_hp }}</span>
                @endif
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="lok-avatar shadow-sm" style="width: 78px; height: 78px; font-size: 1.4rem;">
                @if ($mahasiswa->fotoUrl())
                    <img src="{{ $mahasiswa->fotoUrl() }}" alt="{{ $mahasiswa->user->name }}">
                @else
                    {{ $mahasiswa->inisial() }}
                @endif
            </div>
            <div class="text-center p-2 border rounded bg-white" style="width: 96px;">
                <img src="{{ $qrCodeSvg }}" alt="QR Profil {{ $mahasiswa->nim }}" style="width: 74px; height: 74px;" class="d-block mx-auto">
                <div class="font-mono-tabular text-secondary mt-1" style="font-size: 0.56rem;">VERIFIKASI QR</div>
            </div>
        </div>
    </div>

    {{-- Ringkasan Diri --}}
    @if ($mahasiswa->bio)
        <section class="mb-4">
            <h3 class="h6 fw-bold text-uppercase mb-2" style="color: var(--itb-slate); letter-spacing: 0.05em;">Ringkasan Akademik</h3>
            <p class="small text-secondary mb-0" style="line-height: 1.65;">{{ $mahasiswa->bio }}</p>
        </section>
    @endif

    {{-- Sertifikat Terverifikasi BAAK --}}
    <section class="mb-4">
        <h3 class="h6 fw-bold text-uppercase mb-2" style="color: var(--itb-slate); letter-spacing: 0.05em;">
            Sertifikat Terverifikasi BAAK ({{ $mahasiswa->sertifikatDisetujui->count() }})
        </h3>
        @if ($mahasiswa->sertifikatDisetujui->isEmpty())
            <div class="small text-secondary">Belum ada sertifikat berstatus disetujui.</div>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0 small">
                    <thead style="background: var(--bg-canvas);">
                        <tr>
                            <th>Judul &amp; Penyelenggara</th>
                            <th>Nomor Sertifikat</th>
                            <th>Kategori</th>
                            <th>Terbit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mahasiswa->sertifikatDisetujui as $srt)
                            <tr>
                                <td>
                                    <div class="fw-semibold" style="color: var(--itb-midnight);">{{ $srt->judul }}</div>
                                    <div class="text-secondary" style="font-size: 0.76rem;">{{ $srt->penyelenggara }}</div>
                                </td>
                                <td class="font-mono-tabular" style="font-size: 0.76rem;">{{ $srt->nomor_sertifikat }}</td>
                                <td>{{ $srt->kategori->nama }}</td>
                                <td class="font-mono-tabular text-nowrap" style="font-size: 0.76rem;">{{ $srt->tanggal_terbit?->translatedFormat('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    {{-- Portofolio Karya --}}
    @if ($mahasiswa->portofolios->isNotEmpty())
        <section class="mb-4">
            <h3 class="h6 fw-bold text-uppercase mb-2" style="color: var(--itb-slate); letter-spacing: 0.05em;">
                Portofolio Karya ({{ $mahasiswa->portofolios->count() }})
            </h3>
            <div class="d-flex flex-column gap-2">
                @foreach ($mahasiswa->portofolios as $porto)
                    <div class="p-2 px-3 rounded border" style="background: var(--bg-canvas);">
                        <div class="d-flex justify-content-between align-items-baseline gap-2">
                            <span class="fw-bold small" style="color: var(--itb-midnight);">{{ $porto->judul }}</span>
                            <span class="font-mono-tabular small text-secondary">{{ $porto->tahun }}</span>
                        </div>
                        <div class="small text-secondary">{{ $porto->deskripsi }}</div>
                        <div class="font-mono-tabular mt-1" style="font-size: 0.72rem; color: var(--itb-slate);">
                            Teknologi: {{ $porto->teknologi }}
                            @if ($porto->tautan_repo) · Repo: {{ $porto->tautan_repo }} @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Keahlian & Pengalaman --}}
    <div class="row g-4 mb-4">
        <div class="col-md-5">
            <h3 class="h6 fw-bold text-uppercase mb-2" style="color: var(--itb-slate); letter-spacing: 0.05em;">Keahlian</h3>
            @if ($mahasiswa->keahlians->isEmpty())
                <div class="small text-secondary">-</div>
            @else
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-1">
                    @foreach ($mahasiswa->keahlians as $skill)
                        <li class="d-flex justify-content-between border-bottom pb-1">
                            <span class="fw-semibold" style="color: var(--itb-midnight);">{{ $skill->nama_keahlian }}</span>
                            <span class="font-mono-tabular text-secondary">{{ $skill->tingkat }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
        <div class="col-md-7">
            <h3 class="h6 fw-bold text-uppercase mb-2" style="color: var(--itb-slate); letter-spacing: 0.05em;">Pengalaman &amp; Pencapaian</h3>
            @if ($mahasiswa->pengalamans->isEmpty())
                <div class="small text-secondary">-</div>
            @else
                <div class="d-flex flex-column gap-2 small">
                    @foreach ($mahasiswa->pengalamans as $exp)
                        <div>
                            <div class="fw-semibold" style="color: var(--itb-midnight);">{{ $exp->judul_posisi }} ({{ $exp->jenis }})</div>
                            <div class="text-secondary">{{ $exp->organisasi }} · <span class="font-mono-tabular">{{ $exp->rentangPeriode() }}</span></div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Tautan Media Sosial & Pengesahan --}}
    @if (! empty($daftarSosmed))
        <section class="mb-4 pt-3 border-top">
            <h3 class="h6 fw-bold text-uppercase mb-2" style="color: var(--itb-slate); letter-spacing: 0.05em;">Tautan &amp; Media Sosial</h3>
            <div class="d-flex flex-wrap gap-3 small font-mono-tabular" style="font-size: 0.74rem;">
                @foreach ($daftarSosmed as $sm)
                    <span><strong>{{ $sm['label'] }}:</strong> {{ $sm['url'] }}</span>
                @endforeach
            </div>
        </section>
    @endif

    <div class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 font-mono-tabular text-secondary" style="font-size: 0.72rem;">
        <span>Dicetak oleh pemilik akun via LokEding Institut Teknologi Bangkalan · {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
        <span>Verifikasi daring: {{ $profilUrl }}</span>
    </div>
</div>
@endsection
