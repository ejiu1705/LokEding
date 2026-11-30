<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $prodis = [
            [
                'kode_prodi' => 'TIF',
                'nama' => 'Teknik Informatika',
                'fakultas' => 'Fakultas Teknik & Informatika',
                'jenjang' => 'S1',
            ],
            [
                'kode_prodi' => 'SIF',
                'nama' => 'Sistem Informasi',
                'fakultas' => 'Fakultas Teknik & Informatika',
                'jenjang' => 'S1',
            ],
            [
                'kode_prodi' => 'RPL',
                'nama' => 'Rekayasa Perangkat Lunak',
                'fakultas' => 'Fakultas Teknik & Informatika',
                'jenjang' => 'S1',
            ],
            [
                'kode_prodi' => 'TEL',
                'nama' => 'Teknik Elektro',
                'fakultas' => 'Fakultas Teknologi Industri & Rekayasa',
                'jenjang' => 'S1',
            ],
            [
                'kode_prodi' => 'TIN',
                'nama' => 'Teknik Industri',
                'fakultas' => 'Fakultas Teknologi Industri & Rekayasa',
                'jenjang' => 'S1',
            ],
        ];

        foreach ($prodis as $prodi) {
            ProgramStudi::updateOrCreate(
                ['kode_prodi' => $prodi['kode_prodi']],
                $prodi
            );
        }
    }
}
