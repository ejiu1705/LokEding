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
        // Hitung bcrypt sekali saja agar seeding 42 akun (dan seluruh PHPUnit test) berjalan super cepat
        $defaultPasswordHash = Hash::make('password');

        // 1. Admin Kampus (Staf BAAK Kemahasiswaan Institut Teknologi Bangkalan)
        $admin = User::updateOrCreate(
            ['email' => 'admin@campus.itb.ac.id'],
            [
                'name' => 'Rahmat Hidayatullah, S.Kom.',
                'password' => $defaultPasswordHash,
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['admin']);

        // 2. 5 Dosen Pembimbing Akademik (1 homebase per Program Studi)
        $dosenData = [
            'A' => [
                'email' => 'dosen.a@campus.itb.ac.id',
                'name' => 'Dr. Hendra Wijaya, M.Kom.',
                'nidn' => '0714088501',
                'kode_prodi' => 'TIF',
                'jabatan' => 'Lektor Kepala — Pembimbing Akademik Teknik Informatika',
                'no_hp' => '081234501101',
            ],
            'B' => [
                'email' => 'dosen.b@campus.itb.ac.id',
                'name' => 'Ir. Ratna Dewi Kartika, M.T.',
                'nidn' => '0722058802',
                'kode_prodi' => 'SIF',
                'jabatan' => 'Lektor — Pembimbing Akademik Sistem Informasi',
                'no_hp' => '081234501102',
            ],
            'C' => [
                'email' => 'dosen.c@campus.itb.ac.id',
                'name' => 'Dr. Budi Santoso, M.Cs.',
                'nidn' => '0719049003',
                'kode_prodi' => 'RPL',
                'jabatan' => 'Lektor — Pembimbing Akademik Rekayasa Perangkat Lunak',
                'no_hp' => '081234501103',
            ],
            'D' => [
                'email' => 'dosen.d@campus.itb.ac.id',
                'name' => 'Ir. Agus Priyanto, M.T.',
                'nidn' => '0708118704',
                'kode_prodi' => 'TEL',
                'jabatan' => 'Lektor — Pembimbing Akademik Teknik Elektro',
                'no_hp' => '081234501104',
            ],
            'E' => [
                'email' => 'dosen.e@campus.itb.ac.id',
                'name' => 'Dewi Lestari, S.T., M.T.',
                'nidn' => '0727038905',
                'kode_prodi' => 'TIN',
                'jabatan' => 'Asisten Ahli — Pembimbing Akademik Teknik Industri',
                'no_hp' => '081234501105',
            ],
        ];

        $dosens = [];
        foreach ($dosenData as $kode => $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => $defaultPasswordHash,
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

            $dosens[$kode] = $dosen;
        }

        // 3. 9 Mahasiswa Inti Angkatan 2025 (NIM diawali 25, email resmi NIM@campus.itb.ac.id)
        $mahasiswaInti = [
            [
                'name' => 'Fahrul Rhezi',
                'nim' => '250411100101',
                'kode_prodi' => 'TIF',
                'dosen' => 'A',
                'angkatan' => 2025,
                'no_hp' => '081234560101',
                'tampilkan_no_hp' => true,
                'headline' => 'Backend Engineer Laravel & Pengembang Sistem Informasi Akademik',
                'bio' => 'Mahasiswa Teknik Informatika Institut Teknologi Bangkalan angkatan 2025 yang mendalami arsitektur backend Laravel, keamanan aplikasi web OWASP, serta perancangan RESTful API skala kampus dan UMKM Madura.',
                'tautan_github' => 'https://github.com/fahrulrhezi-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/fahrul-rhezi-itb',
                'tautan_website' => 'https://fahrulrhezi.my.id',
                'sosial_media' => [
                    ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/fahrulrhezi.dev'],
                    ['platform' => 'youtube', 'label' => 'YouTube Devlog', 'url' => 'https://youtube.com/@fahrulrhezi'],
                ],
            ],
            [
                'name' => 'Rahmad Bagus Setyawan',
                'nim' => '250411100102',
                'kode_prodi' => 'SIF',
                'dosen' => 'B',
                'angkatan' => 2025,
                'no_hp' => '081234560102',
                'tampilkan_no_hp' => false,
                'headline' => 'System Analyst & Analis Data Proses Bisnis Digital',
                'bio' => 'Mahasiswa Sistem Informasi Institut Teknologi Bangkalan angkatan 2025 dengan minat pada tata kelola TI, analisis kebutuhan sistem informasi enterprise, dan visualisasi data layanan publik di Kabupaten Bangkalan.',
                'tautan_github' => 'https://github.com/rahmadbagus-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/rahmad-bagus-setyawan',
                'tautan_website' => null,
                'sosial_media' => [
                    ['platform' => 'medium', 'label' => 'Medium Artikel SI', 'url' => 'https://medium.com/@rahmadbagus'],
                ],
            ],
            [
                'name' => 'Risma Putri Murdiono',
                'nim' => '250411100103',
                'kode_prodi' => 'RPL',
                'dosen' => 'A',
                'angkatan' => 2025,
                'no_hp' => '081234560103',
                'tampilkan_no_hp' => true,
                'headline' => 'UI/UX Researcher & Pengembang Antarmuka Web Aksesibel',
                'bio' => 'Mahasiswa Rekayasa Perangkat Lunak Institut Teknologi Bangkalan yang berfokus pada riset kegunaan, sistem desain akademik berstandar aksesibilitas WCAG, dan implementasi frontend berbasis komponen.',
                'tautan_github' => 'https://github.com/rismaputri-rpl',
                'tautan_linkedin' => 'https://linkedin.com/in/risma-putri-murdiono',
                'tautan_website' => 'https://rismamurdiono.id',
                'sosial_media' => [
                    ['platform' => 'dribbble', 'label' => 'Dribbble UI', 'url' => 'https://dribbble.com/rismaputri'],
                    ['platform' => 'behance', 'label' => 'Behance Case Study', 'url' => 'https://behance.net/rismaputri'],
                    ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/rismaputri.ux'],
                ],
            ],
            [
                'name' => 'Muhammad Faisal Arifin',
                'nim' => '250411100104',
                'kode_prodi' => 'TIF',
                'dosen' => 'B',
                'angkatan' => 2025,
                'no_hp' => '081234560104',
                'tampilkan_no_hp' => false,
                'headline' => 'Full-Stack Software Engineer & Penguji Otomatis PHPUnit',
                'bio' => 'Aktif membangun aplikasi web transaksi, pengujian otomatis PHPUnit, dan integrasi CI/CD untuk proyek riset dosen serta mitra industri maritim Jawa Timur.',
                'tautan_github' => 'https://github.com/faisalarifin-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/muhammad-faisal-arifin',
                'tautan_website' => null,
                'sosial_media' => [
                    ['platform' => 'x', 'label' => 'X (Twitter)', 'url' => 'https://x.com/faisalarifin_dev'],
                ],
            ],
            [
                'name' => 'Mustofa',
                'nim' => '250411100105',
                'kode_prodi' => 'TEL',
                'dosen' => 'A',
                'angkatan' => 2025,
                'no_hp' => '081234560105',
                'tampilkan_no_hp' => true,
                'headline' => 'Embedded Systems & IoT Telemetry Engineer',
                'bio' => 'Merancang perangkat pemantau kualitas air tambak berbasis ESP32 dan MQTT serta dashboard pemantauan jarak jauh untuk petambak pesisir Bangkalan.',
                'tautan_github' => 'https://github.com/mustofa-iot-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/mustofa-tel-itb',
                'tautan_website' => null,
                'sosial_media' => [
                    ['platform' => 'youtube', 'label' => 'YouTube Demo IoT', 'url' => 'https://youtube.com/@mustofaiot'],
                ],
            ],
            [
                'name' => 'Muhammad Maulana Ramadhan',
                'nim' => '250411100106',
                'kode_prodi' => 'TIN',
                'dosen' => 'B',
                'angkatan' => 2025,
                'no_hp' => '081234560106',
                'tampilkan_no_hp' => false,
                'headline' => 'Supply Chain Optimization & Quality Control Enthusiast',
                'bio' => 'Mendalami simulasi sistem produksi, pengendalian kualitas statistik, dan digitalisasi pencatatan persediaan bagi sentra batik dan kerajinan Bangkalan.',
                'tautan_github' => 'https://github.com/maulanaramadhan-tin',
                'tautan_linkedin' => 'https://linkedin.com/in/muhammad-maulana-ramadhan',
                'tautan_website' => null,
                'sosial_media' => [
                    ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/maulanaramadhan.id'],
                ],
            ],
            [
                'name' => 'Wildan Firdaus',
                'nim' => '250411100107',
                'kode_prodi' => 'RPL',
                'dosen' => 'A',
                'angkatan' => 2025,
                'no_hp' => '081234560107',
                'tampilkan_no_hp' => false,
                'headline' => 'Junior Cloud & DevSecOps Practitioner',
                'bio' => 'Aktif pada komunitas keamanan siber kampus Institut Teknologi Bangkalan, mempelajari administrasi server Linux, hardening web server, dan pengelolaan database PostgreSQL.',
                'tautan_github' => 'https://github.com/wildanfirdaus-sec',
                'tautan_linkedin' => 'https://linkedin.com/in/wildan-firdaus-itb',
                'tautan_website' => null,
                'sosial_media' => [
                    ['platform' => 'x', 'label' => 'X Cyber Notes', 'url' => 'https://x.com/wildansec'],
                    ['platform' => 'telegram', 'label' => 'Telegram', 'url' => 'https://t.me/wildanfirdaus'],
                ],
            ],
            [
                'name' => 'Miftahul Ulum',
                'nim' => '250411100108',
                'kode_prodi' => 'SIF',
                'dosen' => 'B',
                'angkatan' => 2025,
                'no_hp' => '081234560108',
                'tampilkan_no_hp' => true,
                'headline' => 'Business Intelligence & Database Modeling Student',
                'bio' => 'Tertarik pada pemodelan basis data relasional, perancangan KPI operasional kampus, dan pengembangan aplikasi pelaporan layanan kemahasiswaan.',
                'tautan_github' => 'https://github.com/miftahululum-sif',
                'tautan_linkedin' => 'https://linkedin.com/in/miftahul-ulum-itb',
                'tautan_website' => null,
                'sosial_media' => [
                    ['platform' => 'kaggle', 'label' => 'Kaggle Datasets', 'url' => 'https://kaggle.com/miftahululum'],
                ],
            ],
            [
                'name' => 'Akbar Imam Maulana',
                'nim' => '250411100109',
                'kode_prodi' => 'TIF',
                'dosen' => 'A',
                'angkatan' => 2025,
                'no_hp' => '081234560109',
                'tampilkan_no_hp' => true,
                'headline' => 'Mobile & API Integration Developer',
                'bio' => 'Mahasiswa Teknik Informatika Institut Teknologi Bangkalan angkatan 2025 yang mendalami pengembangan antarmuka responsif, integrasi API Sanctum, dan automasi layanan informasi kampus.',
                'tautan_github' => 'https://github.com/akbarimam-itb',
                'tautan_linkedin' => 'https://linkedin.com/in/akbar-imam-maulana',
                'tautan_website' => null,
                'sosial_media' => [
                    ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/akbarimam.dev'],
                    ['platform' => 'tiktok', 'label' => 'TikTok Tech', 'url' => 'https://tiktok.com/@akbarimamtech'],
                ],
            ],
        ];

        // 4. 27 Mahasiswa Dummy Realistis Lintas Prodi & Multi-Angkatan (2022–2025)
        //    Format email seragam: NIM@campus.itb.ac.id, password seragam: password
        $mahasiswaDummy = [
            // Angkatan 2022 (Tingkat Akhir / Siap Wisuda)
            ['Achmad Fauzi Rahman', '220411100001', 'TIF', 'A', 2022, 'Machine Learning & Computer Vision Researcher', '081331002201', true, [['platform' => 'kaggle', 'label' => 'Kaggle', 'url' => 'https://kaggle.com/achmadfauzi']]],
            ['Siti Nur Halimah', '220411100002', 'SIF', 'B', 2022, 'Enterprise ERP & Digital Governance Analyst', '081331002202', false, [['platform' => 'medium', 'label' => 'Medium', 'url' => 'https://medium.com/@sitinurhalimah']]],
            ['Bagas Adi Pratama', '220411100003', 'RPL', 'C', 2022, 'Software Architect & Microservices Enthusiast', '081331002203', true, [['platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com/@bagaspratamadev']]],
            ['Dina Kartika Sari', '220411100004', 'TEL', 'D', 2022, 'Power Electronics & Smart Grid Student', '081331002204', false, [['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/dinakartika.tel']]],
            ['Hendra Kurniawan', '220411100005', 'TIN', 'E', 2022, 'Lean Manufacturing & Ergonomics Analyst', '081331002205', true, [['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/hendrakurniawan.tin']]],
            ['Nadia Safitri Putri', '220411100006', 'TIF', 'A', 2022, 'Frontend Performance & Design Systems Engineer', '081331002206', true, [['platform' => 'dribbble', 'label' => 'Dribbble', 'url' => 'https://dribbble.com/nadiasafitri']]],

            // Angkatan 2023 (Magang Industri & PKM)
            ['Fajar Ramadhan Putra', '230411100011', 'TIF', 'A', 2023, 'Cloud Infrastructure & Kubernetes Learner', '081331002311', false, [['platform' => 'x', 'label' => 'X (Twitter)', 'url' => 'https://x.com/fajarcloud']]],
            ['Aulia Rahmawati', '230411100012', 'SIF', 'B', 2023, 'Data Analytics & Business Process Modeler', '081331002312', true, [['platform' => 'kaggle', 'label' => 'Kaggle', 'url' => 'https://kaggle.com/auliarahma']]],
            ['Rizky Maulana Yusuf', '230411100013', 'RPL', 'C', 2023, 'Flutter Mobile & REST API Developer', '081331002313', true, [['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/rizkyflutter']]],
            ['Intan Permata Dewi', '230411100014', 'RPL', 'C', 2023, 'QA Automation & Software Testing Specialist', '081331002314', false, [['platform' => 'medium', 'label' => 'Medium QA', 'url' => 'https://medium.com/@intanqa']]],
            ['Wahyu Eko Saputra', '230411100015', 'TEL', 'D', 2023, 'Robotics & PLC Industrial Automation', '081331002315', true, [['platform' => 'youtube', 'label' => 'YouTube Robotika', 'url' => 'https://youtube.com/@wahyuplc']]],
            ['Putri Wulandari', '230411100016', 'TIN', 'E', 2023, 'Operations Research & Inventory Forecasting', '081331002316', false, [['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/putriwulandari.ie']]],
            ['Mochammad Ilham', '230411100017', 'TIF', 'A', 2023, 'Cybersecurity Penetration Testing Enthusiast', '081331002317', false, [['platform' => 'x', 'label' => 'X Security', 'url' => 'https://x.com/ilhamsec']]],
            ['Lailatul Maghfiroh', '230411100018', 'SIF', 'B', 2023, 'IT Audit & Digital Transformation Student', '081331002318', true, [['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/lailatul.sif']]],

            // Angkatan 2024 (Aktif Organisasi & Lomba)
            ['Dimas Anggara Wijaya', '240411100021', 'TIF', 'A', 2024, 'Backend PHP Laravel & PostgreSQL Developer', '081331002421', true, [['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/dimasanggara.dev']]],
            ['Anisa Fitriani', '240411100022', 'SIF', 'B', 2024, 'Product Management & UI Prototyping', '081331002422', true, [['platform' => 'behance', 'label' => 'Behance', 'url' => 'https://behance.net/anisafitriani']]],
            ['Alvin Hidayat', '240411100023', 'RPL', 'C', 2024, 'Full-Stack Web & TypeScript Enthusiast', '081331002423', false, [['platform' => 'x', 'label' => 'X (Twitter)', 'url' => 'https://x.com/alvinhidayat_ts']]],
            ['Salsa Bila Rahmah', '240411100024', 'RPL', 'C', 2024, 'Interactive Frontend & Motion UI Student', '081331002424', true, [['platform' => 'dribbble', 'label' => 'Dribbble', 'url' => 'https://dribbble.com/salsabilarahmah']]],
            ['Fikri Haikal Hakim', '240411100025', 'TEL', 'D', 2024, 'LoRaWAN Telemetry & Solar Energy Systems', '081331002425', true, [['platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com/@fikrielektro']]],
            ['Nurul Aini Azzahra', '240411100026', 'TIN', 'E', 2024, 'Quality Assurance & Six Sigma Green Belt Learner', '081331002426', false, [['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/nurulaini.tin']]],
            ['Rendi Setiawan', '240411100027', 'TEL', 'D', 2024, 'Embedded C & Smart Agriculture Sensor', '081331002427', false, [['platform' => 'telegram', 'label' => 'Telegram', 'url' => 'https://t.me/rendisetiawan']]],

            // Tambahan Angkatan 2025 (NIM awalan 25)
            ['Nabila Khairunnisa', '250411100110', 'SIF', 'B', 2025, 'Digital Business & SQL Reporting Student', '081331002510', true, [['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/nabilakhairunnisa']]],
            ['Yoga Pratama Putra', '250411100111', 'RPL', 'C', 2025, 'Web Engineering & Bootstrap UI Builder', '081331002511', false, [['platform' => 'tiktok', 'label' => 'TikTok Coding', 'url' => 'https://tiktok.com/@yogacodes']]],
            ['Syarifah Maulidiyah', '250411100112', 'TEL', 'D', 2025, 'Microcontroller & Digital Signal Student', '081331002512', true, [['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/syarifah.tel']]],
            ['Arif Budiman', '250411100113', 'TIN', 'E', 2025, 'Industrial Logistics & Warehouse Simulation', '081331002513', false, [['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/arifbudiman.tin']]],
            ['Khairul Anam', '250411100114', 'TIF', 'A', 2025, 'Competitive Programming & Algorithms Student', '081331002514', true, [['platform' => 'x', 'label' => 'X (Twitter)', 'url' => 'https://x.com/khairulanam_cp']]],
            ['Zahra Amelia Putri', '250411100115', 'RPL', 'C', 2025, 'UI Design & Web Accessibility Enthusiast', '081331002515', true, [['platform' => 'behance', 'label' => 'Behance', 'url' => 'https://behance.net/zahraamelia']]],
        ];

        $semuaMahasiswa = $mahasiswaInti;
        foreach ($mahasiswaDummy as [$nama, $nim, $prodiKode, $dosenKode, $angkatan, $headline, $noHp, $tampilHp, $sosmed]) {
            $handle = Str::slug($nama, '');
            $semuaMahasiswa[] = [
                'name' => $nama,
                'nim' => $nim,
                'kode_prodi' => $prodiKode,
                'dosen' => $dosenKode,
                'angkatan' => $angkatan,
                'no_hp' => $noHp,
                'tampilkan_no_hp' => $tampilHp,
                'headline' => $headline,
                'bio' => "Mahasiswa aktif Program Studi {$prodis[$prodiKode]->nama} Institut Teknologi Bangkalan angkatan {$angkatan} yang berfokus pada bidang {$headline}.",
                'tautan_github' => "https://github.com/{$handle}-itb",
                'tautan_linkedin' => 'https://linkedin.com/in/'.Str::slug($nama).'-itb',
                'tautan_website' => null,
                'sosial_media' => $sosmed,
            ];
        }

        foreach ($semuaMahasiswa as $item) {
            $email = $item['nim'].'@campus.itb.ac.id';

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $item['name'],
                    'password' => $defaultPasswordHash,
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
            $mhs->no_hp = $item['no_hp'];
            $mhs->tampilkan_no_hp = $item['tampilkan_no_hp'];
            $mhs->headline = $item['headline'];
            $mhs->bio = $item['bio'];
            $mhs->tautan_github = $item['tautan_github'];
            $mhs->tautan_linkedin = $item['tautan_linkedin'];
            $mhs->tautan_website = $item['tautan_website'];
            $mhs->sosial_media = $item['sosial_media'];
            $mhs->slug = Str::slug($item['name'].'-'.substr($item['nim'], -4));
            $mhs->save();
        }
    }
}
