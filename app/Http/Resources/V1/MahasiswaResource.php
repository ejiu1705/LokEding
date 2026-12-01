<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nim' => $this->nim,
            'slug' => $this->slug,
            'nama' => $this->whenLoaded('user', fn () => $this->user->name),
            'inisial' => $this->inisial(),
            'angkatan' => $this->angkatan,
            'headline' => $this->headline,
            'bio' => $this->bio,
            'foto_url' => $this->fotoUrl(),
            'no_hp' => $this->tampilkan_no_hp ? $this->no_hp : null,
            'tautan_github' => $this->tautan_github,
            'tautan_linkedin' => $this->tautan_linkedin,
            'tautan_website' => $this->tautan_website,
            'sosial_media' => $this->daftarTautanSosial(),
            'profil_url' => route('profil.publik.nim', $this->nim),
            'program_studi' => new ProgramStudiResource($this->whenLoaded('programStudi')),
            'dosen_pembimbing' => $this->whenLoaded('dosen', fn () => $this->dosen ? [
                'nama' => $this->dosen->relationLoaded('user') ? $this->dosen->user->name : null,
                'nidn' => $this->dosen->nidn,
            ] : null),
            'jumlah_sertifikat_disetujui' => $this->whenCounted('sertifikatDisetujui'),
            'jumlah_portofolio' => $this->whenCounted('portofolios'),
            'jumlah_keahlian' => $this->whenCounted('keahlians'),
            'sertifikat_terverifikasi' => SertifikatResource::collection($this->whenLoaded('sertifikatDisetujui')),
            'portofolio' => PortofolioResource::collection($this->whenLoaded('portofolios')),
            'keahlian' => $this->whenLoaded('keahlians', fn () => $this->keahlians->map(fn ($k) => [
                'id' => $k->id,
                'nama_keahlian' => $k->nama_keahlian,
                'tingkat' => $k->tingkat,
            ])->values()),
            'pengalaman' => $this->whenLoaded('pengalamans', fn () => $this->pengalamans->map(fn ($p) => [
                'id' => $p->id,
                'judul_posisi' => $p->judul_posisi,
                'organisasi' => $p->organisasi,
                'jenis' => $p->jenis,
                'periode' => $p->rentangPeriode(),
                'deskripsi' => $p->deskripsi,
            ])->values()),
        ];
    }
}
