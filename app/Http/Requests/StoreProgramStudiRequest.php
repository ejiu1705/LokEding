<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProgramStudiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'kode_prodi' => strtoupper(trim((string) $this->input('kode_prodi'))),
            'nama' => trim((string) $this->input('nama')),
            'fakultas' => trim((string) $this->input('fakultas', 'Fakultas Teknik & Informatika')),
            'jenjang' => strtoupper(trim((string) $this->input('jenjang', 'S1'))),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kode_prodi' => ['required', 'string', 'max:20', Rule::unique('program_studis', 'kode_prodi')],
            'nama' => ['required', 'string', 'max:120'],
            'fakultas' => ['required', 'string', 'max:120'],
            'jenjang' => ['required', 'string', Rule::in(['D3', 'D4', 'S1', 'S2'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_prodi.required' => 'Kode program studi wajib diisi.',
            'kode_prodi.unique' => 'Kode program studi sudah terdaftar.',
            'nama.required' => 'Nama program studi wajib diisi.',
        ];
    }
}
