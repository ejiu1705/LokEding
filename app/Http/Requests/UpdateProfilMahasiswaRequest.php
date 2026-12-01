<?php

namespace App\Http\Requests;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProfilMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('mahasiswa') && $this->user()?->mahasiswa !== null;
    }

    protected function prepareForValidation(): void
    {
        $rawSosmed = $this->input('sosial_media', []);
        $cleanedSosmed = [];
        if (is_array($rawSosmed)) {
            foreach ($rawSosmed as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $platform = strtolower(trim((string) ($row['platform'] ?? '')));
                $label = trim((string) ($row['label'] ?? ''));
                $url = trim((string) ($row['url'] ?? ''));
                // Abaikan baris kosong agar repeater dinamis tidak memicu error validasi palsu
                if ($url === '' && $label === '') {
                    continue;
                }
                $cleanedSosmed[] = [
                    'platform' => $platform !== '' ? $platform : 'lainnya',
                    'label' => $label,
                    'url' => $url,
                ];
            }
        }

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'headline' => $this->filled('headline') ? trim((string) $this->input('headline')) : null,
            'bio' => $this->filled('bio') ? trim((string) $this->input('bio')) : null,
            'no_hp' => $this->filled('no_hp') ? trim((string) $this->input('no_hp')) : null,
            'tampilkan_no_hp' => $this->boolean('tampilkan_no_hp'),
            'hapus_foto' => $this->boolean('hapus_foto'),
            'tautan_github' => $this->filled('tautan_github') ? trim((string) $this->input('tautan_github')) : null,
            'tautan_linkedin' => $this->filled('tautan_linkedin') ? trim((string) $this->input('tautan_linkedin')) : null,
            'tautan_website' => $this->filled('tautan_website') ? trim((string) $this->input('tautan_website')) : null,
            'sosial_media' => $cleanedSosmed,
        ]);
    }

    /**
     * NIM, Program Studi, dan Tahun Angkatan dikunci oleh BAAK (tidak dapat diubah sendiri oleh mahasiswa).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $mahasiswa = $this->user()->mahasiswa;
        $platformKeys = array_keys(Mahasiswa::SOSMED_PLATFORMS);

        return [
            'name' => ['required', 'string', 'max:120'],
            'headline' => ['nullable', 'string', 'max:160'],
            'bio' => ['nullable', 'string', 'max:1500'],
            'no_hp' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'tampilkan_no_hp' => ['boolean'],
            'hapus_foto' => ['boolean'],
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9\-]+$/', Rule::unique('mahasiswas', 'slug')->ignore($mahasiswa->id)],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'tautan_github' => [
                'nullable',
                'url:http,https',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && $value !== '' && ! Mahasiswa::urlCocokDomain($value, Mahasiswa::PRIMARY_LINK_DOMAINS['github'])) {
                        $fail('Tautan GitHub harus berasal dari domain resmi github.com.');
                    }
                },
            ],
            'tautan_linkedin' => [
                'nullable',
                'url:http,https',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && $value !== '' && ! Mahasiswa::urlCocokDomain($value, Mahasiswa::PRIMARY_LINK_DOMAINS['linkedin'])) {
                        $fail('Tautan LinkedIn harus berasal dari domain resmi linkedin.com.');
                    }
                },
            ],
            'tautan_website' => ['nullable', 'url:http,https', 'max:255'],
            'sosial_media' => ['nullable', 'array', 'max:8'],
            'sosial_media.*.platform' => ['required', 'string', Rule::in($platformKeys)],
            'sosial_media.*.label' => ['nullable', 'string', 'max:40'],
            'sosial_media.*.url' => ['required', 'url:http,https', 'max:255'],
        ];
    }

    /**
     * Validasi lanjutan: pastikan setiap URL media sosial cocok dengan domain resmi platform yang dipilih.
     *
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $rows = $this->input('sosial_media', []);
                if (! is_array($rows)) {
                    return;
                }

                foreach ($rows as $idx => $row) {
                    if (! is_array($row)) {
                        continue;
                    }

                    $platform = (string) ($row['platform'] ?? '');
                    $url = (string) ($row['url'] ?? '');
                    if ($url === '' || $validator->errors()->has("sosial_media.{$idx}.url")) {
                        continue;
                    }

                    $meta = Mahasiswa::SOSMED_PLATFORMS[$platform] ?? null;
                    if ($meta === null) {
                        continue;
                    }

                    if (! Mahasiswa::urlSesuaiPlatform($platform, $url)) {
                        $daftarDomain = implode(', ', $meta['domains']);
                        $validator->errors()->add(
                            "sosial_media.{$idx}.url",
                            "Tautan tidak sesuai dengan platform {$meta['label']}. Gunakan domain resmi: {$daftarDomain}."
                        );
                    }
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'no_hp.regex' => 'Format nomor telepon / WhatsApp tidak valid (gunakan 8–25 angka/simbol + -).',
            'slug.regex' => 'Slug profil hanya boleh huruf kecil, angka, dan tanda hubung.',
            'slug.unique' => 'Slug profil sudah digunakan mahasiswa lain.',
            'foto_profil.image' => 'Foto profil harus berupa file gambar valid.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 4 MB.',
            'tautan_github.url' => 'Tautan GitHub harus diawali http:// atau https://.',
            'tautan_linkedin.url' => 'Tautan LinkedIn harus diawali http:// atau https://.',
            'tautan_website.url' => 'Tautan website harus diawali http:// atau https://.',
            'sosial_media.max' => 'Maksimal 8 tautan media sosial tambahan.',
            'sosial_media.*.platform.in' => 'Platform media sosial yang dipilih tidak valid.',
            'sosial_media.*.url.required' => 'Tautan URL media sosial wajib diisi jika baris ditambahkan.',
            'sosial_media.*.url.url' => 'Tautan media sosial harus diawali http:// atau https://.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'no_hp' => 'nomor telepon / WhatsApp',
            'foto_profil' => 'foto profil',
            'tautan_github' => 'tautan GitHub',
            'tautan_linkedin' => 'tautan LinkedIn',
            'tautan_website' => 'tautan website',
            'sosial_media' => 'media sosial tambahan',
        ];
    }
}
