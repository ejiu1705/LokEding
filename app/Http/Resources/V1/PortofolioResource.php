<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortofolioResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi,
            'teknologi' => $this->daftarTeknologi(),
            'tautan_demo' => $this->tautan_demo,
            'tautan_repo' => $this->tautan_repo,
            'thumbnail_url' => $this->thumbnailUrl(),
            'tahun' => $this->tahun,
        ];
    }
}
