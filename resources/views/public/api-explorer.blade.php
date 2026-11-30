@extends('layouts.public')

@section('title', 'Eksplorasi RESTful API v1 — LokEding ITB')

@section('content')
<section class="lok-blueprint-surface py-4">
    <div class="container-fluid px-3 px-md-4 py-2" style="max-width: 1320px;">
        <span class="lok-reg-tag mb-2">
            <span class="lok-live-dot"></span>
            <span>MODUL IV · SANCTUM &amp; JSON RESOURCE</span>
        </span>
        <h1 class="h2 fw-bold text-white mb-1">Klien Interaktif RESTful API v1</h1>
        <p class="small mb-0" style="color: rgba(208, 235, 226, 0.88);">
            Uji langsung endpoint <code>/api/v1/*</code> dari peramban menggunakan <code>fetch()</code> + <code>async/await</code> + sanitasi <code>esc()</code> anti-XSS.
        </p>
    </div>
</section>

<div class="container-fluid px-3 px-md-4 py-4" style="max-width: 1320px;">
    <div class="row g-4">
        <div class="col-lg-5 d-flex flex-column gap-4">
            {{-- Endpoint Publik --}}
            <div class="lok-card p-4" data-reveal>
                <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">1. Endpoint Publik (Tanpa Token)</h2>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-slate btn-sm text-start font-mono-tabular" data-api-get="/api/v1/program-studi">
                        <span class="badge bg-success me-2">GET</span>/api/v1/program-studi
                    </button>
                    <button type="button" class="btn btn-outline-slate btn-sm text-start font-mono-tabular" data-api-get="/api/v1/mahasiswa">
                        <span class="badge bg-success me-2">GET</span>/api/v1/mahasiswa
                    </button>
                    <button type="button" class="btn btn-outline-slate btn-sm text-start font-mono-tabular" data-api-get="/api/v1/mahasiswa/220411100101">
                        <span class="badge bg-success me-2">GET</span>/api/v1/mahasiswa/220411100101
                    </button>
                </div>
            </div>

            {{-- Autentikasi Sanctum Bearer Token --}}
            <div class="lok-card p-4" data-reveal data-reveal-delay="80">
                <h2 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">2. Autentikasi Sanctum Bearer Token</h2>
                <p class="small text-secondary mb-3">Masuk untuk memperoleh token dan mengakses endpoint terproteksi <code>/api/v1/me</code> dan <code>/api/v1/sertifikat</code>.</p>

                <form id="apiLoginForm" class="mb-3">
                    <div class="mb-2">
                        <label for="apiEmail" class="form-label small">Email Mahasiswa / Civitas</label>
                        <input id="apiEmail" type="email" value="dimas.pratama@student.itb-bangkalan.ac.id" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label for="apiPass" class="form-label small">Kata Sandi</label>
                        <input id="apiPass" type="password" value="password" class="form-control form-control-sm" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-key me-1"></i>POST /api/v1/login
                    </button>
                </form>

                <div class="mb-3">
                    <div class="small text-secondary mb-1">Status Token Aktif:</div>
                    <div id="apiTokenStatus" class="p-2 rounded bg-light font-mono-tabular small text-break" style="font-size: 0.72rem;">
                        Belum login (menguji tanpa token akan menghasilkan 401 Unauthorized)
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-mint btn-sm text-start font-mono-tabular" data-api-auth-get="/api/v1/me">
                        <span class="badge text-bg-dark me-2">GET</span>/api/v1/me (Bearer)
                    </button>
                    <button type="button" class="btn btn-mint btn-sm text-start font-mono-tabular" data-api-auth-get="/api/v1/sertifikat">
                        <span class="badge text-bg-dark me-2">GET</span>/api/v1/sertifikat (Bearer)
                    </button>
                    <button type="button" id="apiLogoutBtn" class="btn btn-outline-danger btn-sm text-start font-mono-tabular">
                        <span class="badge bg-danger me-2">POST</span>/api/v1/logout (Cabut Token)
                    </button>
                </div>
            </div>
        </div>

        {{-- Output Panel --}}
        <div class="col-lg-7" data-reveal data-reveal-delay="120">
            <div class="lok-card overflow-hidden h-100 d-flex flex-column">
                <div class="lok-card-header" style="background: var(--itb-midnight); color: #FFFFFF;">
                    <div class="font-mono-tabular small" id="apiEndpointLabel">Pilih endpoint di samping untuk mulai</div>
                    <span class="badge bg-secondary font-mono-tabular" id="apiStatusBadge">IDLE</span>
                </div>
                <div class="p-3 flex-grow-1" style="background: #0F1A2E; color: #D0EBE2; min-height: 460px; overflow: auto;">
                    <pre id="apiOutputPre" class="mb-0 font-mono-tabular small" style="white-space: pre-wrap; color: #D0EBE2;">// Respons JSON dari Laravel 13 API Resource akan muncul di sini...</pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    let bearerToken = '';
    const pre = document.getElementById('apiOutputPre');
    const label = document.getElementById('apiEndpointLabel');
    const badge = document.getElementById('apiStatusBadge');
    const tokenStatus = document.getElementById('apiTokenStatus');

    async function callApi(method, url, body = null, useToken = false) {
        label.textContent = `${method} ${url}`;
        badge.className = 'badge bg-warning text-dark font-mono-tabular';
        badge.textContent = 'LOADING...';
        pre.textContent = '// Mengirim permintaan via fetch()...';

        const headers = { 'Accept': 'application/json' };
        if (body) headers['Content-Type'] = 'application/json';
        if (useToken && bearerToken) headers['Authorization'] = `Bearer ${bearerToken}`;

        try {
            const res = await fetch(url, {
                method,
                headers,
                body: body ? JSON.stringify(body) : undefined,
            });
            const text = await res.text();
            let parsed = text;
            try { parsed = JSON.stringify(JSON.parse(text), null, 2); } catch {}

            badge.className = `badge font-mono-tabular ${res.ok ? 'bg-success' : 'bg-danger'}`;
            badge.textContent = `${res.status} ${res.statusText}`;
            pre.textContent = parsed || '(204 No Content)';
            return { res, text };
        } catch (err) {
            badge.className = 'badge bg-danger font-mono-tabular';
            badge.textContent = 'NETWORK ERROR';
            pre.textContent = String(err);
            return null;
        }
    }

    document.querySelectorAll('[data-api-get]').forEach((btn) => {
        btn.addEventListener('click', () => callApi('GET', btn.dataset.apiGet, null, false));
    });

    document.querySelectorAll('[data-api-auth-get]').forEach((btn) => {
        btn.addEventListener('click', () => callApi('GET', btn.dataset.apiAuthGet, null, true));
    });

    document.getElementById('apiLoginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = document.getElementById('apiEmail').value;
        const password = document.getElementById('apiPass').value;
        const result = await callApi('POST', '/api/v1/login', { email, password, device_name: 'api-explorer-web' }, false);
        if (result?.res?.ok) {
            const data = JSON.parse(result.text);
            bearerToken = data.token || '';
            tokenStatus.textContent = `Token aktif: ${bearerToken.slice(0, 28)}...`;
            window.LokEding.showToast('Bearer Token Sanctum berhasil diterbitkan.', 'success');
        }
    });

    document.getElementById('apiLogoutBtn').addEventListener('click', async () => {
        await callApi('POST', '/api/v1/logout', null, true);
        bearerToken = '';
        tokenStatus.textContent = 'Token dicabut (logout selesai).';
    });
});
</script>
@endpush
