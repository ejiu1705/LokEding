<?php

namespace App\Http\Requests;

use App\Models\Sertifikat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSertifikatRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Sertifikat|null $sertifikat */
        $sertifikat = $this->route('sertifikat');

        return $sertifikat !== null && ($this->user()?->can('update', $sertifikat) ?? false);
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
        /** @var Sertifikat $sertifikat */
        $sertifikat = $this->route('sertifikat');

        return [
            'kategori_id' => ['required', 'integer', 'exists:kategoris,id'],
            'judul' => ['required', 'string', 'max:180'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'nomor_sertifikat' => ['required', 'string', 'max:100', Rule::unique('sertifikats', 'nomor_sertifikat')->ignore($sertifikat->id)],
            'tanggal_terbit' => ['required', 'date', 'before_or_equal:today'],
            'tanggal_kedaluwarsa' => ['nullable', 'date', 'after_or_equal:tanggal_terbit'],
            'file_sertifikat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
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
            'nomor_sertifikat.unique' => 'Nomor sertifikat sudah digunakan pada dokumen lain.',
            'tanggal_terbit.before_or_equal' => 'Tanggal terbit tidak boleh melebihi tanggal hari ini.',
            'tanggal_kedaluwarsa.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal terbit.',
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
            'file_sertifikat' => 'berkas sertifikat',
            'tautan_kredensial' => 'tautan kredensial',
        ];
    }
}
