<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use App\Models\Portofolio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Portofolio>
 */
class PortofolioFactory extends Factory
{
    protected $model = Portofolio::class;

    public function definition(): array
    {
        return [
            'mahasiswa_id' => Mahasiswa::factory(),
            'judul' => 'Sistem Monitoring Akademik '.$this->faker->numerify('v#.#'),
            'deskripsi' => 'Aplikasi berbasis web untuk membantu proses pencatatan dan evaluasi kegiatan mahasiswa di lingkungan kampus.',
            'teknologi' => 'Laravel 13, MySQL, Bootstrap 5, REST API',
            'tautan_demo' => 'https://demo.itb-bangkalan.ac.id/karya-'.$this->faker->numerify('###'),
            'tautan_repo' => 'https://github.com/itb-bangkalan/karya-'.$this->faker->numerify('###'),
            'thumbnail' => null,
            'tahun' => $this->faker->randomElement([2024, 2025, 2026]),
        ];
    }
}
