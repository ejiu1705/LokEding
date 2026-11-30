<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCatatanPembimbingRequest;
use App\Http\Requests\UpdateProfilDosenRequest;
use App\Models\CatatanPembimbing;
use App\Models\Mahasiswa;
use App\Models\Sertifikat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();
        $cari = trim((string) $request->query('cari', ''));
        $filter = (string) $request->query('filter', '');

        $mahasiswas = $dosen->mahasiswas()
            ->with(['user', 'programStudi'])
            ->withCount([
                'sertifikats',
                'sertifikats as disetujui_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DISETUJUI),
                'sertifikats as menunggu_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_MENUNGGU),
                'sertifikats as ditolak_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DITOLAK),
                'portofolios',
                'keahlians',
                'pengalamans',
            ])
            ->when($cari !== '', fn ($q) => $q->cari($cari))
            ->when($filter === 'perhatian', fn ($q) => $q->whereHas('sertifikats', fn ($s) => $s->ditolak()))
            ->when($filter === 'menunggu', fn ($q) => $q->whereHas('sertifikats', fn ($s) => $s->menunggu()))
            ->when($filter === 'belum_sah', fn ($q) => $q->whereDoesntHave('sertifikats', fn ($s) => $s->disetujui()))
            ->orderBy('nim')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'total_bimbingan' => $dosen->mahasiswas()->count(),
            'total_sertifikat_disetujui' => Sertifikat::disetujui()
                ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosen->id))
                ->count(),
            'total_sertifikat_menunggu' => Sertifikat::menunggu()
                ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosen->id))
                ->count(),
            'total_sertifikat_ditolak' => Sertifikat::ditolak()
                ->whereHas('mahasiswa', fn ($q) => $q->where('dosen_id', $dosen->id))
                ->count(),
            'total_catatan' => $dosen->catatanPembimbings()->count(),
        ];

        return view('dosen.dashboard', compact('dosen', 'mahasiswas', 'ringkasan', 'cari', 'filter'));
    }

    public function show(Mahasiswa $mahasiswa): View
    {
        // Modul VI: Anti-IDOR Dosen (403 Forbidden jika bukan mahasiswa perwaliannya)
        $this->authorize('viewBimbingan', $mahasiswa);

        $mahasiswa->load([
            'user',
            'programStudi',
            'dosen.user',
            'sertifikats' => fn ($q) => $q->with(['kategori', 'verifikasiTerakhir.admin'])->latest('tanggal_terbit'),
            'portofolios' => fn ($q) => $q->orderByDesc('tahun'),
            'keahlians' => fn ($q) => $q->orderBy('nama_keahlian'),
            'pengalamans' => fn ($q) => $q->orderByDesc('tanggal_mulai'),
            'catatanPembimbings' => fn ($q) => $q->with('dosen.user')->latest(),
        ]);

        return view('dosen.bimbingan-show', compact('mahasiswa'));
    }

    public function storeCatatan(StoreCatatanPembimbingRequest $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $this->authorize('beriCatatan', $mahasiswa);
        $dosen = $request->user()->dosen()->firstOrFail();

        $catatan = new CatatanPembimbing($request->validated());
        $catatan->mahasiswa_id = $mahasiswa->id;
        $catatan->dosen_id = $dosen->id;
        $catatan->save();

        return redirect()->route('dosen.bimbingan.show', $mahasiswa)
            ->with('success', 'Catatan pembimbing berhasil dikirim dan akan memunculkan notifikasi pada dashboard mahasiswa.')
            ->with('popup_title', 'Catatan Pembimbing Terkirim');
    }

    public function destroyCatatan(Request $request, CatatanPembimbing $catatan): RedirectResponse
    {
        $dosen = $request->user()->dosen()->firstOrFail();
        abort_unless($catatan->dosen_id === $dosen->id, 403);

        $mahasiswaId = $catatan->mahasiswa_id;
        $catatan->delete();

        return redirect()->route('dosen.bimbingan.show', $mahasiswaId)
            ->with('success', 'Catatan pembimbing berhasil dihapus.');
    }

    public function catatanIndex(Request $request): View
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();
        $kategori = (string) $request->query('kategori', '');
        $statusBaca = (string) $request->query('baca', '');

        $catatans = $dosen->catatanPembimbings()
            ->with(['mahasiswa.user', 'mahasiswa.programStudi'])
            ->when(in_array($kategori, CatatanPembimbing::KATEGORI_LIST, true), fn ($q) => $q->where('kategori_catatan', $kategori))
            ->when($statusBaca === 'belum', fn ($q) => $q->whereNull('dibaca_pada'))
            ->when($statusBaca === 'sudah', fn ($q) => $q->whereNotNull('dibaca_pada'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dosen.catatan-index', compact('dosen', 'catatans', 'kategori', 'statusBaca'));
    }

    public function laporan(Request $request): View
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();

        $mahasiswas = $dosen->mahasiswas()
            ->with(['user', 'programStudi'])
            ->withCount([
                'sertifikats',
                'sertifikats as disetujui_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DISETUJUI),
                'sertifikats as menunggu_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_MENUNGGU),
                'sertifikats as ditolak_count' => fn ($q) => $q->where('status_verifikasi', Sertifikat::STATUS_DITOLAK),
                'portofolios',
                'keahlians',
                'pengalamans',
                'catatanPembimbings',
            ])
            ->orderBy('nim')
            ->get();

        return view('dosen.laporan', compact('dosen', 'mahasiswas'));
    }

    public function editProfil(Request $request): View
    {
        $dosen = $request->user()->dosen()->with(['user', 'programStudi'])->firstOrFail();

        return view('dosen.profil-edit', compact('dosen'));
    }

    public function updateProfil(UpdateProfilDosenRequest $request): RedirectResponse
    {
        $user = $request->user();
        $dosen = $user->dosen()->firstOrFail();
        $data = $request->validated();

        $user->update(['name' => $data['name']]);
        $dosen->update([
            'jabatan' => $data['jabatan'],
            'no_hp' => $data['no_hp'],
        ]);

        return redirect()->route('dosen.profil.edit')
            ->with('success', 'Profil dosen pembimbing berhasil diperbarui.')
            ->with('popup_title', 'Profil Dosen Diperbarui');
    }
}
