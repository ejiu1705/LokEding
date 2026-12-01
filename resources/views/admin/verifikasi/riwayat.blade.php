@extends('layouts.dashboard')

@section('title', 'Riwayat Audit Verifikasi — Admin LokEding Institut Teknologi Bangkalan')
@section('page_title', 'Riwayat Audit Verifikasi BAAK')
@section('page_subtitle', 'Jejak lengkap seluruh keputusan persetujuan & penolakan sertifikat beserta nama verifikator dan waktu.')

@section('page_actions')
    <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Verifikasi
    </a>
@endsection

@section('content')
<div class="lok-card p-3 mb-4" data-reveal>
    <form method="GET" action="{{ route('admin.verifikasi.riwayat') }}" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-search"></i></span>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama, NIM, nomor sertifikat, atau catatan..." class="form-control border-start-0">
            </div>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Keputusan</option>
                <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="verifikator" class="form-select form-select-sm">
                <option value="">Semua Verifikator</option>
                @foreach ($verifikators as $adm)
                    <option value="{{ $adm->id }}" @selected((string) $adminId === (string) $adm->id)>{{ $adm->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Filter</button>
            @if ($cari !== '' || $status !== '' || $adminId)
                <a href="{{ route('admin.verifikasi.riwayat') }}" class="btn btn-outline-slate btn-sm" title="Reset"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>
</div>

@if ($logs->isEmpty())
    <x-empty-state icon="bi-clock-history"
                   title="Belum ada riwayat verifikasi"
                   description="Catatan audit akan muncul setiap kali admin BAAK menyetujui atau menolak sertifikat mahasiswa." />
@else
    <div class="lok-card overflow-hidden" data-reveal>
        <div class="table-responsive">
            <table class="table lok-table mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Mahasiswa &amp; Sertifikat</th>
                        <th>Keputusan</th>
                        <th>Verifikator &amp; Catatan</th>
                        <th class="text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td class="font-mono-tabular small text-secondary text-nowrap">
                                {{ $log->diverifikasi_pada?->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td>
                                <div class="fw-semibold small" style="color: var(--itb-midnight);">{{ $log->sertifikat->judul }}</div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                    <span class="lok-badge-tech">{{ $log->sertifikat->nomor_sertifikat }}</span>
                                    <span class="small text-secondary">{{ $log->sertifikat->mahasiswa->user->name }} ({{ $log->sertifikat->mahasiswa->nim }})</span>
                                </div>
                            </td>
                            <td><x-status-badge :status="$log->status" /></td>
                            <td class="small">
                                <div class="fw-semibold" style="color: var(--itb-midnight);">{{ $log->admin?->name ?? 'Admin BAAK' }}</div>
                                <div class="text-secondary">{{ \Illuminate\Support\Str::limit($log->catatan ?: '-', 100) }}</div>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.verifikasi.show', $log->sertifikat_id) }}" class="btn btn-outline-slate btn-sm">
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $logs->links() }}</div>
@endif
@endsection
