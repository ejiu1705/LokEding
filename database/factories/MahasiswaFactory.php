<?php

namespace Database\Factories;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Mahasiswa>
 */
class MahasiswaFactory extends Factory
{
    protected $model = Mahasiswa::class;

    public function definition(): array
    {
        $nim = '2204'.$this->faker->unique()->numerify('########');

        return [
            'user_id' => User::factory(),
            'program_studi_id' => ProgramStudi::factory(),
            'dosen_id' => Dosen::factory(),
            'nim' => $nim,
            'angkatan' => $this->faker->randomElement([2022, 2023, 2024]),
            'headline' => 'Mahasiswa Aktif Institut Teknologi Bangkalan',
            'bio' => 'Berfokus pada rekayasa perangkat lunak, riset terapan kampus, dan dokumentasi portofolio akademik.',
            'foto_profil' => null,
            'tautan_github' => 'https://github.com/itb-bangkalan-'.$nim,
            'tautan_linkedin' => 'https://linkedin.com/in/mahasiswa-'.$nim,
            'tautan_website' => null,
            'slug' => Str::slug('mahasiswa-'.$nim),
        ];
    }
}
