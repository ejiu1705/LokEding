<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'nim' => $this->filled('nim') ? preg_replace('/\s+/', '', trim((string) $this->input('nim'))) : null,
            'nidn' => $this->filled('nidn') ? preg_replace('/\s+/', '', trim((string) $this->input('nidn'))) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $role = (string) $this->input('role');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', 'string', Rule::in(['admin', 'dosen', 'mahasiswa'])],
            'password' => ['required', Password::min(8)],
            'program_studi_id' => [Rule::requiredIf(in_array($role, ['dosen', 'mahasiswa'], true)), 'nullable', 'integer', 'exists:program_studis,id'],
            'nim' => [Rule::requiredIf($role === 'mahasiswa'), 'nullable', 'string', 'max:30', 'unique:mahasiswas,nim'],
            'angkatan' => [Rule::requiredIf($role === 'mahasiswa'), 'nullable', 'integer', 'min:2018', 'max:'.((int) date('Y') + 1)],
            'dosen_id' => ['nullable', 'integer', 'exists:dosens,id'],
            'nidn' => [Rule::requiredIf($role === 'dosen'), 'nullable', 'string', 'max:30', 'unique:dosens,nidn'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'role.in' => 'Peran harus admin, dosen, atau mahasiswa.',
            'nim.required' => 'NIM wajib diisi untuk akun mahasiswa.',
            'nim.unique' => 'NIM sudah digunakan.',
            'nidn.required' => 'NIDN wajib diisi untuk akun dosen.',
            'nidn.unique' => 'NIDN sudah digunakan.',
        ];
    }
}
