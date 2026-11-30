<?php

namespace App\Http\Requests;

use App\Models\Sertifikat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiSertifikatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('verifikasi-sertifikat') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'catatan' => $this->filled('catatan') ? trim((string) $this->input('catatan')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in([Sertifikat::STATUS_DISETUJUI, Sertifikat::STATUS_DITOLAK])],
            'catatan' => [
                Rule::requiredIf(fn () => $this->input('status') === Sertifikat::STATUS_DITOLAK),
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Keputusan verifikasi wajib dipilih.',
            'status.in' => 'Status verifikasi hanya boleh disetujui atau ditolak.',
            'catatan.required' => 'Catatan alasan penolakan wajib diisi agar mahasiswa dapat memperbaiki berkas.',
        ];
    }
}
