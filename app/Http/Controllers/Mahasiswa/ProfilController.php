<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfilMahasiswaRequest;
use App\Models\ProgramStudi;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}
    public function edit(Request $request): View
    {
        $mahasiswa = $request->user()->mahasiswa()->with(['user', 'programStudi', 'dosen.user'])->firstOrFail();
        $this->authorize('updateProfil', $mahasiswa);

        $programStudis = ProgramStudi::orderBy('nama')->get();

        return view('mahasiswa.profil.edit', compact('mahasiswa', 'programStudis'));
    }

    public function update(UpdateProfilMahasiswaRequest $request): RedirectResponse
    {
        $user = $request->user();
        $mahasiswa = $user->mahasiswa()->firstOrFail();
        $this->authorize('updateProfil', $mahasiswa);

        $data = $request->validated();

        $user->update(['name' => $data['name']]);

        // [Tambahan di Luar Modul] Unggah foto profil dengan nama acak & hapus foto lama
        if ($request->hasFile('foto_profil')) {
            $this->media->delete($mahasiswa->foto_profil);
            $mahasiswa->foto_profil = $this->media->store($request->file('foto_profil'), 'foto-profil');
        }

        $mahasiswa->fill([
            'program_studi_id' => $data['program_studi_id'],
            'angkatan' => $data['angkatan'],
            'headline' => $data['headline'],
            'bio' => $data['bio'],
            'slug' => $data['slug'],
            'tautan_github' => $data['tautan_github'],
            'tautan_linkedin' => $data['tautan_linkedin'],
            'tautan_website' => $data['tautan_website'],
        ]);
        $mahasiswa->save();

        return redirect()->route('mahasiswa.profil.edit')
            ->with('success', 'Profil akademik dan tautan publik Anda berhasil diperbarui.')
            ->with('popup_title', 'Profil Akademik Diperbarui');
    }
}
