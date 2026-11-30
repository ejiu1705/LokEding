<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            [
                'nama' => 'Kompetisi & Lomba',
                'deskripsi' => 'Penghargaan kejuaraan akademik, GEMASTIK, PKM, hackathon, dan lomba rekayasa tingkat regional hingga internasional.',
            ],
            [
                'nama' => 'Sertifikasi Profesi',
                'deskripsi' => 'Sertifikasi kompetensi industri dan profesi seperti BNSP, AWS, Cisco, Oracle, Google Cloud, dan Microsoft.',
            ],
            [
                'nama' => 'Seminar & Workshop',
                'deskripsi' => 'Partisipasi aktif sebagai peserta maupun pemateri dalam kuliah tamu, simposium ilmiah, dan lokakarya teknis.',
            ],
            [
                'nama' => 'Organisasi & Kepanitiaan',
                'deskripsi' => 'Kontribusi kepemimpinan pada BEM, Himpunan Mahasiswa Jurusan, UKM, dan kepanitiaan kegiatan kampus ITB.',
            ],
            [
                'nama' => 'Magang & Industri',
                'deskripsi' => 'Surat keterangan penyelesaian kerja praktik, MSIB Kampus Merdeka, proyek kolaborasi industri, dan riset terapan.',
            ],
        ];

        foreach ($kategoris as $item) {
            Kategori::updateOrCreate(
                ['slug' => Str::slug($item['nama'])],
                [
                    'nama' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                ]
            );
        }
    }
}
