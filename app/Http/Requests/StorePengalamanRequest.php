<?php

namespace App\Http\Requests;

use App\Models\Pengalaman;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengalamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('mahasiswa') && $this->user()?->mahasiswa !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'judul_posisi' => trim((string) $this->input('judul_posisi')),
            'organisasi' => trim((string) $this->input('organisasi')),
            'deskripsi' => $this->filled('deskripsi') ? trim((string) $this->input('deskripsi')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul_posisi' => ['required', 'string', 'max:150'],
            'organisasi' => ['required', 'string', 'max:150'],
            'jenis' => ['required', 'string', Rule::in(Pengalaman::JENIS_LIST)],
            'tanggal_mulai' => ['required', 'date', 'before_or_equal:today'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul_posisi.required' => 'Judul posisi atau pencapaian wajib diisi.',
            'organisasi.required' => 'Nama organisasi atau institusi wajib diisi.',
            'jenis.required' => 'Jenis pengalaman wajib dipilih.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.before_or_equal' => 'Tanggal mulai tidak boleh melebihi tanggal hari ini.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'judul_posisi' => 'judul posisi',
            'tanggal_mulai' => 'tanggal mulai',
            'tanggal_selesai' => 'tanggal selesai',
        ];
    }
}
