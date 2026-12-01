<?php

namespace App\Http\Requests;

use App\Models\Keahlian;
use Closure;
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
        $mahasiswaId = $this->user()?->mahasiswa?->id;
        /** @var Keahlian|null $editing */
        $editing = $this->route('keahlian');

        return [
            'nama_keahlian' => [
                'required',
                'string',
                'max:100',
                function (string $attribute, mixed $value, Closure $fail) use ($mahasiswaId, $editing): void {
                    if (! $mahasiswaId) {
                        return;
                    }
                    $duplikat = Keahlian::query()
                        ->where('mahasiswa_id', $mahasiswaId)
                        ->when($editing, fn ($q) => $q->where('id', '!=', $editing->id))
                        ->whereRaw('LOWER(nama_keahlian) = ?', [mb_strtolower(trim((string) $value))])
                        ->exists();

                    if ($duplikat) {
                        $fail('Keahlian tersebut sudah tercatat di profil Anda.');
                    }
                },
            ],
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
