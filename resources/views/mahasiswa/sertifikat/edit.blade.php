@extends('layouts.dashboard')

@section('title', 'Ubah Sertifikat — LokEding ITB')
@section('page_title', 'Ubah Data Sertifikat')
@section('page_subtitle', 'Perbarui data sertifikat atau unggah ulang berkas perbaikan sesuai catatan verifikator.')

@section('content')
@if ($sertifikat->status_verifikasi === \App\Models\Sertifikat::STATUS_DISETUJUI)
    <div class="alert border-0 shadow-sm d-flex align-items-start gap-2 mb-4" style="max-width: 880px; background: var(--status-pending-bg); color: var(--status-pending); border-left: 3px solid var(--status-pending) !important;">
        <i class="bi bi-shield-exclamation fs-5 mt-0"></i>
        <div class="small">
            <strong>Perhatian Integritas Verifikasi:</strong> Sertifikat ini sudah berstatus <strong>Disetujui</strong>. Jika Anda mengubah judul, penyelenggara, nomor sertifikat, tanggal, atau berkas, statusnya akan otomatis kembali ke <strong>Menunggu</strong> untuk diperiksa ulang oleh Admin BAAK.
        </div>
    </div>
@elseif ($sertifikat->status_verifikasi === \App\Models\Sertifikat::STATUS_DITOLAK)
    <div class="alert border-0 shadow-sm d-flex align-items-start gap-2 mb-4" style="max-width: 880px; background: var(--status-rejected-bg); color: var(--status-rejected); border-left: 3px solid var(--status-rejected) !important;">
        <i class="bi bi-x-octagon-fill fs-5 mt-0"></i>
        <div class="small">
            <strong>Alasan Penolakan BAAK:</strong>
            {{ $sertifikat->verifikasiTerakhir?->catatan ?: 'Mohon periksa kesesuaian data dan kejelasan berkas lalu unggah ulang.' }}
            <div class="mt-1 opacity-75">Setelah Anda menyimpan perbaikan di bawah, sertifikat akan otomatis diajukan kembali ke antrean verifikasi.</div>
        </div>
    </div>
@endif

<div class="lok-card p-4" style="max-width: 880px;" data-reveal>
    <form method="POST" action="{{ route('mahasiswa.sertifikat.update', $sertifikat) }}" enctype="multipart/form-data" data-submit-loading>
        @csrf
        @method('PUT')
        @include('mahasiswa.sertifikat._form', ['sertifikat' => $sertifikat])

        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
            <a href="{{ route('mahasiswa.sertifikat.show', $sertifikat) }}" class="btn btn-outline-slate">Batal</a>
            <button type="submit" class="btn btn-primary px-4" data-loading-text="Menyimpan perubahan...">
                <i class="bi bi-check2 me-1"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
