@if (session('success'))
    <div id="lokFlashToast" data-message="{{ session('success') }}" data-type="success" class="d-none"></div>
    <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm mb-4"
         role="alert"
         style="background: var(--status-approved-bg); color: var(--status-approved); border-left: 3px solid var(--status-approved) !important;">
        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
        <div class="small fw-semibold min-w-0 flex-grow-1 text-break">{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div id="lokFlashToast" data-message="{{ session('error') }}" data-type="error" class="d-none"></div>
    <div class="alert alert-dismissible fade show d-flex align-items-center gap-2 border-0 shadow-sm mb-4"
         role="alert"
         style="background: var(--status-rejected-bg); color: var(--status-rejected); border-left: 3px solid var(--status-rejected) !important;">
        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
        <div class="small fw-semibold min-w-0 flex-grow-1 text-break">{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-dismissible fade show border-0 shadow-sm mb-4"
         role="alert"
         style="background: var(--status-rejected-bg); color: var(--status-rejected); border-left: 3px solid var(--status-rejected) !important;">
        <div class="d-flex align-items-center gap-2 fw-bold small mb-1">
            <i class="bi bi-shield-exclamation"></i>
            <span>Periksa kembali isian formulir berikut:</span>
        </div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
