<?php

namespace Database\Seeders;

use App\Models\CatatanPembimbing;
use App\Models\Kategori;
use App\Models\Keahlian;
use App\Models\Mahasiswa;
use App\Models\Pengalaman;
use App\Models\Portofolio;
use App\Models\Sertifikat;
use App\Models\User;
use App\Models\Verifikasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class LokEdingDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@campus.itb.ac.id')->firstOrFail();
        $kategoris = Kategori::all()->keyBy('slug');
        $mahasiswas = Mahasiswa::with(['user', 'dosen', 'programStudi'])->get()->keyBy('nim');

        $sertifikatSeed = [
            // 1. Fahrul Rhezi (250411100101 — Mahasiswa A, punya disetujui, menunggu, ditolak)
            [
                'nim' => '250411100101',
                'kategori' => 'sertifikasi-profesi',
                'judul' => 'Junior Web Developer — Skema Sertifikasi BNSP',
                'penyelenggara' => 'LSP Teknologi Digital Indonesia & BNSP',
                'nomor' => 'BNSP-JWD-2025-00841',
                'terbit' => '2025-09-14',
                'kedaluwarsa' => '2028-09-14',
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Nomor registrasi BNSP cocok dengan dokumen PDF yang diunggah.',
                'tautan' => 'https://bnsp.go.id/verifikasi/BNSP-JWD-2025-00841',
            ],
            [
                'nim' => '250411100101',
                'kategori' => 'kompetisi-lomba',
                'judul' => 'Juara 2 Pengembangan Perangkat Lunak — GEMASTIK Wilayah Jawa Timur',
                'penyelenggara' => 'Balai Pengembangan Talenta Indonesia (BPTI)',
                'nomor' => 'BPTI-GEM-2026-0412',
                'terbit' => '2026-05-20',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Terverifikasi melalui SK pemenang tingkat regional Jawa Timur.',
                'tautan' => 'https://pusatprestasinasional.kemdikbud.go.id/gemastik/2026',
            ],
            [
                'nim' => '250411100101',
                'kategori' => 'magang-industri',
                'judul' => 'Penyelesaian Magang MSIB — Backend Engineer Laravel',
                'penyelenggara' => 'PT Pelabuhan Digital Nusantara Surabaya',
                'nomor' => 'PDN-MSIB-2026-119',
                'terbit' => '2026-09-30',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_MENUNGGU,
                'catatan' => null,
                'tautan' => null,
            ],
            [
                'nim' => '250411100101',
                'kategori' => 'seminar-workshop',
                'judul' => 'Workshop Keamanan Aplikasi Web OWASP Top 10',
                'penyelenggara' => 'HMTI Institut Teknologi Bangkalan',
                'nomor' => 'ITB-HMTI-2026-0045',
                'terbit' => '2026-03-11',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DITOLAK,
                'catatan' => 'Berkas halaman tanda tangan ketua pelaksana terpotong. Mohon unggah ulang salinan lengkap.',
                'tautan' => null,
            ],

            // 2. Rahmad Bagus Setyawan (250411100102 — Mahasiswa B)
            [
                'nim' => '250411100102',
                'kategori' => 'sertifikasi-profesi',
                'judul' => 'Associate System Analyst — Kompetensi Tata Kelola TI',
                'penyelenggara' => 'LSP Informatika Nusantara',
                'nomor' => 'LSP-ASA-2025-0192',
                'terbit' => '2025-11-18',
                'kedaluwarsa' => '2028-11-18',
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Dokumen sertifikat sah dan sesuai data prodi Sistem Informasi.',
                'tautan' => 'https://kredensial.itb-bangkalan.ac.id/verify/LSP-ASA-2025-0192',
            ],
            [
                'nim' => '250411100102',
                'kategori' => 'organisasi-kepanitiaan',
                'judul' => 'Koordinator Divisi Riset Himpunan Mahasiswa Sistem Informasi ITB',
                'penyelenggara' => 'BEM & Kemahasiswaan Institut Teknologi Bangkalan',
                'nomor' => 'ITB-SK-HMSI-2026-08',
                'terbit' => '2026-06-15',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Sesuai SK kepengurusan BAAK periode 2025/2026.',
                'tautan' => null,
            ],
            [
                'nim' => '250411100102',
                'kategori' => 'seminar-workshop',
                'judul' => 'Simposium Transformasi Digital Layanan Publik Madura',
                'penyelenggara' => 'Diskominfo Kabupaten Bangkalan & ITB',
                'nomor' => 'BKL-SIMP-2026-221',
                'terbit' => '2026-09-04',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_MENUNGGU,
                'catatan' => null,
                'tautan' => null,
            ],

            // 3. Risma Putri Murdiono (250411100103)
            [
                'nim' => '250411100103',
                'kategori' => 'kompetisi-lomba',
                'judul' => 'Juara 1 Desain Pengalaman Pengguna (UX Challenge) Jatim',
                'penyelenggara' => 'Asosiasi Perguruan Tinggi Informatika Jawa Timur',
                'nomor' => 'APTIKOM-UX-2026-014',
                'terbit' => '2026-02-19',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Sertifikat juara 1 diverifikasi dengan piagam resmi.',
                'tautan' => null,
            ],
            [
                'nim' => '250411100103',
                'kategori' => 'seminar-workshop',
                'judul' => 'Pelatihan Aksesibilitas Web WCAG 2.2 AA',
                'penyelenggara' => 'Pusat Riset Interaksi Manusia-Komputer ITB',
                'nomor' => 'ITB-HCI-2026-098',
                'terbit' => '2026-08-12',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_MENUNGGU,
                'catatan' => null,
                'tautan' => null,
            ],

            // 4. Muhammad Faisal Arifin (250411100104)
            [
                'nim' => '250411100104',
                'kategori' => 'sertifikasi-profesi',
                'judul' => 'AWS Certified Cloud Practitioner (CLF-C02)',
                'penyelenggara' => 'Amazon Web Services Training & Certification',
                'nomor' => 'AWS-CLF-2026-88310',
                'terbit' => '2026-01-12',
                'kedaluwarsa' => '2029-01-12',
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Tautan kredensial resmi AWS aktif dan tervalidasi.',
                'tautan' => 'https://cp.certmetrics.com/amazon/en/public/verify/credential',
            ],
            [
                'nim' => '250411100104',
                'kategori' => 'kompetisi-lomba',
                'judul' => 'Finalis Nasional Hackathon Inovasi Maritim Indonesia',
                'penyelenggara' => 'Kementerian Kelautan & Perikanan RI',
                'nomor' => 'KKP-HACK-2026-077',
                'terbit' => '2026-04-22',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Tervalidasi bersama surat tugas dari Wakil Rektor III ITB.',
                'tautan' => null,
            ],

            // 5. Mustofa (250411100105)
            [
                'nim' => '250411100105',
                'kategori' => 'kompetisi-lomba',
                'judul' => 'Pendanaan PKM Karsa Cipta — Sensor Tambak Pintar',
                'penyelenggara' => 'Direktorat Belmawa Kemdiktisaintek',
                'nomor' => 'BELMAWA-PKM-2026-509',
                'terbit' => '2026-06-05',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Kontrak pendanaan PKM KC tercatat di LPPM ITB.',
                'tautan' => null,
            ],
            [
                'nim' => '250411100105',
                'kategori' => 'sertifikasi-profesi',
                'judul' => 'Cisco Certified Network Associate (CCNA) — Introduction to Networks',
                'penyelenggara' => 'Cisco Networking Academy ITB',
                'nomor' => 'CSCO-ITB-2025-664',
                'terbit' => '2025-11-28',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Diterbitkan oleh akademi mitra resmi kampus.',
                'tautan' => null,
            ],

            // 6. Muhammad Maulana Ramadhan (250411100106)
            [
                'nim' => '250411100106',
                'kategori' => 'magang-industri',
                'judul' => 'Kunjungan & Praktik Analisis Mutu Rantai Pasok Manufaktur',
                'penyelenggara' => 'PT Semen Nusantara Gresik',
                'nomor' => 'SNG-KP-2026-312',
                'terbit' => '2026-08-29',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Surat keterangan praktik industri bertanda tangan manajer QA valid.',
                'tautan' => null,
            ],

            // 7. Wildan Firdaus (250411100107)
            [
                'nim' => '250411100107',
                'kategori' => 'seminar-workshop',
                'judul' => 'Bootcamp Administrasi Linux Server & Hardening Nginx',
                'penyelenggara' => 'Unit Pelaksana Teknis TIK ITB',
                'nomor' => 'ITB-TIK-2026-142',
                'terbit' => '2026-05-09',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Daftar hadir dan hasil praktikum lulus 100%.',
                'tautan' => null,
            ],
            [
                'nim' => '250411100107',
                'kategori' => 'kompetisi-lomba',
                'judul' => 'Peserta Capture The Flag (CTF) Cyber Jawara Regional',
                'penyelenggara' => 'CSIRT Akademik Indonesia',
                'nomor' => 'CSIRT-CTF-2026-803',
                'terbit' => '2026-10-10',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_MENUNGGU,
                'catatan' => null,
                'tautan' => null,
            ],

            // 8. Miftahul Ulum (250411100108)
            [
                'nim' => '250411100108',
                'kategori' => 'organisasi-kepanitiaan',
                'judul' => 'Koordinator Divisi Acara Dies Natalis Institut Teknologi Bangkalan',
                'penyelenggara' => 'Panitia Dies Natalis ITB 2026',
                'nomor' => 'ITB-DN-2026-031',
                'terbit' => '2026-09-18',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Terverifikasi oleh Biro Kemahasiswaan ITB.',
                'tautan' => null,
            ],

            // 9. Akbar Imam Maulana (250411100109)
            [
                'nim' => '250411100109',
                'kategori' => 'sertifikasi-profesi',
                'judul' => 'Sertifikasi Pengembangan RESTful API & Integrasi Mobile',
                'penyelenggara' => 'Dicoding & Pusat Pelatihan TIK ITB',
                'nomor' => 'ITB-API-2026-419',
                'terbit' => '2026-07-14',
                'kedaluwarsa' => '2029-07-14',
                'status' => Sertifikat::STATUS_DISETUJUI,
                'catatan' => 'Sertifikat kompetensi lulus ujian praktik API tervalidasi.',
                'tautan' => 'https://kredensial.itb-bangkalan.ac.id/verify/ITB-API-2026-419',
            ],
            [
                'nim' => '250411100109',
                'kategori' => 'organisasi-kepanitiaan',
                'judul' => 'Anggota Divisi Teknologi Informasi BEM Institut Teknologi Bangkalan',
                'penyelenggara' => 'BEM Institut Teknologi Bangkalan',
                'nomor' => 'ITB-BEM-2026-112',
                'terbit' => '2026-10-02',
                'kedaluwarsa' => null,
                'status' => Sertifikat::STATUS_MENUNGGU,
                'catatan' => null,
                'tautan' => null,
            ],
        ];

        foreach ($sertifikatSeed as $item) {
            $mhs = $mahasiswas[$item['nim']];
            $fileName = 'sertifikat/sample-'.strtolower(preg_replace('/[^A-Za-z0-9]/', '-', $item['nomor'])).'.pdf';

            $this->buatContohPdfSertifikat(
                $fileName,
                $item['judul'],
                $mhs->user->name,
                $mhs->nim,
                $item['penyelenggara'],
                $item['nomor'],
                $item['terbit']
            );

            $sertifikat = Sertifikat::firstOrNew(['nomor_sertifikat' => $item['nomor']]);
            $sertifikat->mahasiswa_id = $mhs->id;
            $sertifikat->kategori_id = $kategoris[$item['kategori']]->id;
            $sertifikat->judul = $item['judul'];
            $sertifikat->penyelenggara = $item['penyelenggara'];
            $sertifikat->nomor_sertifikat = $item['nomor'];
            $sertifikat->tanggal_terbit = $item['terbit'];
            $sertifikat->tanggal_kedaluwarsa = $item['kedaluwarsa'];
            $sertifikat->file_path = $fileName;
            $sertifikat->status_verifikasi = $item['status'];
            $sertifikat->tautan_kredensial = $item['tautan'];
            $sertifikat->save();

            if ($item['status'] !== Sertifikat::STATUS_MENUNGGU && $sertifikat->verifikasis()->count() === 0) {
                Verifikasi::create([
                    'sertifikat_id' => $sertifikat->id,
                    'admin_id' => $admin->id,
                    'status' => $item['status'],
                    'catatan' => $item['catatan'],
                    'diverifikasi_pada' => now()->subDays(rand(2, 30)),
                ]);
            }
        }

        // Portofolio Karya Mahasiswa (semua 9 mahasiswa)
        $portofolios = [
            [
                'nim' => '250411100101',
                'judul' => 'SiKapal Madura — Portal Jadwal & Logistik Pelabuhan Kamal',
                'deskripsi' => 'Sistem pemantauan jadwal penyeberangan, antrean kendaraan logistik, dan notifikasi cuaca maritim berbasis RESTful API Laravel 13.',
                'teknologi' => 'Laravel 13, MySQL, Bootstrap 5, Sanctum API',
                'tautan_demo' => 'https://sikapal-demo.itb-bangkalan.ac.id',
                'tautan_repo' => 'https://github.com/fahrulrhezi-itb/sikapal-madura',
                'tahun' => 2026,
            ],
            [
                'nim' => '250411100101',
                'judul' => 'ArsipLab ITB — Inventaris & Peminjaman Perangkat Laboratorium',
                'deskripsi' => 'Aplikasi web manajemen peminjaman modul praktikum dan perangkat jaringan dengan pelacakan status pengembalian serta laporan per semester.',
                'teknologi' => 'PHP 8.4, Laravel, Eloquent ORM, Bootstrap 5',
                'tautan_demo' => 'https://arsiplab.itb-bangkalan.ac.id',
                'tautan_repo' => 'https://github.com/fahrulrhezi-itb/arsiplab-itb',
                'tahun' => 2025,
            ],
            [
                'nim' => '250411100102',
                'judul' => 'Dashboard Layanan Perizinan UMKM Kabupaten Bangkalan',
                'deskripsi' => 'Purwarupa sistem pelacakan berkas izin usaha mikro dan analisis waktu penyelesaian layanan per kecamatan.',
                'teknologi' => 'Laravel, PostgreSQL, SQL Analytics, Bootstrap 5',
                'tautan_demo' => 'https://umkm-bangkalan.itb-bangkalan.ac.id',
                'tautan_repo' => 'https://github.com/rahmadbagus-itb/umkm-bangkalan',
                'tahun' => 2026,
            ],
            [
                'nim' => '250411100103',
                'judul' => 'Sistem Desain Akademik Aksesibel (ITB Design Tokens)',
                'deskripsi' => 'Dokumentasi komponen antarmuka responsif berkontras WCAG AAA untuk aplikasi akademik kampus dengan dukungan keyboard penuh.',
                'teknologi' => 'HTML5, CSS Custom Properties, Bootstrap 5, Figma',
                'tautan_demo' => 'https://design.itb-bangkalan.ac.id',
                'tautan_repo' => 'https://github.com/rismaputri-rpl/itb-design-tokens',
                'tahun' => 2026,
            ],
            [
                'nim' => '250411100104',
                'judul' => 'E-Riset LPPM — Pengajuan & Review Proposal Hibah Internal',
                'deskripsi' => 'Platform pengelolaan hibah penelitian dosen dan mahasiswa dengan alur review berlapis, rubrik penilaian otomatis, dan riwayat revisi.',
                'teknologi' => 'Laravel 13, Spatie RBAC, PHPUnit, Docker',
                'tautan_demo' => 'https://eriset.itb-bangkalan.ac.id',
                'tautan_repo' => 'https://github.com/faisalarifin-itb/eriset-lppm',
                'tahun' => 2026,
            ],
            [
                'nim' => '250411100105',
                'judul' => 'AquaSense Bangkalan — Monitoring Salinitas & pH Tambak IoT',
                'deskripsi' => 'Perangkat sensor terhubung Wi-Fi/LoRa yang mengirim telemetri salinitas, suhu, dan pH air tambak secara berkala ke API Laravel.',
                'teknologi' => 'ESP32, C++, MQTT, Laravel API, MySQL',
                'tautan_demo' => null,
                'tautan_repo' => 'https://github.com/mustofa-iot-itb/aquasense-bangkalan',
                'tahun' => 2026,
            ],
            [
                'nim' => '250411100106',
                'judul' => 'BatikTrack — Pencatatan Persediaan & Mutu Sentra Batik Tanjung Bumi',
                'deskripsi' => 'Sistem informasi pengelolaan bahan baku kain, pewarna alami, dan jadwal pengiriman pengrajin batik lokal Bangkalan.',
                'teknologi' => 'SQL, Excel Macro, Laravel, Statistical QC',
                'tautan_demo' => null,
                'tautan_repo' => 'https://github.com/maulanaramadhan-tin/batik-track',
                'tahun' => 2026,
            ],
            [
                'nim' => '250411100107',
                'judul' => 'AuditHeader — Utilitas Pemeriksa Security Header HTTP Kampus',
                'deskripsi' => 'Skrip otomasi untuk memindai kepatuhan header keamanan HTTP (CSP, HSTS, X-Frame-Options) pada subdomain layanan kampus.',
                'teknologi' => 'PHP 8.4, Bash, Nginx, OWASP Checklist',
                'tautan_demo' => null,
                'tautan_repo' => 'https://github.com/wildanfirdaus-sec/audit-header',
                'tahun' => 2026,
            ],
            [
                'nim' => '250411100108',
                'judul' => 'Katalog Skripsi & Tugas Akhir Berbasis Indeks Topik',
                'deskripsi' => 'Aplikasi repositori metadata tugas akhir mahasiswa Sistem Informasi lengkap dengan filter dosen pembimbing dan tahun lulus.',
                'teknologi' => 'Laravel 13, MySQL, Eloquent Scope, Bootstrap 5',
                'tautan_demo' => null,
                'tautan_repo' => 'https://github.com/miftahululum-sif/katalog-ta',
                'tahun' => 2026,
            ],
            [
                'nim' => '250411100109',
                'judul' => 'ITB-Connect — Klien Informasi Jadwal & Pengumuman Kampus',
                'deskripsi' => 'Aplikasi web progresif dan gateway REST API untuk menyinkronkan jadwal kuliah, kalender akademik, dan pengumuman BAAK.',
                'teknologi' => 'Laravel Sanctum, Fetch API, Bootstrap 5, MySQL',
                'tautan_demo' => 'https://connect.itb-bangkalan.ac.id',
                'tautan_repo' => 'https://github.com/akbarimam-itb/itb-connect',
                'tahun' => 2026,
            ],
        ];

        foreach ($portofolios as $item) {
            $mhs = $mahasiswas[$item['nim']];
            Portofolio::updateOrCreate(
                ['mahasiswa_id' => $mhs->id, 'judul' => $item['judul']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'teknologi' => $item['teknologi'],
                    'tautan_demo' => $item['tautan_demo'],
                    'tautan_repo' => $item['tautan_repo'],
                    'tahun' => $item['tahun'],
                ]
            );
        }

        // Keahlian Mahasiswa (semua 9 mahasiswa)
        $keahlians = [
            '250411100101' => [
                ['Laravel 13 & PHP 8', 'Mahir'],
                ['Perancangan Basis Data MySQL', 'Mahir'],
                ['RESTful API & Sanctum', 'Mahir'],
                ['Keamanan Aplikasi Web OWASP', 'Menengah'],
                ['Docker & Linux Dasar', 'Dasar'],
            ],
            '250411100102' => [
                ['Analisis Proses Bisnis (BPMN)', 'Mahir'],
                ['SQL & Pemodelan Data', 'Mahir'],
                ['Tata Kelola TI (COBIT)', 'Menengah'],
                ['Visualisasi Data KPI', 'Menengah'],
            ],
            '250411100103' => [
                ['UI/UX Research & Prototyping', 'Mahir'],
                ['HTML5, CSS3 & Bootstrap 5', 'Mahir'],
                ['Aksesibilitas Web WCAG', 'Menengah'],
                ['JavaScript ES6 Fetch API', 'Menengah'],
            ],
            '250411100104' => [
                ['Laravel & Arsitektur MVC', 'Mahir'],
                ['Automated Testing PHPUnit', 'Mahir'],
                ['AWS Cloud & Deployment', 'Menengah'],
                ['PostgreSQL & Query Tuning', 'Menengah'],
            ],
            '250411100105' => [
                ['Mikrokontroler ESP32 & C++', 'Mahir'],
                ['Protokol IoT MQTT', 'Menengah'],
                ['Jaringan Komputer Cisco', 'Menengah'],
                ['Integrasi Backend API', 'Dasar'],
            ],
            '250411100106' => [
                ['Manajemen Rantai Pasok', 'Mahir'],
                ['Pengendalian Mutu Statistik', 'Mahir'],
                ['Simulasi Sistem Industri', 'Menengah'],
            ],
            '250411100107' => [
                ['Administrasi Server Linux', 'Menengah'],
                ['Pengujian Keamanan Web', 'Menengah'],
                ['Git & CI/CD Pipeline', 'Menengah'],
            ],
            '250411100108' => [
                ['Perancangan ERD & Normalisasi', 'Mahir'],
                ['Query SQL & Pelaporan', 'Menengah'],
                ['Laravel Blade & Bootstrap', 'Dasar'],
            ],
            '250411100109' => [
                ['RESTful API & JSON Resource', 'Mahir'],
                ['JavaScript ES6 & Fetch API', 'Menengah'],
                ['Laravel 13 & Sanctum', 'Menengah'],
            ],
        ];

        foreach ($keahlians as $nim => $daftar) {
            $mhs = $mahasiswas[$nim];
            foreach ($daftar as [$nama, $tingkat]) {
                Keahlian::updateOrCreate(
                    ['mahasiswa_id' => $mhs->id, 'nama_keahlian' => $nama],
                    ['tingkat' => $tingkat]
                );
            }
        }

        // Pengalaman & Pencapaian Mahasiswa
        $pengalamans = [
            [
                'nim' => '250411100101',
                'judul_posisi' => 'Asisten Praktikum Pemrograman Berbasis Web',
                'organisasi' => 'Laboratorium Rekayasa Perangkat Lunak — ITB',
                'jenis' => 'Asisten',
                'mulai' => '2026-02-01',
                'selesai' => '2026-07-31',
                'deskripsi' => 'Membimbing praktikan pada materi Eloquent ORM, Form Request Validation, Sanctum API, dan praktik pengamanan aplikasi web.',
            ],
            [
                'nim' => '250411100101',
                'judul_posisi' => 'Backend Developer Intern (MSIB)',
                'organisasi' => 'PT Pelabuhan Digital Nusantara Surabaya',
                'jenis' => 'Magang',
                'mulai' => '2026-06-01',
                'selesai' => '2026-09-30',
                'deskripsi' => 'Mengembangkan modul integrasi manifest kapal dan optimasi query eager loading pada sistem internal operasional.',
            ],
            [
                'nim' => '250411100102',
                'judul_posisi' => 'Koordinator Divisi Riset & Analisis',
                'organisasi' => 'Himpunan Mahasiswa Sistem Informasi (HMSI) ITB',
                'jenis' => 'Organisasi',
                'mulai' => '2025-10-01',
                'selesai' => null,
                'deskripsi' => 'Mengelola kajian transformasi digital kampus, dokumentasi program kerja himpunan, serta koordinasi seminar prodi.',
            ],
            [
                'nim' => '250411100103',
                'judul_posisi' => 'Ketua Divisi Desain & Publikasi',
                'organisasi' => 'ITB Tech Festival 2026',
                'jenis' => 'Kepanitiaan',
                'mulai' => '2026-03-01',
                'selesai' => '2026-08-20',
                'deskripsi' => 'Merancang identitas visual acara teknologi tahunan kampus yang dihadiri lebih dari 450 peserta lintas perguruan tinggi.',
            ],
            [
                'nim' => '250411100104',
                'judul_posisi' => 'Koordinator Riset Perangkat Lunak',
                'organisasi' => 'Komunitas Pengembang Perangkat Lunak ITB',
                'jenis' => 'Organisasi',
                'mulai' => '2025-11-15',
                'selesai' => null,
                'deskripsi' => 'Menyelenggarakan sesi bedah kode rutin setiap dua pekan dan membina tim kompetisi GEMASTIK serta hackathon.',
            ],
            [
                'nim' => '250411100105',
                'judul_posisi' => 'Ketua Tim PKM Karsa Cipta',
                'organisasi' => 'LPPM Institut Teknologi Bangkalan',
                'jenis' => 'Penghargaan',
                'mulai' => '2026-05-01',
                'selesai' => '2026-10-30',
                'deskripsi' => 'Memimpin tim lintas prodi merancang alat telemetri kualitas air tambak udang untuk mitra petambak di Kecamatan Klampis.',
            ],
            [
                'nim' => '250411100106',
                'judul_posisi' => 'Peserta Praktik Quality Assurance',
                'organisasi' => 'PT Semen Nusantara Gresik',
                'jenis' => 'Magang',
                'mulai' => '2026-06-15',
                'selesai' => '2026-08-28',
                'deskripsi' => 'Melakukan pemetaan variasi mutu lini pengemasan dan menyusun usulan perbaikan standar inspeksi harian.',
            ],
            [
                'nim' => '250411100109',
                'judul_posisi' => 'Staf Divisi Teknologi Informasi',
                'organisasi' => 'BEM Institut Teknologi Bangkalan',
                'jenis' => 'Organisasi',
                'mulai' => '2026-01-20',
                'selesai' => null,
                'deskripsi' => 'Mengelola pemeliharaan situs informasi organisasi dan integrasi formulir pendaftaran kegiatan mahasiswa.',
            ],
        ];

        foreach ($pengalamans as $item) {
            $mhs = $mahasiswas[$item['nim']];
            Pengalaman::updateOrCreate(
                [
                    'mahasiswa_id' => $mhs->id,
                    'judul_posisi' => $item['judul_posisi'],
                    'organisasi' => $item['organisasi'],
                ],
                [
                    'jenis' => $item['jenis'],
                    'tanggal_mulai' => $item['mulai'],
                    'tanggal_selesai' => $item['selesai'],
                    'deskripsi' => $item['deskripsi'],
                ]
            );
        }

        // Catatan Pembimbing Awal
        $catatanSeed = [
            [
                'nim' => '250411100101',
                'kategori' => 'Apresiasi',
                'isi' => 'Dokumentasi sertifikasi BNSP dan prestasi GEMASTIK sudah sangat kuat. Segera perbaiki unggahan sertifikat workshop OWASP yang tertunda agar seluruh portofolio akademik lengkap.',
            ],
            [
                'nim' => '250411100103',
                'kategori' => 'Rekomendasi',
                'isi' => 'Direkomendasikan mendaftar program asisten riset hibah LPPM semester depan mengingat konsistensi kontribusi desain sistem aksesibel dan prestasi UX.',
            ],
            [
                'nim' => '250411100102',
                'kategori' => 'Rekomendasi',
                'isi' => 'Tambahkan satu studi kasus analisis sistem informasi beserta diagram BPMN pada menu Portofolio untuk memperkuat profil publik saat melamar magang industri.',
            ],
        ];

        foreach ($catatanSeed as $item) {
            $mhs = $mahasiswas[$item['nim']];
            if ($mhs->dosen_id) {
                CatatanPembimbing::updateOrCreate(
                    [
                        'mahasiswa_id' => $mhs->id,
                        'dosen_id' => $mhs->dosen_id,
                        'kategori_catatan' => $item['kategori'],
                    ],
                    ['isi_catatan' => $item['isi']]
                );
            }
        }

        // Data Dummy Realistis untuk 27 Mahasiswa Tambahan Lintas Prodi & Angkatan (2022–2025)
        $this->seedDataMahasiswaTambahan($mahasiswas, $kategoris, $admin);
    }

    /**
     * Mengisi sertifikat, portofolio, keahlian, dan pengalaman realistis untuk seluruh mahasiswa dummy tambahan.
     */
    private function seedDataMahasiswaTambahan($mahasiswas, $kategoris, User $admin): void
    {
        $nimInti = [
            '250411100101', '250411100102', '250411100103', '250411100104', '250411100105',
            '250411100106', '250411100107', '250411100108', '250411100109',
        ];

        $templateProdi = [
            'TIF' => [
                'sertif' => [
                    ['sertifikasi-profesi', 'Sertifikasi Pengembangan Web Backend & API', 'LSP Informatika Indonesia'],
                    ['kompetisi-lomba', 'Finalis Kompetisi Pemrograman & Rekayasa Aplikasi Jatim', 'APTIKOM Wilayah VII'],
                ],
                'porto' => ['Sistem Informasi Manajemen Layanan Digital Daerah', 'Laravel 13, PostgreSQL, Bootstrap 5, REST API'],
                'skills' => [['Laravel & PHP 8', 'Mahir'], ['PostgreSQL & SQL', 'Menengah'], ['Git & CI/CD', 'Menengah']],
                'exp' => ['Asisten Praktikum Algoritma & Struktur Data', 'Laboratorium Informatika — Institut Teknologi Bangkalan', 'Asisten'],
            ],
            'SIF' => [
                'sertif' => [
                    ['sertifikasi-profesi', 'Sertifikasi Analisis Proses Bisnis & Tata Kelola TI', 'LSP Sistem Informasi Nusantara'],
                    ['seminar-workshop', 'Workshop Visualisasi Data & Business Intelligence', 'Pusat Riset Data Institut Teknologi Bangkalan'],
                ],
                'porto' => ['Dashboard Analitik Kinerja Pelayanan Publik Bangkalan', 'SQL Analytics, Laravel, Chart KPI, BPMN'],
                'skills' => [['Analisis Proses Bisnis', 'Mahir'], ['SQL & Pelaporan KPI', 'Mahir'], ['Manajemen Proyek TI', 'Menengah']],
                'exp' => ['Staf Divisi Riset & Sistem Informasi', 'Himpunan Mahasiswa Sistem Informasi — ITB', 'Organisasi'],
            ],
            'RPL' => [
                'sertif' => [
                    ['sertifikasi-profesi', 'Sertifikasi Quality Assurance & Rekayasa Perangkat Lunak', 'BNSP & LSP Rekayasa Digital'],
                    ['kompetisi-lomba', 'Penghargaan Desain Antarmuka Aplikasi Publik Terbaik', 'Festival Teknologi Madura'],
                ],
                'porto' => ['Aplikasi Web Kolaborasi Tugas Akhir & Review Kode', 'Laravel 13, Bootstrap 5, PHPUnit, Figma'],
                'skills' => [['Rekayasa Perangkat Lunak', 'Mahir'], ['UI/UX & Aksesibilitas', 'Menengah'], ['Pengujian Otomatis', 'Menengah']],
                'exp' => ['Pengembang Antarmuka Magang', 'Studio Perangkat Lunak Mitra Surabaya', 'Magang'],
            ],
            'TEL' => [
                'sertif' => [
                    ['sertifikasi-profesi', 'Kompetensi Otomasi PLC & Mikrokontroler Industri', 'Balai Pelatihan Teknologi Elektro Jatim'],
                    ['kompetisi-lomba', 'Peserta Kontes Robot & Telemetri IoT Nasional', 'Puspresnas Kemdiktisaintek'],
                ],
                'porto' => ['Node Sensor IoT Pemantau Suhu & Kelembapan Gudang', 'ESP32, C++, MQTT, Laravel API'],
                'skills' => [['Mikrokontroler ESP32', 'Mahir'], ['Otomasi PLC & Sensor', 'Menengah'], ['Jaringan & Telemetri', 'Dasar']],
                'exp' => ['Asisten Laboratorium Elektronika & Kendali', 'Laboratorium Teknik Elektro — ITB', 'Asisten'],
            ],
            'TIN' => [
                'sertif' => [
                    ['sertifikasi-profesi', 'Sertifikasi Dasar Pengendalian Mutu & Lean Six Sigma', 'Lembaga Produktivitas Industri Indonesia'],
                    ['magang-industri', 'Kerja Praktik Optimalisasi Lini Produksi & Pergudangan', 'PT Kawasan Industri Gresik'],
                ],
                'porto' => ['Model Simulasi Antrean & Persediaan Bahan Baku UMKM', 'SQL, Statistical QC, Excel Modeling, Laravel'],
                'skills' => [['Pengendalian Mutu Statistik', 'Mahir'], ['Manajemen Rantai Pasok', 'Menengah'], ['Simulasi Sistem Produksi', 'Menengah']],
                'exp' => ['Koordinator Kepanitiaan Seminar Nasional Industri', 'Himpunan Mahasiswa Teknik Industri — ITB', 'Kepanitiaan'],
            ],
        ];

        $idx = 0;
        foreach ($mahasiswas as $nim => $mhs) {
            if (in_array((string) $nim, $nimInti, true)) {
                continue;
            }
            $idx++;
            $kodeProdi = $mhs->programStudi->kode_prodi;
            $tpl = $templateProdi[$kodeProdi] ?? $templateProdi['TIF'];

            // 1. Sertifikat Utama (Disetujui — beberapa angkatan 2022 dibuat sudah kedaluwarsa agar realistis)
            [$katSlug1, $judul1, $penyelenggara1] = $tpl['sertif'][0];
            $nomor1 = sprintf('ITB-%s-%d-%04d', $kodeProdi, $mhs->angkatan, 1000 + $idx);
            $terbit1 = sprintf('%d-%02d-%02d', min((int) date('Y'), $mhs->angkatan + 1), (($idx % 9) + 1), (($idx % 20) + 5));
            $kedaluwarsa1 = ($idx <= 2) ? '2025-10-01' : sprintf('%d-12-31', (int) date('Y') + 2);
            $file1 = 'sertifikat/sample-'.strtolower(preg_replace('/[^A-Za-z0-9]/', '-', $nomor1)).'.pdf';

            $this->buatContohPdfSertifikat($file1, $judul1, $mhs->user->name, $mhs->nim, $penyelenggara1, $nomor1, $terbit1, (int) $mhs->angkatan);

            $srt1 = Sertifikat::firstOrNew(['nomor_sertifikat' => $nomor1]);
            $srt1->mahasiswa_id = $mhs->id;
            $srt1->kategori_id = $kategoris[$katSlug1]->id;
            $srt1->judul = $judul1;
            $srt1->penyelenggara = $penyelenggara1;
            $srt1->nomor_sertifikat = $nomor1;
            $srt1->tanggal_terbit = $terbit1;
            $srt1->tanggal_kedaluwarsa = $kedaluwarsa1;
            $srt1->file_path = $file1;
            $srt1->status_verifikasi = Sertifikat::STATUS_DISETUJUI;
            $srt1->tautan_kredensial = 'https://kredensial.campus.itb.ac.id/verify/'.$nomor1;
            $srt1->save();

            if ($srt1->verifikasis()->count() === 0) {
                Verifikasi::create([
                    'sertifikat_id' => $srt1->id,
                    'admin_id' => $admin->id,
                    'status' => Sertifikat::STATUS_DISETUJUI,
                    'catatan' => 'Nomor dokumen dan berkas resmi cocok dengan data BAAK Institut Teknologi Bangkalan.',
                    'diverifikasi_pada' => now()->subDays(($idx % 25) + 1),
                ]);
            }

            // 2. Sertifikat Kedua (sebagian disetujui, sebagian menunggu verifikasi untuk variasi antrean)
            if ($idx % 2 === 1) {
                [$katSlug2, $judul2, $penyelenggara2] = $tpl['sertif'][1];
                $nomor2 = sprintf('ITB-KMP-%d-%04d', $mhs->angkatan, 2000 + $idx);
                $terbit2 = sprintf('%d-%02d-15', min((int) date('Y'), max($mhs->angkatan, 2025)), (($idx % 10) + 1));
                $status2 = ($idx % 6 === 1) ? Sertifikat::STATUS_MENUNGGU : Sertifikat::STATUS_DISETUJUI;
                $file2 = 'sertifikat/sample-'.strtolower(preg_replace('/[^A-Za-z0-9]/', '-', $nomor2)).'.pdf';

                $this->buatContohPdfSertifikat($file2, $judul2, $mhs->user->name, $mhs->nim, $penyelenggara2, $nomor2, $terbit2, (int) $mhs->angkatan);

                $srt2 = Sertifikat::firstOrNew(['nomor_sertifikat' => $nomor2]);
                $srt2->mahasiswa_id = $mhs->id;
                $srt2->kategori_id = $kategoris[$katSlug2]->id;
                $srt2->judul = $judul2;
                $srt2->penyelenggara = $penyelenggara2;
                $srt2->nomor_sertifikat = $nomor2;
                $srt2->tanggal_terbit = $terbit2;
                $srt2->tanggal_kedaluwarsa = null;
                $srt2->file_path = $file2;
                $srt2->status_verifikasi = $status2;
                $srt2->save();

                if ($status2 === Sertifikat::STATUS_DISETUJUI && $srt2->verifikasis()->count() === 0) {
                    Verifikasi::create([
                        'sertifikat_id' => $srt2->id,
                        'admin_id' => $admin->id,
                        'status' => Sertifikat::STATUS_DISETUJUI,
                        'catatan' => 'Sertifikat kegiatan/lomba terverifikasi sah oleh staf BAAK.',
                        'diverifikasi_pada' => now()->subDays(($idx % 18) + 2),
                    ]);
                }
            }

            // 3. Portofolio Karya
            [$portoJudul, $portoTech] = $tpl['porto'];
            Portofolio::updateOrCreate(
                ['mahasiswa_id' => $mhs->id, 'judul' => "{$portoJudul} ({$kodeProdi})"],
                [
                    'deskripsi' => "Proyek terapan yang dirancang oleh {$mhs->user->name} pada Program Studi {$mhs->programStudi->nama} Institut Teknologi Bangkalan untuk mendukung efisiensi operasional mitra lokal.",
                    'teknologi' => $portoTech,
                    'tautan_demo' => null,
                    'tautan_repo' => 'https://github.com/itb-bangkalan/proyek-'.$mhs->nim,
                    'tahun' => min((int) date('Y'), $mhs->angkatan + 1),
                ]
            );

            // 4. Keahlian
            foreach ($tpl['skills'] as [$namaSkill, $tingkat]) {
                Keahlian::updateOrCreate(
                    ['mahasiswa_id' => $mhs->id, 'nama_keahlian' => $namaSkill],
                    ['tingkat' => $tingkat]
                );
            }

            // 5. Pengalaman
            [$posisi, $org, $jenis] = $tpl['exp'];
            Pengalaman::updateOrCreate(
                ['mahasiswa_id' => $mhs->id, 'judul_posisi' => $posisi, 'organisasi' => $org],
                [
                    'jenis' => $jenis,
                    'tanggal_mulai' => sprintf('%d-02-01', min((int) date('Y'), $mhs->angkatan + 1)),
                    'tanggal_selesai' => null,
                    'deskripsi' => "Berkontribusi aktif pada kegiatan akademik dan pengembangan kompetensi di lingkungan {$org}.",
                ]
            );
        }
    }

    /**
     * [Tambahan di Luar Modul] Membuat file PDF contoh sertifikat valid secara murni (tanpa library eksternal)
     * agar pratinjau dokumen pada seeder dapat langsung dibuka oleh Admin, Dosen, dan Pengunjung.
     */
    private function buatContohPdfSertifikat(
        string $relativePath,
        string $judul,
        string $namaMahasiswa,
        string $nim,
        string $penyelenggara,
        string $nomor,
        string $tanggalTerbit,
        int $angkatan = 2025
    ): void {
        if (Storage::disk('public')->exists($relativePath)) {
            return;
        }

        $clean = static fn (string $text): string => str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], preg_replace('/[^\x20-\x7E]/', ' ', $text) ?? '');

        $lines = [
            '0.043 0.075 0.149 rg 0 500 595 95 re f',
            '0.357 0.576 0.643 rg 0 494 595 6 re f',
            '0.816 0.922 0.886 rg 40 60 515 410 re f',
            '0.169 0.286 0.388 RG 2 w 40 60 515 410 re S',
            'BT /F2 18 Tf 1 1 1 rg 50 555 Td (INSTITUT TEKNOLOGI BANGKALAN - LOKEDING) Tj ET',
            'BT /F1 11 Tf 0.816 0.922 0.886 rg 50 530 Td (ARSIP DOKUMEN SERTIFIKAT MAHASISWA TERVERIFIKASI) Tj ET',
            'BT /F2 15 Tf 0.043 0.075 0.149 rg 65 425 Td (DIBERIKAN KEPADA:) Tj ET',
            'BT /F2 20 Tf 0.169 0.286 0.388 rg 65 392 Td ('.$clean($namaMahasiswa).') Tj ET',
            'BT /F1 12 Tf 0.26 0.34 0.41 rg 65 368 Td (NIM: '.$clean($nim).' | Angkatan '.$angkatan.') Tj ET',
            'BT /F2 13 Tf 0.043 0.075 0.149 rg 65 322 Td (ATAS PENCAPAIAN / PARTISIPASI:) Tj ET',
            'BT /F2 14 Tf 0.169 0.286 0.388 rg 65 296 Td ('.$clean(substr($judul, 0, 62)).') Tj ET',
            'BT /F1 12 Tf 0.26 0.34 0.41 rg 65 256 Td (Penyelenggara: '.$clean(substr($penyelenggara, 0, 58)).') Tj ET',
            'BT /F1 11 Tf 0.26 0.34 0.41 rg 65 228 Td (Nomor Sertifikat: '.$clean($nomor).') Tj ET',
            'BT /F1 11 Tf 0.26 0.34 0.41 rg 65 206 Td (Tanggal Terbit  : '.$clean($tanggalTerbit).') Tj ET',
            'BT /F1 9 Tf 0.26 0.34 0.41 rg 65 95 Td (Dokumen pratinjau resmi seeder LokEding - Institut Teknologi Bangkalan, Madura, Jawa Timur.) Tj ET',
        ];

        $stream = implode("\n", $lines);
        $objects = [];
        $objects[] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objects[] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $objects[] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 595] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>\nendobj\n";
        $objects[] = "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
        $objects[] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>\nendobj\n";
        $objects[] = "6 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n{$stream}\nendstream\nendobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        Storage::disk('public')->put($relativePath, $pdf);
    }
}
