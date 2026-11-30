{{-- [Tambahan di Luar Modul] Modal Pratinjau Interaktif Dokumen Sertifikat (PDF/Gambar) --}}
<div class="modal fade" id="lokCertPreviewModal" tabindex="-1" aria-labelledby="lokCertPreviewTitle" aria-hidden="true" data-lenis-prevent>
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header border-0 text-white" style="background: var(--itb-midnight);">
                <div class="min-w-0 flex-grow-1 pe-2">
                    <h5 class="modal-title fw-bold mb-0 text-truncate" id="lokCertPreviewTitle" data-modal-title>Pratinjau Sertifikat</h5>
                    <div class="small font-mono-tabular mt-1 text-truncate" style="color: var(--itb-mint); font-size: 0.76rem;" data-modal-meta>-</div>
                </div>
                <button type="button" class="btn-close btn-close-white flex-shrink-0" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-3" style="background: var(--bg-canvas);" data-modal-viewer>
                <div class="p-4 text-center text-secondary small">Memuat pratinjau dokumen...</div>
            </div>
            <div class="modal-footer bg-white border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap gap-2">
                    <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" data-modal-download>
                        <i class="bi bi-download me-1"></i>Buka / Unduh Berkas
                    </a>
                    <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-outline-slate btn-sm d-none" data-modal-cred>
                        <i class="bi bi-box-arrow-up-right me-1"></i>Tautan Kredensial
                    </a>
                </div>
                <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
