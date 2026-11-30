{{-- [Tambahan di Luar Modul] Pop-up Konfirmasi Sukses Beranimasi & Modal Konfirmasi Hapus Kustom --}}
@if (session('popup_title') && session('success'))
    <div id="lokPopupTrigger"
         data-title="{{ session('popup_title') }}"
         data-message="{{ session('success') }}"
         data-tone="success"
         class="d-none"></div>
@endif

<div class="modal fade" id="lokFeedbackPopupModal" tabindex="-1" aria-labelledby="lokFeedbackPopupTitle" aria-hidden="true" data-lenis-prevent>
    <div class="modal-dialog modal-dialog-centered" style="max-width: 430px;">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 14px;">
            <div class="lok-blueprint-accent-bar"></div>
            <div class="modal-body p-4 text-center">
                <div class="lok-popup-check mx-auto mb-3">
                    <svg width="64" height="64" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                        <circle cx="32" cy="32" r="29" stroke="#D0EBE2" stroke-width="4" fill="#E9F5F1" />
                        <circle cx="32" cy="32" r="29" stroke="#15803D" stroke-width="3.5" class="lok-popup-ring" />
                        <path d="M20 33.5L28 41.5L45 24" stroke="#15803D" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" class="lok-popup-tick" />
                    </svg>
                </div>
                <h2 class="h5 fw-bold mb-2" id="lokFeedbackPopupTitle" style="color: var(--itb-midnight);" data-popup-title>
                    Berhasil Disimpan
                </h2>
                <p class="small text-secondary mb-4" data-popup-message>-</p>
                <button type="button" class="btn btn-primary px-4 py-2 w-100" data-bs-dismiss="modal">
                    <i class="bi bi-check2-circle me-1"></i>Mengerti &amp; Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="lokConfirmDeleteModal" tabindex="-1" aria-labelledby="lokConfirmDeleteTitle" aria-hidden="true" data-lenis-prevent>
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 14px;">
            <div style="height: 3px; background: #DC2626;"></div>
            <div class="modal-body p-4 text-center">
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                     style="width: 58px; height: 58px; background: var(--status-rejected-bg); color: var(--status-rejected);">
                    <i class="bi bi-exclamation-triangle-fill fs-3"></i>
                </div>
                <h2 class="h5 fw-bold mb-2" id="lokConfirmDeleteTitle" style="color: var(--itb-midnight);">Konfirmasi Penghapusan</h2>
                <p class="small text-secondary mb-4" data-delete-message>Apakah Anda yakin ingin menghapus data ini secara permanen?</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-slate px-4 flex-grow-1" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger px-4 flex-grow-1" id="lokConfirmDeleteBtn">
                        <i class="bi bi-trash me-1"></i>Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
