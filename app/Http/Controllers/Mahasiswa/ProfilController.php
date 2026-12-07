<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfilMahasiswaRequest;
use App\Services\MediaStorageService;
use App\Services\PdfDocumentService;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function __construct(
        private readonly MediaStorageService $media,
        private readonly QrCodeService $qrCode,
        private readonly PdfDocumentService $pdf,
    ) {}

    public function show(Request $request): RedirectResponse
    {
        $mahasiswa = $request->user()->mahasiswa()->firstOrFail();
        $this->authorize('updateProfil', $mahasiswa);

        return redirect()->route('profil.publik.nim', $mahasiswa->nim);
    }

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

        $oldPhoto = $mahasiswa->foto_profil;
        $newPhoto = $request->hasFile('foto_profil')
            ? $this->media->store($request->file('foto_profil'), 'foto-profil')
            : null;
        $shouldRemoveOld = ($newPhoto !== null && $oldPhoto) || (! empty($data['hapus_foto']) && $oldPhoto);

        try {
            $user->update(['name' => $data['name']]);

            if ($newPhoto !== null) {
                $mahasiswa->foto_profil = $newPhoto;
            } elseif (! empty($data['hapus_foto'])) {
                $mahasiswa->foto_profil = null;
            }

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
        } catch (\Throwable $e) {
            if ($newPhoto !== null) {
                $this->media->delete($newPhoto);
            }
            throw $e;
        }

        if ($shouldRemoveOld) {
            $this->media->delete($oldPhoto);
        }

        return redirect()->route('mahasiswa.profil.edit')
            ->with('success', 'Profil akademik, kontak, foto profil, dan media sosial Anda berhasil diperbarui.')
            ->with('popup_title', 'Profil Akademik Diperbarui');
    }

    public function cetak(Request $request): View
    {
        $mahasiswa = $this->loadMahasiswaForCetak($request);
        $profilUrl = route('profil.publik.nim', $mahasiswa->nim);
        $qrCodeSvg = $this->qrCode->svgDataUri($profilUrl, 4);

        return view('mahasiswa.profil.cetak', compact('mahasiswa', 'profilUrl', 'qrCodeSvg'));
    }

    public function cetakPdf(Request $request): Response
    {
        $mahasiswa = $this->loadMahasiswaForCetak($request);
        $profilUrl = route('profil.publik.nim', $mahasiswa->nim);
        $qrCodeDataUri = $this->qrCode->pngDataUri($profilUrl, 5);
        $fotoDataUri = $this->pdf->imageDataUri($mahasiswa->foto_profil);
        $daftarSosmed = $mahasiswa->daftarTautanSosial();

        $pdfBytes = $this->pdf->renderView(
            'pdf.cv-mahasiswa',
            compact('mahasiswa', 'profilUrl', 'qrCodeDataUri', 'fotoDataUri', 'daftarSosmed'),
            'a4',
            'portrait',
            'LokEding — Institut Teknologi Bangkalan · Verifikasi: '.$profilUrl
        );

        $filename = 'CV-Portofolio-'.$mahasiswa->nim.'-'.$mahasiswa->slug.'.pdf';

        return $this->pdf->toResponse(
            $pdfBytes,
            $filename,
            download: $request->boolean('download'),
            previewStream: $request->boolean('preview'),
        );
    }

    private function loadMahasiswaForCetak(Request $request): \App\Models\Mahasiswa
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

        return $mahasiswa;
    }
}
