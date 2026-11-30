<?php

namespace Database\Factories;

use App\Models\Mahasiswa;
use App\Models\Pengalaman;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pengalaman>
 */
class PengalamanFactory extends Factory
{
    protected $model = Pengalaman::class;

    public function definition(): array
    {
        return [
            'mahasiswa_id' => Mahasiswa::factory(),
            'judul_posisi' => 'Asisten Praktikum Pemrograman Web',
            'organisasi' => 'Laboratorium Rekayasa Perangkat Lunak ITB',
            'jenis' => $this->faker->randomElement(Pengalaman::JENIS_LIST),
            'tanggal_mulai' => '2025-02-01',
            'tanggal_selesai' => '2025-07-31',
            'deskripsi' => 'Membantu praktikan memahami perancangan skema basis data, pola MVC, dan pengujian aplikasi web.',
        ];
    }
}
