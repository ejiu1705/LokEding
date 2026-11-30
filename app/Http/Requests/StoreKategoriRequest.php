<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreKategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $nama = trim((string) $this->input('nama'));
        $slug = $this->filled('slug') ? Str::slug((string) $this->input('slug')) : Str::slug($nama);

        $this->merge([
            'nama' => $nama,
            'slug' => $slug,
            'deskripsi' => $this->filled('deskripsi') ? trim((string) $this->input('deskripsi')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('kategoris', 'slug')],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
        ];
    }
}
