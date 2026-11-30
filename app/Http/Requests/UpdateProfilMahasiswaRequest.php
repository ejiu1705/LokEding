<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfilMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('mahasiswa') && $this->user()?->mahasiswa !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'headline' => $this->filled('headline') ? trim((string) $this->input('headline')) : null,
            'bio' => $this->filled('bio') ? trim((string) $this->input('bio')) : null,
            'tautan_github' => $this->filled('tautan_github') ? trim((string) $this->input('tautan_github')) : null,
            'tautan_linkedin' => $this->filled('tautan_linkedin') ? trim((string) $this->input('tautan_linkedin')) : null,
            'tautan_website' => $this->filled('tautan_website') ? trim((string) $this->input('tautan_website')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $mahasiswa = $this->user()->mahasiswa;
        $tahunSekarang = (int) date('Y');

        return [
            'name' => ['required', 'string', 'max:120'],
            'program_studi_id' => ['required', 'integer', 'exists:program_studis,id'],
            'angkatan' => ['required', 'integer', 'min:2018', 'max:'.($tahunSekarang + 1)],
            'headline' => ['nullable', 'string', 'max:160'],
            'bio' => ['nullable', 'string', 'max:1500'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9\-]+$/', Rule::unique('mahasiswas', 'slug')->ignore($mahasiswa->id)],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'tautan_github' => ['nullable', 'url:http,https', 'max:255'],
            'tautan_linkedin' => ['nullable', 'url:http,https', 'max:255'],
            'tautan_website' => ['nullable', 'url:http,https', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'slug.regex' => 'Slug profil hanya boleh huruf kecil, angka, dan tanda hubung.',
            'slug.unique' => 'Slug profil sudah digunakan mahasiswa lain.',
            'foto_profil.image' => 'Foto profil harus berupa file gambar valid.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 4 MB.',
            'tautan_github.url' => 'Tautan GitHub harus diawali http:// atau https://.',
            'tautan_linkedin.url' => 'Tautan LinkedIn harus diawali http:// atau https://.',
            'tautan_website.url' => 'Tautan website harus diawali http:// atau https://.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'program_studi_id' => 'program studi',
            'foto_profil' => 'foto profil',
            'tautan_github' => 'tautan GitHub',
            'tautan_linkedin' => 'tautan LinkedIn',
            'tautan_website' => 'tautan website',
        ];
    }
}
