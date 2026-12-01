<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSertifikatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('mahasiswa') && $this->user()?->mahasiswa !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'judul' => trim((string) $this->input('judul')),
            'penyelenggara' => trim((string) $this->input('penyelenggara')),
            'nomor_sertifikat' => strtoupper(trim((string) $this->input('nomor_sertifikat'))),
            'tautan_kredensial' => $this->filled('tautan_kredensial') ? trim((string) $this->input('tautan_kredensial')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kategori_id' => ['required', 'integer', 'exists:kategoris,id'],
            'judul' => ['required', 'string', 'max:180'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'nomor_sertifikat' => ['required', 'string', 'max:100', 'unique:sertifikats,nomor_sertifikat'],
            'tanggal_terbit' => ['required', 'date', 'before_or_equal:today'],
            'tanggal_kedaluwarsa' => ['nullable', 'date', 'after_or_equal:tanggal_terbit'],
            // [Tambahan di Luar Modul] Validasi ketat MIME & ukuran berkas 4 MB (aman di Vercel 4.5 MB)
            // Wajib pada rute web (tidak dapat di-bypass via header Accept: application/json)
            'file_sertifikat' => [$this->is('api/*') ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'tautan_kredensial' => ['nullable', 'url:http,https', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kategori_id.required' => 'Kategori sertifikat wajib dipilih.',
            'judul.required' => 'Judul sertifikat wajib diisi.',
            'penyelenggara.required' => 'Nama lembaga penyelenggara wajib diisi.',
            'nomor_sertifikat.required' => 'Nomor sertifikat wajib diisi.',
            'nomor_sertifikat.unique' => 'Nomor sertifikat tersebut sudah pernah didaftarkan.',
            'tanggal_terbit.required' => 'Tanggal terbit wajib diisi.',
            'tanggal_terbit.before_or_equal' => 'Tanggal terbit tidak boleh melebihi tanggal hari ini.',
            'tanggal_kedaluwarsa.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal terbit.',
            'file_sertifikat.required' => 'Berkas sertifikat (PDF/JPG/PNG) wajib diunggah.',
            'file_sertifikat.mimes' => 'Format berkas hanya boleh PDF, JPG, JPEG, atau PNG.',
            'file_sertifikat.max' => 'Ukuran berkas sertifikat maksimal 4 MB.',
            'tautan_kredensial.url' => 'Tautan kredensial harus berupa URL http:// atau https:// yang valid.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'kategori_id' => 'kategori sertifikat',
            'nomor_sertifikat' => 'nomor sertifikat',
            'tanggal_terbit' => 'tanggal terbit',
            'tanggal_kedaluwarsa' => 'tanggal kedaluwarsa',
            'file_sertifikat' => 'berkas sertifikat',
            'tautan_kredensial' => 'tautan kredensial',
        ];
    }
}
