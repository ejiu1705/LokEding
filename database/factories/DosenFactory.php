<?php

namespace Database\Factories;

use App\Models\Dosen;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dosen>
 */
class DosenFactory extends Factory
{
    protected $model = Dosen::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nidn' => '07'.$this->faker->unique()->numerify('########'),
            'program_studi_id' => ProgramStudi::factory(),
            'jabatan' => $this->faker->randomElement(['Lektor Kepala', 'Lektor', 'Asisten Ahli']),
            'no_hp' => '0812'.$this->faker->numerify('########'),
        ];
    }
}
