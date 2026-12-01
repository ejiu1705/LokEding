<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePortofolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('mahasiswa') && $this->user()?->mahasiswa !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'judul' => trim((string) $this->input('judul')),
            'deskripsi' => trim((string) $this->input('deskripsi')),
            'teknologi' => trim((string) $this->input('teknologi')),
            'tautan_demo' => $this->filled('tautan_demo') ? trim((string) $this->input('tautan_demo')) : null,
            'tautan_repo' => $this->filled('tautan_repo') ? trim((string) $this->input('tautan_repo')) : null,
            'hapus_thumbnail' => $this->boolean('hapus_thumbnail'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:180'],
            'deskripsi' => ['required', 'string', 'max:2500'],
            'teknologi' => ['required', 'string', 'max:255'],
            'tautan_demo' => ['nullable', 'url:http,https', 'max:255'],
            'tautan_repo' => ['nullable', 'url:http,https', 'max:255'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hapus_thumbnail' => ['boolean'],
            'tahun' => ['required', 'integer', 'min:2018', 'max:'.((int) date('Y') + 1)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul karya portofolio wajib diisi.',
            'deskripsi.required' => 'Deskripsi karya wajib diisi.',
            'teknologi.required' => 'Daftar teknologi yang digunakan wajib diisi.',
            'tautan_demo.url' => 'Tautan demo harus menggunakan skema http:// atau https://.',
            'tautan_repo.url' => 'Tautan repositori harus menggunakan skema http:// atau https://.',
            'thumbnail_file.image' => 'Thumbnail harus berupa gambar JPG, PNG, atau WEBP.',
            'thumbnail_file.max' => 'Ukuran thumbnail maksimal 4 MB.',
            'tahun.required' => 'Tahun pembuatan karya wajib diisi.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'tautan_demo' => 'tautan demo',
            'tautan_repo' => 'tautan repositori',
            'thumbnail_file' => 'gambar thumbnail',
        ];
    }
}
