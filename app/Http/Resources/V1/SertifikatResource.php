<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SertifikatResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'penyelenggara' => $this->penyelenggara,
            'nomor_sertifikat' => $this->nomor_sertifikat,
            'tanggal_terbit' => $this->tanggal_terbit?->format('Y-m-d'),
            'tanggal_kedaluwarsa' => $this->tanggal_kedaluwarsa?->format('Y-m-d'),
            'status_verifikasi' => $this->status_verifikasi,
            'tautan_kredensial' => $this->tautan_kredensial,
            'file_url' => $this->fileUrl(),
            'is_pdf' => $this->isPdf(),
            'kategori' => new KategoriResource($this->whenLoaded('kategori')),
        ];
    }
}
