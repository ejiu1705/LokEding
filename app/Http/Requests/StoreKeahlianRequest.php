<?php

namespace App\Http\Requests;

use App\Models\Keahlian;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKeahlianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('mahasiswa') && $this->user()?->mahasiswa !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama_keahlian' => trim((string) $this->input('nama_keahlian')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_keahlian' => ['required', 'string', 'max:100'],
            'tingkat' => ['required', 'string', Rule::in(Keahlian::TINGKAT_LIST)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_keahlian.required' => 'Nama keahlian wajib diisi.',
            'tingkat.required' => 'Tingkat kemahiran wajib dipilih.',
            'tingkat.in' => 'Pilih tingkat kemahiran yang valid: Dasar, Menengah, atau Mahir.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_keahlian' => 'nama keahlian',
            'tingkat' => 'tingkat kemahiran',
        ];
    }
}
