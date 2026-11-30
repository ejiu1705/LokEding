<?php

namespace App\Http\Requests;

use App\Models\Kategori;
use Illuminate\Validation\Rule;

class UpdateKategoriRequest extends StoreKategoriRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Kategori $kategori */
        $kategori = $this->route('kategori');

        return [
            'nama' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('kategoris', 'slug')->ignore($kategori->id)],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ];
    }
}
