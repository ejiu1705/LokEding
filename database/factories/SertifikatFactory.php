<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Mahasiswa;
use App\Models\Sertifikat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sertifikat>
 */
class SertifikatFactory extends Factory
{
    protected $model = Sertifikat::class;

    public function definition(): array
    {
        return [
            'mahasiswa_id' => Mahasiswa::factory(),
            'kategori_id' => Kategori::factory(),
            'judul' => 'Pelatihan Rekayasa Sistem Informasi '.$this->faker->numberBetween(2023, 2026),
            'penyelenggara' => 'Pusat Sertifikasi Institut Teknologi Bangkalan',
            'nomor_sertifikat' => 'ITB-SRT-'.date('Y').'-'.$this->faker->unique()->numerify('#####'),
            'tanggal_terbit' => $this->faker->dateTimeBetween('-2 years', '-1 month')->format('Y-m-d'),
            'tanggal_kedaluwarsa' => null,
            'file_path' => null,
            'status_verifikasi' => Sertifikat::STATUS_MENUNGGU,
            'tautan_kredensial' => 'https://kredensial.itb-bangkalan.ac.id/verifikasi/'.$this->faker->numerify('######'),
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn () => ['status_verifikasi' => Sertifikat::STATUS_DISETUJUI]);
    }

    public function menunggu(): static
    {
        return $this->state(fn () => ['status_verifikasi' => Sertifikat::STATUS_MENUNGGU]);
    }

    public function ditolak(): static
    {
        return $this->state(fn () => ['status_verifikasi' => Sertifikat::STATUS_DITOLAK]);
    }
}
