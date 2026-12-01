@extends('layouts.dashboard')

@section('title', 'Tinjauan Bimbingan: ' . $mahasiswa->user->name . ' — LokEding ITB')
@section('page_title', 'Progres Mahasiswa Bimbingan')
@section('page_subtitle', $mahasiswa->user->name . ' · NIM ' . $mahasiswa->nim . ' · ' . $mahasiswa->programStudi->nama)

@section('page_actions')
    <a href="{{ route('profil.publik.nim', $mahasiswa->nim) }}" target="_blank" rel="noopener" class="btn btn-mint btn-sm">
        <i class="bi bi-box-arrow-up-right me-1"></i>Profil Publik
    </a>
    <a href="{{ route('dosen.dashboard') }}" class="btn btn-outline-slate btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Daftar Bimbingan
    </a>
@endsection

@section('content')
<div class="row g-4">
    {{-- Kolom Kiri: Sertifikat, Portofolio, Pengalaman --}}
    <div class="col-lg-8">
        {{-- Seluruh Sertifikat Mahasiswa (termasuk menunggu/ditolak untuk pembinaan) --}}
        <div class="lok-card mb-4" data-reveal>
            <div class="lok-card-header">
                <div>
                    <h2 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">Daftar Sertifikat ({{ $mahasiswa->sertifikats->count() }})</h2>
                    <div class="small text-secondary">Menampilkan seluruh status untuk pemantauan akademik</div>
                </div>
            </div>

            @if ($mahasiswa->sertifikats->isEmpty())
                <div class="p-4 text-center text-secondary small">Mahasiswa belum mengunggah sertifikat.</div>
            @else
                <div class="table-responsive">
                    <table class="table lok-table mb-0">
                        <thead>
                            <tr>
                                <th>Sertifikat</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th class="text-end">Berkas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mahasiswa->sertifikats as $srt)
                                <tr>
                                    <td>
                                        <div class="fw-semibold small" style="color: var(--itb-midnight);">{{ $srt->judul }}</div>
                                        <div class="font-mono-tabular text-secondary" style="font-size: 0.74rem;">
                                            {{ $srt->nomor_sertifikat }} · {{ $srt->penyelenggara }}
                                        </div>
                                        @if ($srt->verifikasiTerakhir?->catatan)
                                            <div class="mt-1 small" style="font-size: 0.75rem; color: {{ $srt->status_verifikasi === 'ditolak' ? 'var(--status-rejected)' : 'var(--text-secondary)' }};">
                                                <i class="bi bi-chat-left-text me-1"></i>BAAK: {{ $srt->verifikasiTerakhir->catatan }}
                                            </div>
                                        @endif
                                    </td>
                                    <td><span class="lok-badge lok-badge-prodi">{{ $srt->kategori->nama }}</span></td>
                                    <td><x-status-badge :status="$srt->status_verifikasi" /></td>
                                    <td class="text-end">
                                        @if ($srt->fileUrl())
                                            <button type="button" class="btn btn-mint btn-sm"
                                                    data-cert-preview
                                                    data-cert-title="{{ $srt->judul }}"
                                                    data-cert-issuer="{{ $srt->penyelenggara }}"
                                                    data-cert-number="{{ $srt->nomor_sertifikat }}"
                                                    data-cert-date="{{ $srt->tanggal_terbit?->translatedFormat('d M Y') }}"
                                                    data-cert-url="{{ $srt->fileUrl() }}"
                                                    data-cert-pdf="{{ $srt->isPdf() ? '1' : '0' }}"
                                                    data-cert-cred="{{ $srt->tautan_kredensial ?? '' }}">
                                                <i class="bi bi-eye me-1"></i>Lihat
                                            </button>
                                        @else
                                            <span class="small text-secondary">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Portofolio Karya --}}
        <div class="lok-card p-4 mb-4" data-reveal data-reveal-delay="80">
            <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Portofolio Karya ({{ $mahasiswa->portofolios->count() }})</h2>
            @if ($mahasiswa->portofolios->isEmpty())
                <div class="small text-secondary">Belum ada karya portofolio tercatat.</div>
            @else
                <div class="row g-3">
                    @foreach ($mahasiswa->portofolios as $porto)
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 border h-100 d-flex flex-column" style="background: var(--bg-canvas);">
                                <div class="font-mono-tabular small fw-semibold mb-1" style="color: var(--itb-cerulean);">{{ $porto->tahun }}</div>
                                <div class="fw-bold small mb-1" style="color: var(--itb-midnight);">{{ $porto->judul }}</div>
                                <p class="small text-secondary mb-2 flex-grow-1">{{ \Illuminate\Support\Str::limit($porto->deskripsi, 120) }}</p>
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    @foreach ($porto->daftarTeknologi() as $tech)
                                        <span class="lok-badge-tech">{{ $tech }}</span>
                                    @endforeach
                                </div>
                                <div class="d-flex gap-2 small">
                                    @if ($porto->tautan_demo)
                                        <a href="{{ $porto->tautan_demo }}" target="_blank" rel="noopener noreferrer">Demo <i class="bi bi-box-arrow-up-right"></i></a>
                                    @endif
                                    @if ($porto->tautan_repo)
                                        <a href="{{ $porto->tautan_repo }}" target="_blank" rel="noopener noreferrer">Repositori <i class="bi bi-github"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Pengalaman --}}
        <div class="lok-card p-4" data-reveal data-reveal-delay="120">
            <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Riwayat Pengalaman ({{ $mahasiswa->pengalamans->count() }})</h2>
            @if ($mahasiswa->pengalamans->isEmpty())
                <div class="small text-secondary">Belum ada riwayat pengalaman dicatat.</div>
            @else
                <div class="lok-timeline">
                    @foreach ($mahasiswa->pengalamans as $exp)
                        <div class="lok-timeline-item">
                            <span class="lok-timeline-dot"></span>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="fw-bold small" style="color: var(--itb-midnight);">{{ $exp->judul_posisi }}</span>
                                <span class="lok-badge lok-badge-prodi">{{ $exp->jenis }}</span>
                            </div>
                            <div class="small text-secondary">{{ $exp->organisasi }} · <span class="font-mono-tabular">{{ $exp->rentangPeriode() }}</span></div>
                            @if ($exp->deskripsi)
                                <p class="small text-secondary mt-1 mb-0">{{ $exp->deskripsi }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Kolom Kanan: Biodata Kontak, Keahlian & Catatan Rekomendasi Pembimbing --}}
    <div class="col-lg-4">
        <div class="lok-card p-4 mb-4" data-reveal data-reveal-delay="40">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                <h2 class="h6 fw-bold mb-0" style="color: var(--itb-midnight);">Kontak &amp; Kelengkapan</h2>
                <span class="lok-badge lok-badge-prodi font-mono-tabular">{{ $kelengkapan['persen'] }}%</span>
            </div>
            <div class="lok-progress-track mb-3">
                <div class="lok-progress-fill" data-bar-width="{{ $kelengkapan['persen'] }}"></div>
            </div>
            <dl class="row small mb-0 g-2">
                <dt class="col-4 text-secondary">Email</dt>
                <dd class="col-8 font-mono-tabular text-break mb-0">{{ $mahasiswa->user->email }}</dd>

                <dt class="col-4 text-secondary">No. HP/WA</dt>
                <dd class="col-8 font-mono-tabular mb-0">
                    @if ($mahasiswa->no_hp)
                        @if ($mahasiswa->whatsappUrl())
                            <a href="{{ $mahasiswa->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold">
                                <i class="bi bi-whatsapp me-1 text-success"></i>{{ $mahasiswa->no_hp }}
                            </a>
                        @else
                            {{ $mahasiswa->no_hp }}
                        @endif
                    @else
                        <span class="text-secondary">Belum diisi</span>
                    @endif
                </dd>
            </dl>
        </div>

        <div class="lok-card p-4 mb-4" data-reveal data-reveal-delay="60">
            <h2 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Keahlian Tercatat</h2>
            @if ($mahasiswa->keahlians->isEmpty())
                <div class="small text-secondary">Belum ada keahlian tercatat.</div>
            @else
                <div class="d-flex flex-column gap-2">
                    @foreach ($mahasiswa->keahlians as $skill)
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-semibold" style="color: var(--itb-midnight);">{{ $skill->nama_keahlian }}</span>
                                <span class="text-secondary">{{ $skill->tingkat }}</span>
                            </div>
                            <div class="lok-progress-track">
                                <div class="lok-progress-fill" data-bar-width="{{ $skill->persentaseKemahiran() }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Form Kirim Catatan & Rekomendasi Pembimbing --}}
        <div class="lok-card p-4 mb-4" data-reveal data-reveal-delay="110">
            <h2 class="h6 fw-bold mb-1" style="color: var(--itb-midnight);">Tulis Catatan / Rekomendasi</h2>
            <p class="small text-secondary mb-3">Catatan akan langsung tampil di dashboard mahasiswa bimbingan ini.</p>

            <form method="POST" action="{{ route('dosen.bimbingan.catatan.store', $mahasiswa) }}" data-submit-loading>
                @csrf
                <div class="mb-3">
                    <label for="kategori_catatan" class="form-label">Kategori</label>
                    <select id="kategori_catatan" name="kategori_catatan" class="form-select form-select-sm @error('kategori_catatan') is-invalid @enderror">
                        @foreach (\App\Models\CatatanPembimbing::KATEGORI_LIST as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori_catatan') === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori_catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="isi_catatan" class="form-label">Isi Catatan Pembimbing</label>
                    <textarea id="isi_catatan" name="isi_catatan" rows="4" required
                              placeholder="Berikan rekomendasi pengembangan kompetensi, masukan portofolio, atau apresiasi..."
                              class="form-control @error('isi_catatan') is-invalid @enderror">{{ old('isi_catatan') }}</textarea>
                    @error('isi_catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100" data-loading-text="Mengirim catatan...">
                    <i class="bi bi-send me-1"></i>Kirim Catatan Pembimbing
                </button>
            </form>
        </div>

        {{-- Riwayat Catatan Terkirim --}}
        <div class="lok-card p-4" data-reveal data-reveal-delay="160">
            <h3 class="h6 fw-bold mb-3" style="color: var(--itb-midnight);">Riwayat Catatan ({{ $mahasiswa->catatanPembimbings->count() }})</h3>
            @if ($mahasiswa->catatanPembimbings->isEmpty())
                <div class="small text-secondary">Belum ada catatan untuk mahasiswa ini.</div>
            @else
                <div class="d-flex flex-column gap-3">
                    @foreach ($mahasiswa->catatanPembimbings as $cat)
                        <div class="p-3 rounded-3 border" style="background: var(--bg-canvas);">
                            <div class="d-flex justify-content-between align-items-center gap-1 mb-1">
                                <div class="d-flex flex-wrap align-items-center gap-1">
                                    <span class="lok-badge lok-badge-prodi">{{ $cat->kategori_catatan }}</span>
                                    @if ($cat->dibaca_pada)
                                        <span class="lok-badge lok-badge-disetujui" style="font-size: 0.66rem;">
                                            <i class="bi bi-check2-all"></i>Sudah dibaca
                                        </span>
                                    @else
                                        <span class="lok-badge lok-badge-menunggu" style="font-size: 0.66rem;">
                                            <i class="bi bi-clock"></i>Belum dibaca
                                        </span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn btn-link btn-sm text-secondary p-0" title="Edit catatan"
                                            data-bs-toggle="collapse" data-bs-target="#editCatatan{{ $cat->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" action="{{ route('dosen.bimbingan.catatan.destroy', $cat) }}"
                                          data-confirm-delete="Hapus catatan pembimbing ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link btn-sm text-danger p-0" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <p class="small mb-1" style="color: var(--itb-midnight);">{{ $cat->isi_catatan }}</p>
                            <div class="font-mono-tabular text-secondary" style="font-size: 0.7rem;">
                                {{ $cat->created_at?->translatedFormat('d M Y, H:i') }}
                            </div>
                            <div class="collapse mt-2 pt-2 border-top" id="editCatatan{{ $cat->id }}">
                                <form method="POST" action="{{ route('dosen.bimbingan.catatan.update', $cat) }}" data-submit-loading>
                                    @csrf
                                    @method('PUT')
                                    <select name="kategori_catatan" class="form-select form-select-sm mb-2">
                                        @foreach (\App\Models\CatatanPembimbing::KATEGORI_LIST as $kat)
                                            <option value="{{ $kat }}" @selected($cat->kategori_catatan === $kat)>{{ $kat }}</option>
                                        @endforeach
                                    </select>
                                    <textarea name="isi_catatan" rows="3" required class="form-control form-control-sm mb-2">{{ $cat->isi_catatan }}</textarea>
                                    <button type="submit" class="btn btn-primary btn-sm w-100" data-loading-text="Menyimpan...">Simpan Perubahan</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
