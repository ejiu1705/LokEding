@extends('layouts.dashboard')

@section('title', 'Laporan Progres Bimbingan — LokEding ITB')
@section('page_title', 'Rekap & Cetak Laporan Progres Bimbingan')
@section('page_subtitle', 'Ringkasan terstruktur capaian sertifikat, portofolio, dan keahlian seluruh mahasiswa perwalian Anda.')

@section('page_actions')
    <a href="{{ route('dosen.laporan.ekspor', $angkatan ? ['angkatan' => $angkatan] : []) }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Ekspor CSV
    </a>
    <a href="{{ route('dosen.laporan.pdf', array_filter(['angkatan' => $angkatan])) }}" target="_blank" rel="noopener" class="btn btn-mint btn-sm">
        <i class="bi bi-printer me-1"></i>Buka PDF
    </a>
    <a href="{{ route('dosen.laporan.pdf', array_filter(['angkatan' => $angkatan, 'download' => 1])) }}" class="btn btn-primary btn-sm" download>
        <i class="bi bi-file-earmark-pdf me-1"></i>Unduh PDF
    </a>
@endsection

@section('content')
@if ($daftarAngkatan->count() > 1)
    <div class="d-flex align-items-center gap-2 mb-3 lok-no-print lok-pill-scroll" data-reveal>
        <span class="small text-secondary fw-semibold">Filter Angkatan:</span>
        <a href="{{ route('dosen.laporan.index') }}" class="lok-filter-pill {{ ! $angkatan ? 'active' : '' }}">Semua</a>
        @foreach ($daftarAngkatan as $th)
            <a href="{{ route('dosen.laporan.index', ['angkatan' => $th]) }}" class="lok-filter-pill font-mono-tabular {{ (string) $angkatan === (string) $th ? 'active' : '' }}">{{ $th }}</a>
        @endforeach
    </div>
@endif

<div class="lok-card p-4" data-reveal>
    <div class="border-bottom pb-3 mb-4 d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <div class="font-mono-tabular small fw-bold text-uppercase" style="color: var(--itb-slate); letter-spacing: 0.08em;">
                Institut Teknologi Bangkalan · Laporan Perwalian Akademik
            </div>
            <h2 class="h4 fw-bold mb-1" style="color: var(--itb-midnight);">Rekap Progres Sertifikat &amp; Portofolio Mahasiswa</h2>
            <div class="small text-secondary">
                Dosen Pembimbing: <strong>{{ $dosen->user->name }}</strong> (NIDN {{ $dosen->nidn }}) · {{ $dosen->programStudi->nama }}
            </div>
        </div>
        <div class="text-md-end font-mono-tabular small text-secondary">
            <div>Tanggal Cetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
            <div>Total Perwalian: <strong>{{ $mahasiswas->count() }} Mahasiswa</strong></div>
        </div>
    </div>

    @if ($mahasiswas->isEmpty())
        <x-empty-state icon="bi-file-earmark-bar-graph"
                       :boxed="false"
                       title="Belum ada data perwalian untuk dilaporkan"
                       description="Mahasiswa bimbingan yang ditetapkan oleh Admin BAAK akan otomatis masuk pada tabel rekap ini." />
    @else
        <div class="table-responsive">
            <table class="table lok-table mb-0">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Prodi</th>
                        <th class="text-center">Disetujui</th>
                        <th class="text-center">Menunggu</th>
                        <th class="text-center">Ditolak</th>
                        <th class="text-center">Portofolio</th>
                        <th class="text-center">Keahlian</th>
                        <th class="text-center">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasiswas as $mhs)
                        <tr>
                            <td class="font-mono-tabular small fw-semibold">{{ $mhs->nim }}</td>
                            <td class="fw-semibold small" style="color: var(--itb-midnight);">{{ $mhs->user->name }}</td>
                            <td><span class="lok-badge-tech">{{ $mhs->programStudi->kode_prodi }} '{{ substr((string) $mhs->angkatan, -2) }}</span></td>
                            <td class="text-center font-mono-tabular fw-bold" style="color: var(--status-approved);">{{ $mhs->disetujui_count }}</td>
                            <td class="text-center font-mono-tabular fw-bold" style="color: var(--status-pending);">{{ $mhs->menunggu_count }}</td>
                            <td class="text-center font-mono-tabular fw-bold" style="color: var(--status-rejected);">{{ $mhs->ditolak_count }}</td>
                            <td class="text-center font-mono-tabular">{{ $mhs->portofolios_count }}</td>
                            <td class="text-center font-mono-tabular">{{ $mhs->keahlians_count }}</td>
                            <td class="text-center font-mono-tabular">{{ $mhs->catatan_pembimbings_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold" style="background: var(--bg-canvas);">
                        <td colspan="3" class="small text-uppercase">Total Keseluruhan</td>
                        <td class="text-center font-mono-tabular" style="color: var(--status-approved);">{{ $mahasiswas->sum('disetujui_count') }}</td>
                        <td class="text-center font-mono-tabular" style="color: var(--status-pending);">{{ $mahasiswas->sum('menunggu_count') }}</td>
                        <td class="text-center font-mono-tabular" style="color: var(--status-rejected);">{{ $mahasiswas->sum('ditolak_count') }}</td>
                        <td class="text-center font-mono-tabular">{{ $mahasiswas->sum('portofolios_count') }}</td>
                        <td class="text-center font-mono-tabular">{{ $mahasiswas->sum('keahlians_count') }}</td>
                        <td class="text-center font-mono-tabular">{{ $mahasiswas->sum('catatan_pembimbings_count') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endif
</div>
@endsection
