<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfilDosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('dosen') && $this->user()?->dosen !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'jabatan' => trim((string) $this->input('jabatan')),
            'no_hp' => $this->filled('no_hp') ? trim((string) $this->input('no_hp')) : null,
            'hapus_foto' => $this->boolean('hapus_foto'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'jabatan' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hapus_foto' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap dosen wajib diisi.',
            'jabatan.required' => 'Jabatan fungsional wajib diisi.',
            'no_hp.regex' => 'Format nomor HP/WA tidak valid.',
            'foto_profil.image' => 'Foto profil harus berupa gambar JPG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 4 MB.',
        ];
    }
}
