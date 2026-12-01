<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfilMahasiswaRequest;
use App\Services\MediaStorageService;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function __construct(
        private readonly MediaStorageService $media,
        private readonly QrCodeService $qrCode,
    ) {}

    public function edit(Request $request): View
    {
        $mahasiswa = $request->user()->mahasiswa()->with(['user', 'programStudi', 'dosen.user'])->firstOrFail();
        $this->authorize('updateProfil', $mahasiswa);

        return view('mahasiswa.profil.edit', compact('mahasiswa'));
    }

    public function update(UpdateProfilMahasiswaRequest $request): RedirectResponse
    {
        $user = $request->user();
        $mahasiswa = $user->mahasiswa()->firstOrFail();
        $this->authorize('updateProfil', $mahasiswa);

        $data = $request->validated();

        $user->update(['name' => $data['name']]);

        // [Tambahan di Luar Modul] Unggah atau hapus foto profil dengan nama acak aman
        if ($request->hasFile('foto_profil')) {
            $this->media->delete($mahasiswa->foto_profil);
            $mahasiswa->foto_profil = $this->media->store($request->file('foto_profil'), 'foto-profil');
        } elseif (! empty($data['hapus_foto']) && $mahasiswa->foto_profil) {
            $this->media->delete($mahasiswa->foto_profil);
            $mahasiswa->foto_profil = null;
        }

        // NIM, Program Studi, & Angkatan dikunci BAAK (tidak ditimpa dari form mahasiswa)
        $mahasiswa->fill([
            'headline' => $data['headline'],
            'bio' => $data['bio'],
            'no_hp' => $data['no_hp'],
            'tampilkan_no_hp' => (bool) ($data['tampilkan_no_hp'] ?? false),
            'slug' => $data['slug'],
            'tautan_github' => $data['tautan_github'],
            'tautan_linkedin' => $data['tautan_linkedin'],
            'tautan_website' => $data['tautan_website'],
            'sosial_media' => $data['sosial_media'] ?? [],
        ]);
        $mahasiswa->save();

        return redirect()->route('mahasiswa.profil.edit')
            ->with('success', 'Profil akademik, kontak, foto profil, dan media sosial Anda berhasil diperbarui.')
            ->with('popup_title', 'Profil Akademik Diperbarui');
    }

    /**
     * Halaman Cetak CV / Portofolio PDF khusus pemilik akun yang sedang login (anti-IDOR).
     */
    public function cetak(Request $request): View
    {
        $mahasiswa = $request->user()->mahasiswa()->with([
            'user',
            'programStudi',
            'dosen.user',
            'sertifikatDisetujui' => fn ($q) => $q->with(['kategori', 'verifikasiTerakhir.admin'])->latest('tanggal_terbit'),
            'portofolios' => fn ($q) => $q->orderByDesc('tahun')->latest(),
            'keahlians' => fn ($q) => $q->orderByRaw("CASE tingkat WHEN 'Mahir' THEN 1 WHEN 'Menengah' THEN 2 ELSE 3 END")->orderBy('nama_keahlian'),
            'pengalamans' => fn ($q) => $q->orderByDesc('tanggal_mulai'),
        ])->firstOrFail();

        $this->authorize('updateProfil', $mahasiswa);

        $profilUrl = route('profil.publik.nim', $mahasiswa->nim);
        $qrCodeSvg = $this->qrCode->svgDataUri($profilUrl, 4);

        return view('mahasiswa.profil.cetak', compact('mahasiswa', 'profilUrl', 'qrCodeSvg'));
    }
}
