<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'nim' => preg_replace('/\s+/', '', trim((string) $this->input('nim'))),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $tahunSekarang = (int) date('Y');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'nim' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9A-Za-z\-]+$/', 'unique:mahasiswas,nim'],
            'program_studi_id' => ['required', 'integer', 'exists:program_studis,id'],
            'angkatan' => ['required', 'integer', 'min:2018', 'max:'.($tahunSekarang + 1)],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap mahasiswa wajib diisi.',
            'email.required' => 'Email mahasiswa wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar pada LokEding.',
            'nim.required' => 'NIM mahasiswa wajib diisi.',
            'nim.unique' => 'NIM tersebut sudah terdaftar.',
            'nim.regex' => 'NIM hanya boleh berisi angka atau huruf.',
            'program_studi_id.required' => 'Program studi wajib dipilih.',
            'angkatan.required' => 'Tahun angkatan wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'email' => 'email',
            'nim' => 'NIM',
            'program_studi_id' => 'program studi',
            'angkatan' => 'tahun angkatan',
            'password' => 'kata sandi',
        ];
    }
}
