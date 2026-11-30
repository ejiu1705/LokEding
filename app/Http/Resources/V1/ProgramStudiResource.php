<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramStudiResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_prodi' => $this->kode_prodi,
            'nama' => $this->nama,
            'fakultas' => $this->fakultas,
            'jenjang' => $this->jenjang,
            'jumlah_mahasiswa' => $this->whenCounted('mahasiswas'),
        ];
    }
}
