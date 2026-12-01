<?php

namespace App\Http\Requests;

use App\Models\CatatanPembimbing;
use App\Models\Mahasiswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCatatanPembimbingRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var CatatanPembimbing|null $catatan */
        $catatan = $this->route('catatan');
        if ($catatan !== null) {
            $dosenId = $this->user()?->dosen()->value('id');

            return $dosenId !== null && $catatan->dosen_id === $dosenId;
        }

        /** @var Mahasiswa|null $mahasiswa */
        $mahasiswa = $this->route('mahasiswa');

        return $mahasiswa !== null && ($this->user()?->can('beriCatatan', $mahasiswa) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'isi_catatan' => trim((string) $this->input('isi_catatan')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kategori_catatan' => ['required', 'string', Rule::in(CatatanPembimbing::KATEGORI_LIST)],
            'isi_catatan' => ['required', 'string', 'min:10', 'max:1500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kategori_catatan.required' => 'Kategori catatan wajib dipilih.',
            'isi_catatan.required' => 'Isi catatan pembimbing wajib ditulis.',
            'isi_catatan.min' => 'Catatan minimal 10 karakter agar informatif bagi mahasiswa.',
        ];
    }
}
