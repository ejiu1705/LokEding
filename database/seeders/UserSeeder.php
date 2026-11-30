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
                'jabatan' => 'Lektor Kepala — Pembimbing Akademik TIF/RPL/TEL',
                'no_hp' => '081234501101',
            ],
            [
                'email' => 'dosen.b@itb-bangkalan.ac.id',
                'name' => 'Ir. Ratna Dewi Kartika, M.T.',
                'nidn' => '0722058802',
                'kode_prodi' => 'SIF',
                'jabatan' => 'Lektor — Pembimbing Akademik SIF/TIN/TIF',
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

        // 3. 9 Mahasiswa Aktif Institut Teknologi Bangkalan — Angkatan 2025 (NIM diawali 25)
        $mahasiswaData = [
            [
                'name' => 'Fahrul Rhezi',
                'email' => 'fahrul.rhezi@student.itb-bangkalan.ac.id',
                'nim' => '250411100101',
                'kode_prodi' => 'TIF',
                'dosen' => 'A',
                'angkatan' => 2025,
                'headline' => 'Backend Engineer Laravel & Pengembang Sistem Informasi Akademik',
                'bio' => 'Mahasiswa Teknik Informatika Institut Teknologi Bangkalan angkatan 2025 yang mendalami arsitektur backend Laravel, keamanan aplikasi web OWASP, serta perancangan RESTful API skala kampus dan UMKM Madura.',
                'tautan_github' => 'https://github.com/fahrulrhezi-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/fahrul-rhezi-itb',
                'tautan_website' => 'https://fahrulrhezi.my.id',
            ],
            [
                'name' => 'Rahmad Bagus Setyawan',
                'email' => 'rahmad.bagus@student.itb-bangkalan.ac.id',
                'nim' => '250411100102',
                'kode_prodi' => 'SIF',
                'dosen' => 'B',
                'angkatan' => 2025,
                'headline' => 'System Analyst & Analis Data Proses Bisnis Digital',
                'bio' => 'Mahasiswa Sistem Informasi ITB angkatan 2025 dengan minat pada tata kelola TI, analisis kebutuhan sistem informasi enterprise, dan visualisasi data layanan publik di Kabupaten Bangkalan.',
                'tautan_github' => 'https://github.com/rahmadbagus-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/rahmad-bagus-setyawan',
                'tautan_website' => null,
            ],
            [
                'name' => 'Risma Putri Murdiono',
                'email' => 'risma.putri@student.itb-bangkalan.ac.id',
                'nim' => '250411100103',
                'kode_prodi' => 'RPL',
                'dosen' => 'A',
                'angkatan' => 2025,
                'headline' => 'UI/UX Researcher & Pengembang Antarmuka Web Aksesibel',
                'bio' => 'Mahasiswa Rekayasa Perangkat Lunak ITB yang berfokus pada riset kegunaan, sistem desain akademik berstandar aksesibilitas WCAG, dan implementasi frontend berbasis komponen.',
                'tautan_github' => 'https://github.com/rismaputri-rpl',
                'tautan_linkedin' => 'https://linkedin.com/in/risma-putri-murdiono',
                'tautan_website' => 'https://rismamurdiono.id',
            ],
            [
                'name' => 'Muhammad Faisal Arifin',
                'email' => 'faisal.arifin@student.itb-bangkalan.ac.id',
                'nim' => '250411100104',
                'kode_prodi' => 'TIF',
                'dosen' => 'B',
                'angkatan' => 2025,
                'headline' => 'Full-Stack Software Engineer & Penguji Otomatis PHPUnit',
                'bio' => 'Aktif membangun aplikasi web transaksi, pengujian otomatis PHPUnit, dan integrasi CI/CD untuk proyek riset dosen serta mitra industri maritim Jawa Timur.',
                'tautan_github' => 'https://github.com/faisalarifin-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/muhammad-faisal-arifin',
                'tautan_website' => null,
            ],
            [
                'name' => 'Mustofa',
                'email' => 'mustofa@student.itb-bangkalan.ac.id',
                'nim' => '250411100105',
                'kode_prodi' => 'TEL',
                'dosen' => 'A',
                'angkatan' => 2025,
                'headline' => 'Embedded Systems & IoT Telemetry Engineer',
                'bio' => 'Merancang perangkat pemantau kualitas air tambak berbasis ESP32 dan MQTT serta dashboard pemantauan jarak jauh untuk petambak pesisir Bangkalan.',
                'tautan_github' => 'https://github.com/mustofa-iot-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/mustofa-tel-itb',
                'tautan_website' => null,
            ],
            [
                'name' => 'Muhammad Maulana Ramadhan',
                'email' => 'maulana.ramadhan@student.itb-bangkalan.ac.id',
                'nim' => '250411100106',
                'kode_prodi' => 'TIN',
                'dosen' => 'B',
                'angkatan' => 2025,
                'headline' => 'Supply Chain Optimization & Quality Control Enthusiast',
                'bio' => 'Mendalami simulasi sistem produksi, pengendalian kualitas statistik, dan digitalisasi pencatatan persediaan bagi sentra batik dan kerajinan Bangkalan.',
                'tautan_github' => 'https://github.com/maulanaramadhan-tin',
                'tautan_linkedin' => 'https://linkedin.com/in/muhammad-maulana-ramadhan',
                'tautan_website' => null,
            ],
            [
                'name' => 'Wildan Firdaus',
                'email' => 'wildan.firdaus@student.itb-bangkalan.ac.id',
                'nim' => '250411100107',
                'kode_prodi' => 'RPL',
                'dosen' => 'A',
                'angkatan' => 2025,
                'headline' => 'Junior Cloud & DevSecOps Practitioner',
                'bio' => 'Aktif pada komunitas keamanan siber kampus ITB, mempelajari administrasi server Linux, hardening web server, dan pengelolaan database PostgreSQL.',
                'tautan_github' => 'https://github.com/wildanfirdaus-sec',
                'tautan_linkedin' => 'https://linkedin.com/in/wildan-firdaus-itb',
                'tautan_website' => null,
            ],
            [
                'name' => 'Miftahul Ulum',
                'email' => 'miftahul.ulum@student.itb-bangkalan.ac.id',
                'nim' => '250411100108',
                'kode_prodi' => 'SIF',
                'dosen' => 'B',
                'angkatan' => 2025,
                'headline' => 'Business Intelligence & Database Modeling Student',
                'bio' => 'Tertarik pada pemodelan basis data relasional, perancangan KPI operasional kampus, dan pengembangan aplikasi pelaporan layanan kemahasiswaan.',
                'tautan_github' => 'https://github.com/miftahululum-sif',
                'tautan_linkedin' => 'https://linkedin.com/in/miftahul-ulum-itb',
                'tautan_website' => null,
            ],
            [
                'name' => 'Akbar Imam Maulana',
                'email' => 'akbar.imam@student.itb-bangkalan.ac.id',
                'nim' => '250411100109',
                'kode_prodi' => 'TIF',
                'dosen' => 'A',
                'angkatan' => 2025,
                'headline' => 'Mobile & API Integration Developer',
                'bio' => 'Mahasiswa Teknik Informatika ITB angkatan 2025 yang mendalami pengembangan antarmuka responsif, integrasi API Sanctum, dan automasi layanan informasi kampus.',
                'tautan_github' => 'https://github.com/akbarimam-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/akbar-imam-maulana',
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
