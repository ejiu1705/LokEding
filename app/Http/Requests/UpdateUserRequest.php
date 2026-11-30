<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends StoreUserRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User $pengguna */
        $pengguna = $this->route('pengguna');
        $role = (string) $this->input('role');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'role' => ['required', 'string', Rule::in(['admin', 'dosen', 'mahasiswa'])],
            'password' => ['nullable', Password::min(8)],
            'program_studi_id' => [Rule::requiredIf(in_array($role, ['dosen', 'mahasiswa'], true)), 'nullable', 'integer', 'exists:program_studis,id'],
            'nim' => [
                Rule::requiredIf($role === 'mahasiswa'),
                'nullable',
                'string',
                'max:30',
                Rule::unique('mahasiswas', 'nim')->ignore($pengguna->mahasiswa?->id),
            ],
            'angkatan' => [Rule::requiredIf($role === 'mahasiswa'), 'nullable', 'integer', 'min:2018', 'max:'.((int) date('Y') + 1)],
            'dosen_id' => ['nullable', 'integer', 'exists:dosens,id'],
            'nidn' => [
                Rule::requiredIf($role === 'dosen'),
                'nullable',
                'string',
                'max:30',
                Rule::unique('dosens', 'nidn')->ignore($pengguna->dosen?->id),
            ],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:30'],
        ];
    }
}
