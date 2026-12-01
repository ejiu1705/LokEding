@extends('layouts.dashboard')

@section('title', 'Dashboard Admin BAAK — LokEding ITB')
@section('page_title', 'Dashboard Kampus ITB')
@section('page_subtitle', 'Statistik agregasi sertifikat, antrean verifikasi BAAK, dan distribusi portofolio lintas program studi.')

@section('page_actions')
    <a href="{{ route('admin.verifikasi.ekspor') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Ekspor CSV
    </a>
    <a href="{{ route('admin.verifikasi.index', ['status' => 'menunggu']) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-patch-check me-1"></i>Antrean Verifikasi ({{ $statistik['sertifikat_menunggu'] }})
    </a>
@endsection

@section('content')
@if ($statistik['sertifikat_menunggu'] > 0)
    <div class="alert border-0 shadow-sm d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4"
         style="background: var(--status-pending-bg); color: var(--status-pending); border-left: 3px solid var(--status-pending) !important;">
        <div class="small fw-semibold d-flex align-items-center gap-2">
            <i class="bi bi-bell-fill fs-5"></i>
            <span>Terdapat <strong>{{ $statistik['sertifikat_menunggu'] }} permintaan persetujuan sertifikat</strong> yang menunggu verifikasi BAAK ITB.</span>
        </div>
        <a href="{{ route('admin.verifikasi.index', ['status' => 'menunggu']) }}" class="btn btn-primary btn-sm">
            Periksa Sekarang <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
@endif

{{-- 4 KPI Tingkat Kampus --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Sertifikat Disetujui" :value="$statistik['sertifikat_disetujui']"
                     icon="bi-patch-check-fill" tone="approved"
                     :hint="'Dari ' . $statistik['total_sertifikat'] . ' total unggahan'" :delay="40" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Menunggu Verifikasi" :value="$statistik['sertifikat_menunggu']"
                     icon="bi-hourglass-split" tone="pending"
                     :hint="$statistik['sertifikat_ditolak'] . ' berkas ditolak / revisi'" :delay="90" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Mahasiswa Terdaftar" :value="$statistik['total_mahasiswa']"
                     icon="bi-people-fill" tone="midnight"
                     :hint="$statistik['total_prodi'] . ' program studi aktif'" :delay="140" />
    </div>
    <div class="col-sm-6 col-xl-3">
        <x-stat-card label="Portofolio & Dosen Wali" :value="$statistik['total_portofolio']"
                     icon="bi-kanban-fill" tone="cerulean"
                     :hint="$statistik['total_dosen'] . ' dosen pembimbing aktif'" :delay="190" />
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Antrean Verifikasi Terbaru --}}
    <div class="col-lg-7">
        <div class="lok-card h-100" data-reveal data-reveal-delay="80">
            <div class="lok-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">Antrean Verifikasi Masuk</h2>
                    <div class="small text-secondary">Dokumen terbaru berstatus menunggu pemeriksaan BAAK</div>
                </div>
                <a href="{{ route('admin.verifikasi.index', ['status' => 'menunggu']) }}" class="btn btn-outline-slate btn-sm">
                    Kelola Antrean
                </a>
            </div>

            @if ($antreanMenunggu->isEmpty())
                <div class="p-4">
                    <x-empty-state icon="bi-check2-all"
                                   title="Seluruh antrean telah diverifikasi"
                                   description="Tidak ada pengajuan sertifikat menunggu saat ini. Semua dokumen mahasiswa telah diperiksa." />
                </div>
            @else
                <div class="table-responsive">
                    <table class="table lok-table mb-0">
                        <thead>
                            <tr>
                                <th>Mahasiswa &amp; Sertifikat</th>
                                <th>Kategori</th>
                                <th class="text-end">Tinjau</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($antreanMenunggu as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold small" style="color: var(--itb-midnight);">{{ $item->judul }}</div>
                                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                            <span class="lok-badge-tech fw-semibold"><i class="bi bi-hash me-1"></i>{{ $item->nomor_sertifikat }}</span>
                                            <span class="small text-secondary">
                                                {{ $item->mahasiswa->user->name }}
                                                <span class="font-mono-tabular">({{ $item->mahasiswa->nim }})</span> · {{ $item->mahasiswa->programStudi->kode_prodi }}
                                            </span>
                                        </div>
                                    </td>
                                    <td><span class="lok-badge lok-badge-prodi">{{ $item->kategori->nama }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.verifikasi.show', $item) }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-search me-1"></i>Periksa
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Distribusi per Kategori (Animated Bars) --}}
    <div class="col-lg-5">
        <div class="lok-card p-4 h-100" data-reveal data-reveal-delay="140">
            <h2 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">Distribusi Sertifikat per Kategori</h2>
            <p class="small text-secondary mb-4">Agregasi langsung berbasis Eloquent <code>withCount()</code>.</p>

            @php $maxKat = max(1, (int) $distribusiKategori->max('sertifikats_count')); @endphp
            <div class="d-flex flex-column gap-3">
                @foreach ($distribusiKategori as $kat)
                    @php $pct = (int) round(($kat->sertifikats_count / $maxKat) * 100); @endphp
                    <div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 small mb-1">
                            <span class="fw-semibold" style="color: var(--itb-midnight);">{{ $kat->nama }}</span>
                            <span class="font-mono-tabular text-secondary">
                                <strong>{{ $kat->sertifikats_count }}</strong> total · {{ $kat->disetujui_count }} sah
                            </span>
                        </div>
                        <div class="lok-progress-track">
                            <div class="lok-progress-fill" data-bar-width="{{ $pct }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Sebaran Mahasiswa per Program Studi --}}
    <div class="col-lg-6">
        <div class="lok-card p-4 h-100" data-reveal data-reveal-delay="100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">Sebaran Program Studi ITB</h2>
                    <div class="small text-secondary">Jumlah mahasiswa &amp; dosen pembimbing terdaftar</div>
                </div>
                <a href="{{ route('admin.prodi.index') }}" class="btn btn-outline-slate btn-sm">Master Prodi</a>
            </div>
            @php $maxMhs = max(1, (int) $distribusiProdi->max('mahasiswas_count')); @endphp
            <div class="d-flex flex-column gap-3">
                @foreach ($distribusiProdi as $prodi)
                    @php $pct = (int) round(($prodi->mahasiswas_count / $maxMhs) * 100); @endphp
                    <div>
                        <div class="d-flex flex-wrap justify-content-between gap-1 small mb-1">
                            <span>
                                <span class="lok-badge-tech me-1">{{ $prodi->kode_prodi }}</span>
                                <span class="fw-semibold" style="color: var(--itb-midnight);">{{ $prodi->nama }}</span>
                            </span>
                            <span class="font-mono-tabular text-secondary">{{ $prodi->mahasiswas_count }} mhs · {{ $prodi->dosens_count }} dosen</span>
                        </div>
                        <div class="lok-progress-track">
                            <div class="lok-progress-fill" data-bar-width="{{ $pct }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Log Verifikasi Terakhir --}}
    <div class="col-lg-6">
        <div class="lok-card p-4 h-100" data-reveal data-reveal-delay="160">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">Log Audit Verifikasi Terbaru</h2>
                <a href="{{ route('admin.verifikasi.riwayat') }}" class="btn btn-outline-slate btn-sm">Semua Log</a>
            </div>
            @if ($aktivitasVerifikasi->isEmpty())
                <div class="text-secondary small text-center py-4">Belum ada log aktivitas verifikasi.</div>
            @else
                <div class="lok-timeline">
                    @foreach ($aktivitasVerifikasi as $log)
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                <x-status-badge :status="$log->status" />
                                <span class="font-mono-tabular text-secondary" style="font-size: 0.72rem;">
                                    {{ $log->diverifikasi_pada?->translatedFormat('d M Y, H:i') }}
                                </span>
                            </div>
                            <div class="small fw-semibold" style="color: var(--itb-midnight);">
                                {{ $log->sertifikat->judul }}
                            </div>
                            <div class="small text-secondary" style="font-size: 0.76rem;">
                                {{ $log->sertifikat->mahasiswa->user->name }} · Verifikator: {{ $log->admin?->name ?? 'Admin' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
