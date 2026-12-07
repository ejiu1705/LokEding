@extends(auth()->check() ? 'layouts.dashboard' : 'layouts.public')

@section('title', 'Direktori Mahasiswa — LokEding Institut Teknologi Bangkalan')
@section('page_title', 'Direktori Mahasiswa')
@section('page_subtitle', 'Jelajahi profil, sertifikat terverifikasi, dan portofolio mahasiswa Institut Teknologi Bangkalan.')

@auth
    @section('page_actions')
        <span class="lok-badge lok-badge-prodi font-mono-tabular" data-dir-result-meta>
            Menampilkan {{ $mahasiswas->total() }} mahasiswa
        </span>
    @endsection
@endauth

@section('content')
@guest
<section class="lok-blueprint-surface py-4">
    <div class="container-fluid px-3 px-md-4 py-1" style="max-width: 1220px;">
        <div class="row align-items-end g-3">
            <div class="col-lg-8">
                <h1 class="h3 fw-bold text-white mb-1">Direktori Mahasiswa</h1>
                <p class="small mb-0" style="color: rgba(208, 235, 226, 0.84);">
                    Cari mahasiswa Institut Teknologi Bangkalan berdasarkan nama, NIM, program studi, atau keahlian.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <span class="font-mono-tabular small" data-dir-result-meta style="color: var(--itb-mint);">
                    Menampilkan {{ $mahasiswas->total() }} mahasiswa
                </span>
            </div>
        </div>
    </div>
</section>
@endguest

<div class="{{ auth()->check() ? '' : 'container-fluid px-3 px-md-4 py-4' }}" style="{{ auth()->check() ? '' : 'max-width: 1220px;' }}">
    <div class="lok-card p-3 p-md-4 mb-4" data-reveal>
        <form id="dirFilterForm" method="GET" action="{{ route('direktori.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label for="dirCari" class="form-label small mb-1">Nama / NIM / Headline</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-secondary"><i class="bi bi-search"></i></span>
                    <input id="dirCari" type="text" name="cari" value="{{ $cari }}"
                           placeholder="Ketik nama, NIM, atau topik..." class="form-control border-start-0">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <label for="dirProdi" class="form-label small mb-1">Program Studi</label>
                <select id="dirProdi" name="prodi" class="form-select form-select-sm">
                    <option value="">Semua Program Studi</option>
                    @foreach ($programStudis as $p)
                        <option value="{{ $p->id }}" @selected((string) $prodi === (string) $p->id)>
                            [{{ $p->kode_prodi }}] {{ $p->nama }} ({{ $p->mahasiswas_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="dirAngkatan" class="form-label small mb-1">Angkatan</label>
                <select id="dirAngkatan" name="angkatan" class="form-select form-select-sm font-mono-tabular">
                    <option value="">Semua</option>
                    @foreach ($daftarAngkatan as $th)
                        <option value="{{ $th }}" @selected((string) $angkatan === (string) $th)>{{ $th }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="dirKeahlian" class="form-label small mb-1">Keahlian</label>
                <input id="dirKeahlian" type="text" name="keahlian" value="{{ $keahlian }}"
                       placeholder="Mis. Laravel, SQL" class="form-control form-control-sm">
            </div>
            <div class="col-12 col-md-2">
                <label for="dirUrut" class="form-label small mb-1">Urutkan</label>
                <select id="dirUrut" name="urut" class="form-select form-select-sm">
                    <option value="sertifikat" @selected($urut === 'sertifikat')>Sertifikat Terbanyak</option>
                    <option value="angkatan" @selected($urut === 'angkatan')>Angkatan Terbaru</option>
                    <option value="terbaru" @selected($urut === 'terbaru')>Terakhir Diperbarui</option>
                </select>
            </div>
            <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2">
                <div class="d-flex gap-1 align-items-center lok-pill-scroll mw-100">
                    <span class="small text-secondary me-1">Cepat:</span>
                    @foreach ($keahlianPopuler->take(6) as $sk)
                        <button type="button" class="lok-filter-pill py-1 px-2 dir-skill-chip {{ $keahlian === $sk->nama_keahlian ? 'active' : '' }}"
                                style="font-size: 0.74rem;" data-skill="{{ $sk->nama_keahlian }}">
                            {{ $sk->nama_keahlian }}
                        </button>
                    @endforeach
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('direktori.index') }}" id="dirResetBtn" class="btn btn-outline-slate btn-sm">Reset</a>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Terapkan</button>
                </div>
            </div>
        </form>
    </div>

    <div id="dirErrorState" class="alert alert-danger d-none align-items-center justify-content-between" role="alert">
        <div class="small fw-semibold">
            <i class="bi bi-exclamation-octagon me-1"></i>
            <span id="dirErrorText">Gagal memuat data direktori. Silakan coba lagi.</span>
        </div>
        <button type="button" id="dirRetryBtn" class="btn btn-outline-danger btn-sm">Coba Lagi</button>
    </div>

    <div id="dirSkeleton" class="row g-3 d-none">
        @for ($i = 0; $i < 6; $i++)
            <div class="col-md-6 col-lg-4">
                <div class="lok-card p-4">
                    <div class="d-flex gap-3 mb-3">
                        <div class="lok-skeleton rounded-circle" style="width: 48px; height: 48px;"></div>
                        <div class="flex-grow-1">
                            <div class="lok-skeleton mb-2" style="height: 16px; width: 70%;"></div>
                            <div class="lok-skeleton" style="height: 12px; width: 45%;"></div>
                        </div>
                    </div>
                    <div class="lok-skeleton mb-2" style="height: 12px; width: 100%;"></div>
                    <div class="lok-skeleton mb-3" style="height: 12px; width: 82%;"></div>
                    <div class="d-flex gap-2">
                        <div class="lok-skeleton" style="height: 22px; width: 70px;"></div>
                        <div class="lok-skeleton" style="height: 22px; width: 64px;"></div>
                    </div>
                </div>
            </div>
        @endfor
    </div>

    <div id="dirGridContainer">
        @if ($mahasiswas->isEmpty())
            <x-empty-state icon="bi-search"
                           title="Mahasiswa tidak ditemukan"
                           description="Tidak ada profil mahasiswa ITB yang cocok dengan kriteria pencarian saat ini. Coba kata kunci atau program studi lain."
                           :actionUrl="route('direktori.index')"
                           actionLabel="Tampilkan Semua Mahasiswa" />
        @else
            <div class="lok-masonry-grid lok-masonry-lg-3">
                @foreach ($mahasiswas as $idx => $mhs)
                    <div class="lok-masonry-item" data-reveal data-reveal-delay="{{ ($idx % 3) * 55 }}">
                        <div class="lok-card lok-card-interactive p-3 p-md-4 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <div class="lok-avatar" style="width: 50px; height: 50px; font-size: 0.95rem;">
                                    @if ($mhs->fotoUrl())
                                        <img src="{{ $mhs->fotoUrl() }}" alt="{{ $mhs->user->name }}">
                                    @else
                                        {{ $mhs->inisial() }}
                                    @endif
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <h2 class="h6 fw-bold mb-0 lh-sm text-break" style="color: var(--itb-midnight);">
                                        <a href="{{ route('profil.publik.nim', $mhs->nim) }}" class="text-decoration-none" style="color: inherit;">
                                            {{ $mhs->user->name }}
                                        </a>
                                    </h2>
                                    <div class="font-mono-tabular small text-secondary" style="font-size: 0.76rem;">
                                        {{ $mhs->nim }} · {{ $mhs->programStudi->kode_prodi }} · {{ $mhs->angkatan }}
                                    </div>
                                    <div class="small text-secondary mt-1">
                                        {{ \Illuminate\Support\Str::limit($mhs->headline ?: $mhs->programStudi->nama, 72) }}
                                    </div>
                                </div>
                            </div>

                            @if ($mhs->keahlians->isNotEmpty())
                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    @foreach ($mhs->keahlians->take(3) as $skill)
                                        <span class="lok-badge-tech">{{ $skill->nama_keahlian }}</span>
                                    @endforeach
                                    @if ($mhs->keahlians_count > 3)
                                        <span class="lok-badge-tech">+{{ $mhs->keahlians_count - 3 }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div class="d-flex gap-3 font-mono-tabular small">
                                    <span style="color: var(--status-approved);" title="Sertifikat Terverifikasi">
                                        <i class="bi bi-patch-check-fill me-1"></i>{{ $mhs->sertifikat_disetujui_count }}
                                    </span>
                                    <span style="color: var(--itb-slate);" title="Portofolio">
                                        <i class="bi bi-kanban me-1"></i>{{ $mhs->portofolios_count }}
                                    </span>
                                </div>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-outline-slate btn-sm"
                                            data-copy-text="{{ route('profil.publik.nim', $mhs->nim) }}"
                                            data-copy-label="Tautan profil {{ $mhs->user->name }} disalin."
                                            title="Salin Tautan Profil">
                                        <i class="bi bi-share"></i>
                                    </button>
                                    <a href="{{ route('profil.publik.nim', $mhs->nim) }}" class="btn btn-mint btn-sm">
                                        Buka Profil <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center" id="dirServerPagination">
                {{ $mahasiswas->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('dirFilterForm');
    const cariInput = document.getElementById('dirCari');
    const prodiSelect = document.getElementById('dirProdi');
    const angkatanSelect = document.getElementById('dirAngkatan');
    const keahlianInput = document.getElementById('dirKeahlian');
    const urutSelect = document.getElementById('dirUrut');
    const container = document.getElementById('dirGridContainer');
    const skeleton = document.getElementById('dirSkeleton');
    const errorBox = document.getElementById('dirErrorState');
    const errorText = document.getElementById('dirErrorText');
    const retryBtn = document.getElementById('dirRetryBtn');
    const metaEls = document.querySelectorAll('[data-dir-result-meta]');

    let timer = null;
    let activeAbortController = null;
    const esc = (v) => window.LokEding.esc(v);

    async function fetchDirektori(page = 1) {
        if (activeAbortController) {
            activeAbortController.abort();
        }
        const controller = new AbortController();
        activeAbortController = controller;

        const params = new URLSearchParams();
        if (cariInput.value.trim()) params.set('cari', cariInput.value.trim());
        if (prodiSelect.value) params.set('prodi', prodiSelect.value);
        if (angkatanSelect && angkatanSelect.value) params.set('angkatan', angkatanSelect.value);
        if (keahlianInput.value.trim()) params.set('keahlian', keahlianInput.value.trim());
        if (urutSelect.value) params.set('urut', urutSelect.value);
        if (page > 1) params.set('page', String(page));

        errorBox.classList.add('d-none');
        errorBox.classList.remove('d-flex');
        skeleton.classList.remove('d-none');
        container.classList.add('d-none');

        try {
            const res = await fetch(`/api/v1/mahasiswa?${params.toString()}`, {
                headers: { 'Accept': 'application/json' },
                signal: controller.signal,
            });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const json = await res.json();
            if (activeAbortController !== controller) return;
            renderHasil(json);
            const urlBar = params.toString() ? `/direktori?${params.toString()}` : '/direktori';
            window.history.replaceState({}, '', urlBar);
        } catch (err) {
            if (err?.name === 'AbortError') return;
            errorText.textContent = 'Gagal memuat data direktori. Silakan coba lagi.';
            errorBox.classList.remove('d-none');
            errorBox.classList.add('d-flex');
        } finally {
            if (activeAbortController === controller) {
                skeleton.classList.add('d-none');
                container.classList.remove('d-none');
            }
        }
    }

    function renderHasil(json) {
        const items = json.data || [];
        const meta = json.meta || { total: items.length, current_page: 1, last_page: 1 };
        metaEls.forEach((el) => {
            el.textContent = `Menampilkan ${meta.total} mahasiswa`;
        });

        if (items.length === 0) {
            container.innerHTML = `
                <div class="lok-card p-5 text-center">
                    <i class="bi bi-search fs-2 d-block mb-2" style="color: var(--itb-cerulean);"></i>
                    <h3 class="h6 fw-bold mb-1">Mahasiswa tidak ditemukan</h3>
                    <p class="small text-secondary mb-3">Tidak ada profil mahasiswa ITB yang sesuai dengan filter Anda.</p>
                    <a href="/direktori" class="btn btn-primary btn-sm">Reset Pencarian</a>
                </div>`;
            return;
        }

        const cards = items.map((mhs) => {
            const avatar = mhs.foto_url
                ? `<img src="${esc(mhs.foto_url)}" alt="${esc(mhs.nama)}">`
                : esc(mhs.inisial || 'IT');
            const skills = (mhs.keahlian || []).slice(0, 3)
                .map((k) => `<span class="lok-badge-tech">${esc(k.nama_keahlian)}</span>`)
                .join('');
            const prodiKode = mhs.program_studi ? esc(mhs.program_studi.kode_prodi) : '-';
            const prodiNama = mhs.program_studi ? esc(mhs.program_studi.nama) : '';
            const headline = mhs.headline ? esc(mhs.headline) : prodiNama;

            const skillsBlock = skills ? `<div class="d-flex flex-wrap gap-1 mb-3">${skills}</div>` : '';

            return `
                <div class="lok-masonry-item">
                    <div class="lok-card lok-card-interactive p-3 p-md-4 d-flex flex-column">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="lok-avatar" style="width: 50px; height: 50px; font-size: 0.95rem;">${avatar}</div>
                            <div class="min-w-0 flex-grow-1">
                                <h2 class="h6 fw-bold mb-0 lh-sm text-break" style="color: var(--itb-midnight);">
                                    <a href="${esc(mhs.profil_url)}" class="text-decoration-none" style="color: inherit;">${esc(mhs.nama)}</a>
                                </h2>
                                <div class="font-mono-tabular small text-secondary" style="font-size: 0.76rem;">
                                    ${esc(mhs.nim)} · ${prodiKode} · ${esc(mhs.angkatan)}
                                </div>
                                <div class="small text-secondary mt-1">${headline}</div>
                            </div>
                        </div>
                        ${skillsBlock}
                        <div class="pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex gap-3 font-mono-tabular small">
                                <span style="color: var(--status-approved);"><i class="bi bi-patch-check-fill me-1"></i>${esc(mhs.jumlah_sertifikat_disetujui ?? 0)}</span>
                                <span style="color: var(--itb-slate);"><i class="bi bi-kanban me-1"></i>${esc(mhs.jumlah_portofolio ?? 0)}</span>
                            </div>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-outline-slate btn-sm"
                                        data-copy-text="${esc(mhs.profil_url)}"
                                        data-copy-label="Tautan profil ${esc(mhs.nama)} disalin."
                                        title="Salin Tautan Profil">
                                    <i class="bi bi-share"></i>
                                </button>
                                <a href="${esc(mhs.profil_url)}" class="btn btn-mint btn-sm">Buka Profil <i class="bi bi-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>`;
        }).join('');

        let pagHtml = '';
        if (meta.last_page > 1) {
            const pages = [];
            for (let p = 1; p <= meta.last_page; p++) {
                pages.push(`<li class="page-item ${p === meta.current_page ? 'active' : ''}">
                    <button type="button" class="page-link dir-page-btn" data-page="${p}">${p}</button>
                </li>`);
            }
            pagHtml = `<nav class="mt-4 d-flex justify-content-center"><ul class="pagination pagination-sm">${pages.join('')}</ul></nav>`;
        }

        container.innerHTML = `<div class="lok-masonry-grid lok-masonry-lg-3">${cards}</div>${pagHtml}`;
        window.LokEding?.refreshLayout?.();
        container.querySelectorAll('.dir-page-btn').forEach((btn) => {
            btn.addEventListener('click', () => fetchDirektori(Number(btn.dataset.page)));
        });
    }

    const debouncedFetch = () => {
        clearTimeout(timer);
        timer = setTimeout(() => fetchDirektori(1), 280);
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        fetchDirektori(1);
    });
    cariInput.addEventListener('input', debouncedFetch);
    keahlianInput.addEventListener('input', debouncedFetch);
    prodiSelect.addEventListener('change', () => fetchDirektori(1));
    if (angkatanSelect) angkatanSelect.addEventListener('change', () => fetchDirektori(1));
    urutSelect.addEventListener('change', () => fetchDirektori(1));
    retryBtn.addEventListener('click', () => fetchDirektori(1));

    document.querySelectorAll('.dir-skill-chip').forEach((chip) => {
        chip.addEventListener('click', () => {
            keahlianInput.value = chip.dataset.skill || '';
            document.querySelectorAll('.dir-skill-chip').forEach((c) => c.classList.remove('active'));
            chip.classList.add('active');
            fetchDirektori(1);
        });
    });
});
</script>
@endpush
