<?php

namespace Database\Factories;

use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProgramStudi>
 */
class ProgramStudiFactory extends Factory
{
    protected $model = ProgramStudi::class;

    public function definition(): array
    {
        return [
            'kode_prodi' => strtoupper($this->faker->unique()->lexify('P???')),
            'nama' => 'Teknik '.$this->faker->word(),
            'fakultas' => 'Fakultas Teknik & Informatika',
            'jenjang' => 'S1',
        ];
    }
}
