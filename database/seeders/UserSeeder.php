<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $prodis = ProgramStudi::all()->keyBy('kode_prodi');

        // 1. Admin Kampus (Staf BAAK Kemahasiswaan ITB)
        $admin = User::updateOrCreate(
            ['email' => 'admin@itb-bangkalan.ac.id'],
            [
                'name' => 'Rahmat Hidayatullah, S.Kom.',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['admin']);

        // 2. Dosen Pembimbing A & B (digunakan juga untuk pengujian IDOR Dosen Modul VI)
        $dosenData = [
            [
                'email' => 'dosen.a@itb-bangkalan.ac.id',
                'name' => 'Dr. Hendra Wijaya, M.Kom.',
                'nidn' => '0714088501',
                'kode_prodi' => 'TIF',
                'jabatan' => 'Lektor Kepala — Pembimbing Akademik TIF/RPL',
                'no_hp' => '081234501101',
            ],
            [
                'email' => 'dosen.b@itb-bangkalan.ac.id',
                'name' => 'Ir. Ratna Dewi Kartika, M.T.',
                'nidn' => '0722058802',
                'kode_prodi' => 'SIF',
                'jabatan' => 'Lektor — Pembimbing Akademik SIF/TIN',
                'no_hp' => '081234501102',
            ],
        ];

        $dosens = [];
        foreach ($dosenData as $idx => $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles(['dosen']);

            $dosen = Dosen::firstOrNew(['user_id' => $user->id]);
            $dosen->user_id = $user->id;
            $dosen->nidn = $item['nidn'];
            $dosen->program_studi_id = $prodis[$item['kode_prodi']]->id;
            $dosen->jabatan = $item['jabatan'];
            $dosen->no_hp = $item['no_hp'];
            $dosen->save();

            $dosens[$idx === 0 ? 'A' : 'B'] = $dosen;
        }

        // 3. 8 Mahasiswa Aktif Institut Teknologi Bangkalan
        $mahasiswaData = [
            [
                'name' => 'Dimas Pratama Putra',
                'email' => 'dimas.pratama@student.itb-bangkalan.ac.id',
                'nim' => '220411100101',
                'kode_prodi' => 'TIF',
                'dosen' => 'A',
                'angkatan' => 2022,
                'headline' => 'Backend Engineer Laravel & Pengembang Sistem Informasi Akademik',
                'bio' => 'Mahasiswa Teknik Informatika Institut Teknologi Bangkalan yang mendalami arsitektur backend Laravel, keamanan aplikasi web OWASP, serta perancangan RESTful API skala kampus dan UMKM Madura.',
                'tautan_github' => 'https://github.com/dimaspratama-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/dimas-pratama-itb',
                'tautan_website' => 'https://dimaspratama.my.id',
            ],
            [
                'name' => 'Siti Aisyah Rahmawati',
                'email' => 'siti.aisyah@student.itb-bangkalan.ac.id',
                'nim' => '220411100102',
                'kode_prodi' => 'SIF',
                'dosen' => 'B',
                'angkatan' => 2022,
                'headline' => 'System Analyst & Analis Data Proses Bisnis Digital',
                'bio' => 'Mahasiswa Sistem Informasi ITB dengan minat pada tata kelola TI, analisis kebutuhan sistem informasi enterprise, dan visualisasi data layanan publik di Kabupaten Bangkalan.',
                'tautan_github' => 'https://github.com/sitiaisyah-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/siti-aisyah-rahmawati',
                'tautan_website' => null,
            ],
            [
                'name' => 'Achmad Fauzi Hidayat',
                'email' => 'achmad.fauzi@student.itb-bangkalan.ac.id',
                'nim' => '220411100103',
                'kode_prodi' => 'RPL',
                'dosen' => 'A',
                'angkatan' => 2022,
                'headline' => 'Full-Stack Software Engineer & Asisten Lab Rekayasa Perangkat Lunak',
                'bio' => 'Berpengalaman membangun aplikasi web transaksi, pengujian otomatis PHPUnit, dan integrasi CI/CD untuk proyek riset dosen serta mitra industri maritim Jawa Timur.',
                'tautan_github' => 'https://github.com/fauzihidayat-rpl',
                'tautan_linkedin' => 'https://linkedin.com/in/achmad-fauzi-hidayat',
                'tautan_website' => 'https://fauzidev.id',
            ],
            [
                'name' => 'Nadia Putri Kusuma',
                'email' => 'nadia.putri@student.itb-bangkalan.ac.id',
                'nim' => '230411100104',
                'kode_prodi' => 'TIF',
                'dosen' => 'B',
                'angkatan' => 2023,
                'headline' => 'UI/UX Researcher & Pengembang Antarmuka Web Aksesibel',
                'bio' => 'Fokus pada riset kegunaan, sistem desain akademik berstandar aksesibilitas WCAG, dan implementasi frontend modern berbasis komponen untuk produk edukasi.',
                'tautan_github' => 'https://github.com/nadiakusuma-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/nadia-putri-kusuma',
                'tautan_website' => null,
            ],
            [
                'name' => 'Mochamad Rizal Alfarizi',
                'email' => 'rizal.alfarizi@student.itb-bangkalan.ac.id',
                'nim' => '230411100105',
                'kode_prodi' => 'TEL',
                'dosen' => 'A',
                'angkatan' => 2023,
                'headline' => 'Embedded Systems & IoT Telemetry Engineer',
                'bio' => 'Merancang perangkat pemantau kualitas air tambak berbasis ESP32 dan MQTT serta dashboard pemantauan jarak jauh untuk petambak pesisir Bangkalan.',
                'tautan_github' => 'https://github.com/rizalalfarizi-iot',
                'tautan_linkedin' => 'https://linkedin.com/in/rizal-alfarizi-tel',
                'tautan_website' => null,
            ],
            [
                'name' => 'Rina Oktaviani Sari',
                'email' => 'rina.oktaviani@student.itb-bangkalan.ac.id',
                'nim' => '230411100106',
                'kode_prodi' => 'TIN',
                'dosen' => 'B',
                'angkatan' => 2023,
                'headline' => 'Supply Chain Optimization & Quality Control Enthusiast',
                'bio' => 'Mendalami simulasi sistem produksi, pengendalian kualitas statistik, dan digitalisasi pencatatan persediaan bagi sentra batik dan kerajinan Bangkalan.',
                'tautan_github' => null,
                'tautan_linkedin' => 'https://linkedin.com/in/rina-oktaviani-tin',
                'tautan_website' => null,
            ],
            [
                'name' => 'Bagus Prasetyo Wibowo',
                'email' => 'bagus.prasetyo@student.itb-bangkalan.ac.id',
                'nim' => '240411100107',
                'kode_prodi' => 'RPL',
                'dosen' => 'A',
                'angkatan' => 2024,
                'headline' => 'Junior Cloud & DevSecOps Practitioner',
                'bio' => 'Aktif pada komunitas keamanan siber kampus ITB, mempelajari administrasi server Linux, hardening web server, dan pengelolaan database PostgreSQL.',
                'tautan_github' => 'https://github.com/baguswibowo-sec',
                'tautan_linkedin' => 'https://linkedin.com/in/bagus-prasetyo-wibowo',
                'tautan_website' => null,
            ],
            [
                'name' => 'Laila Nurul Fajriah',
                'email' => 'laila.nurul@student.itb-bangkalan.ac.id',
                'nim' => '240411100108',
                'kode_prodi' => 'SIF',
                'dosen' => 'B',
                'angkatan' => 2024,
                'headline' => 'Business Intelligence & Database Modeling Student',
                'bio' => 'Tertarik pada pemodelan basis data relasional, perancangan KPI operasional kampus, dan pengembangan aplikasi pelaporan layanan kemahasiswaan.',
                'tautan_github' => 'https://github.com/lailafajriah-sif',
                'tautan_linkedin' => 'https://linkedin.com/in/laila-nurul-fajriah',
                'tautan_website' => null,
            ],
        ];

        foreach ($mahasiswaData as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $user->syncRoles(['mahasiswa']);

            $mhs = Mahasiswa::firstOrNew(['user_id' => $user->id]);
            $mhs->user_id = $user->id;
            $mhs->program_studi_id = $prodis[$item['kode_prodi']]->id;
            $mhs->dosen_id = $dosens[$item['dosen']]->id;
            $mhs->nim = $item['nim'];
            $mhs->angkatan = $item['angkatan'];
            $mhs->headline = $item['headline'];
            $mhs->bio = $item['bio'];
            $mhs->tautan_github = $item['tautan_github'];
            $mhs->tautan_linkedin = $item['tautan_linkedin'];
            $mhs->tautan_website = $item['tautan_website'];
            $mhs->slug = Str::slug($item['name'].'-'.substr($item['nim'], -4));
            $mhs->save();
        }
    }
}
