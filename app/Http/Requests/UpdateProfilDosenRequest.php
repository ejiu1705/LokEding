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
            'no_hp' => ['nullable', 'string', 'max:30'],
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
        ];
    }
}
