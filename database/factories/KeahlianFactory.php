<?php

namespace Database\Factories;

use App\Models\Keahlian;
use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Keahlian>
 */
class KeahlianFactory extends Factory
{
    protected $model = Keahlian::class;

    public function definition(): array
    {
        return [
            'mahasiswa_id' => Mahasiswa::factory(),
            'nama_keahlian' => $this->faker->randomElement(['Laravel & PHP', 'SQL & Basis Data', 'Analisis Sistem', 'UI Engineering', 'Python Data']),
            'tingkat' => $this->faker->randomElement(Keahlian::TINGKAT_LIST),
        ];
    }
}
