# LokEding — Sistem Manajemen Sertifikat & Portofolio Mahasiswa

**LokEding** adalah sistem informasi resmi manajemen sertifikat terverifikasi dan portofolio akademik mahasiswa untuk **Institut Teknologi Bangkalan (ITB)**, Bangkalan, Madura, Jawa Timur.

Aplikasi ini tidak sekadar menyimpan arsip dokumen, melainkan menyusun **Profil Publik Mahasiswa** yang terkurasi—hanya menampilkan sertifikat berstatus **Disetujui oleh BAAK**—sehingga kredibel saat dibagikan kepada dosen, panitia beasiswa, maupun rekruter industri.

- **URL Produksi Live:** https://lokeding.vercel.app
- **Repositori GitHub:** https://github.com/ejiu1705/LokEding

---

## Ringkasan Proyek

| Atribut | Keterangan |
| :--- | :--- |
| **Nama Aplikasi** | LokEding — Institut Teknologi Bangkalan |
| **Institusi Target** | Institut Teknologi Bangkalan (ITB) — Jl. Raya Telang Teknologi No. 17, Kamal, Bangkalan 69162 |
| **Framework & Runtime** | Laravel 13, PHP 8.5 (mendukung PHP 8.3–8.5) |
| **Basis Data** | MySQL / MariaDB (`db_lokeding_itb`, lokal Laragon) & Supabase PostgreSQL (`ap-southeast-1`, skema terisolasi `lokeding`, RLS 25/25 tabel) |
| **Penyimpanan Media** | Lokal (`Storage::disk('public')`) & **Vercel Private Blob** (`lokeding-media`, region `sin1`, privat di balik proxy RBAC `/media/{path}`) + dukungan opsional Supabase Storage |
| **Frontend & Animasi** | Blade Template Engine, Bootstrap 5.3.3, Bootstrap Icons, Vite 7, Mozilla **PDF.js** (`pdfjs-dist`), **GSAP + ScrollTrigger**, **Motion**, **Lenis**, Fetch API |
| **Palet Warna Resmi** | `#0B1326` (Midnight Navy), `#2B4963` (Academic Slate), `#5B93A4` (Cerulean Teal), `#D0EBE2` (Soft Mint) |
| **Standar Desain UI/UX** | Anti-AI-Slop Engineering ([SKILL.md](.claude/skills/lokeding-anti-ai-slop/SKILL.md)) |
| **Autentikasi & Keamanan** | Session Guard internal kampus (tanpa registrasi publik), login via Email / NIM / NIDN, Laravel Sanctum API v1, Spatie RBAC, Policy Anti-IDOR, Gate Anti-BFLA, Anti-XSS/SQLi/CSRF/CSV-Injection |

---

## Tujuan & Hak Akses 4 Peran (RBAC)

| Peran | Akses & Fitur Utama |
| :--- | :--- |
| **Publik / Rekruter / Mitra** | Eksplorasi Beranda kampus, **Direktori Mahasiswa** (pencarian live, filter Prodi, Angkatan, & Keahlian via REST API v1), melihat **Profil Publik** (`/m/{nim}` & `/p/{slug}`), menyalin tautan profil & tiap karya portofolio, pratinjau langsung PDF sertifikat terverifikasi via **PDF.js Canvas**, serta **Cek Keaslian Sertifikat** (`/cek-sertifikat`) lengkap dengan **QR Code**. |
| **Mahasiswa** | Dashboard progres kelengkapan profil & catatan pembimbing, **Edit Profil** (foto profil, nomor HP/WhatsApp dengan kontrol privasi tampil/sembunyi, repeater hingga 8 sosial media dinamis — Prodi & Angkatan dikunci BAAK), **CRUD Sertifikat** (maks 4 MB, pratinjau PDF.js inline + unduh eksplisit, edit sertifikat sah otomatis reset ke `menunggu`), **CRUD Portofolio** (unggah/hapus thumbnail), **CRUD Keahlian** (anti-duplikat), **CRUD Pengalaman**, **Cetak CV / PDF Resmi khusus pemilik akun** (`/mahasiswa/profil/cetak` + QR Code), serta **Ubah Kata Sandi** mandiri. |
| **Dosen Pembimbing Akademik** | Dashboard pemantauan mahasiswa perwalian (filter perhatian / lengkap), tinjau profil lengkap beserta seluruh sertifikat (termasuk alasan penolakan BAAK) & kontak mahasiswa, kirim & **edit inline Catatan Pembimbing** (`Rekomendasi`, `Evaluasi`, `Apresiasi`) dengan pelacakan status terbaca (`dibaca_pada`), cari riwayat catatan, **Laporan Progres Bimbingan** (filter angkatan + **Ekspor CSV**), serta edit profil & foto profil dosen. |
| **Admin Kampus (BAAK)** | Dashboard statistik kampus & notifikasi dinamis antrean verifikasi, **Antrean Verifikasi Sertifikat** (sorotan nomor sertifikat + salin cepat, pratinjau PDF.js inline, opsi otomatis lanjut ke antrean berikutnya), **Riwayat Log Audit Verifikasi** lengkap dengan filter & pencarian, **Ekspor Rekap CSV** terfilter lengkap dengan catatan verifikasi (aman dari CSV Formula Injection), CRUD **Program Studi** (dengan pencarian), CRUD **Kategori Sertifikat**, CRUD **Pengguna** (filter `tanpa_dosen=1`, auto-hint email `NIM@campus.itb.ac.id`, pembersihan media fisik saat hapus akun), serta edit profil mandiri Admin. |

---

## Daftar Lengkap Seluruh Akun (42 Akun Seeder)

> **Catatan Login:**
> - Semua akun menggunakan kata sandi default seragam: **`password`**
> - Kolom masuk pada `/login` menerima **Email Kampus (`@campus.itb.ac.id`)**, **NIM Mahasiswa**, maupun **NIDN Dosen** secara langsung.
> - Registrasi publik sengaja dinonaktifkan karena sistem bersifat internal kampus (penerbitan akun dikelola oleh BAAK ITB).

### 1. Akun Admin Kampus / BAAK (1 Akun)

| Nama Lengkap | Email Kampus | Password | Peran & Wewenang |
| :--- | :--- | :--- | :--- |
| Rahmat Hidayatullah, S.Kom. | `admin@campus.itb.ac.id` | `password` | Admin BAAK — Verifikasi sertifikat, audit log, master data Prodi/Kategori, & manajemen pengguna |

### 2. Akun Dosen Pembimbing Akademik (5 Akun)

| Kode | Nama Lengkap | NIDN (Login) | Email Kampus | Prodi Homebase | Jabatan | No. HP | Password |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Dosen A** | Dr. Hendra Wijaya, M.Kom. | `0714088501` | `dosen.a@campus.itb.ac.id` | `TIF` (Teknik Informatika) | Lektor Kepala — Pembimbing Akademik | `081234501101` | `password` |
| **Dosen B** | Ir. Ratna Dewi Kartika, M.T. | `0722058802` | `dosen.b@campus.itb.ac.id` | `SIF` (Sistem Informasi) | Lektor — Pembimbing Akademik | `081234501102` | `password` |
| **Dosen C** | Dr. Budi Santoso, M.Cs. | `0719049003` | `dosen.c@campus.itb.ac.id` | `RPL` (Rekayasa Perangkat Lunak) | Lektor — Pembimbing Akademik | `081234501103` | `password` |
| **Dosen D** | Ir. Agus Priyanto, M.T. | `0708118704` | `dosen.d@campus.itb.ac.id` | `TEL` (Teknik Elektro) | Lektor — Pembimbing Akademik | `081234501104` | `password` |
| **Dosen E** | Dewi Lestari, S.T., M.T. | `0727038905` | `dosen.e@campus.itb.ac.id` | `TIN` (Teknik Industri) | Asisten Ahli — Pembimbing Akademik | `081234501105` | `password` |

### 3. Akun Mahasiswa Inti Angkatan 2025 (9 Akun)

| No | Nama Lengkap | NIM (Login) | Email Kampus | Prodi | Angkatan | Dosen Wali | No. HP (Publik) | Password |
| :---: | :--- | :--- | :--- | :---: | :---: | :--- | :--- | :--- |
| 1 | **Fahrul Rhezi** | `250411100101` | `250411100101@campus.itb.ac.id` | `TIF` | 2025 | Dosen A | `081234560101` (Tampil) | `password` |
| 2 | **Rahmad Bagus Setyawan** | `250411100102` | `250411100102@campus.itb.ac.id` | `SIF` | 2025 | Dosen B | `081234560102` (Privat) | `password` |
| 3 | **Risma Putri Murdiono** | `250411100103` | `250411100103@campus.itb.ac.id` | `RPL` | 2025 | Dosen A | `081234560103` (Tampil) | `password` |
| 4 | **Muhammad Faisal Arifin** | `250411100104` | `250411100104@campus.itb.ac.id` | `TIF` | 2025 | Dosen B | `081234560104` (Privat) | `password` |
| 5 | **Mustofa** | `250411100105` | `250411100105@campus.itb.ac.id` | `TEL` | 2025 | Dosen A | `081234560105` (Tampil) | `password` |
| 6 | **Muhammad Maulana Ramadhan** | `250411100106` | `250411100106@campus.itb.ac.id` | `TIN` | 2025 | Dosen B | `081234560106` (Privat) | `password` |
| 7 | **Wildan Firdaus** | `250411100107` | `250411100107@campus.itb.ac.id` | `RPL` | 2025 | Dosen A | `081234560107` (Privat) | `password` |
| 8 | **Miftahul Ulum** | `250411100108` | `250411100108@campus.itb.ac.id` | `SIF` | 2025 | Dosen B | `081234560108` (Tampil) | `password` |
| 9 | **Akbar Imam Maulana** | `250411100109` | `250411100109@campus.itb.ac.id` | `TIF` | 2025 | Dosen A | `081234560109` (Tampil) | `password` |

### 4. Akun Mahasiswa Tambahan Lintas Prodi & Multi-Angkatan 2022–2025 (27 Akun)

| No | Nama Lengkap | NIM (Login) | Email Kampus | Prodi | Angkatan | Dosen Wali | No. HP (Publik) | Password |
| :---: | :--- | :--- | :--- | :---: | :---: | :--- | :--- | :--- |
| 10 | Achmad Fauzi Rahman | `220411100001` | `220411100001@campus.itb.ac.id` | `TIF` | 2022 | Dosen A | `081331002201` (Tampil) | `password` |
| 11 | Siti Nur Halimah | `220411100002` | `220411100002@campus.itb.ac.id` | `SIF` | 2022 | Dosen B | `081331002202` (Privat) | `password` |
| 12 | Bagas Adi Pratama | `220411100003` | `220411100003@campus.itb.ac.id` | `RPL` | 2022 | Dosen C | `081331002203` (Tampil) | `password` |
| 13 | Dina Kartika Sari | `220411100004` | `220411100004@campus.itb.ac.id` | `TEL` | 2022 | Dosen D | `081331002204` (Privat) | `password` |
| 14 | Hendra Kurniawan | `220411100005` | `220411100005@campus.itb.ac.id` | `TIN` | 2022 | Dosen E | `081331002205` (Tampil) | `password` |
| 15 | Nadia Safitri Putri | `220411100006` | `220411100006@campus.itb.ac.id` | `TIF` | 2022 | Dosen A | `081331002206` (Tampil) | `password` |
| 16 | Fajar Ramadhan Putra | `230411100011` | `230411100011@campus.itb.ac.id` | `TIF` | 2023 | Dosen A | `081331002311` (Privat) | `password` |
| 17 | Aulia Rahmawati | `230411100012` | `230411100012@campus.itb.ac.id` | `SIF` | 2023 | Dosen B | `081331002312` (Tampil) | `password` |
| 18 | Rizky Maulana Yusuf | `230411100013` | `230411100013@campus.itb.ac.id` | `RPL` | 2023 | Dosen C | `081331002313` (Tampil) | `password` |
| 19 | Intan Permata Dewi | `230411100014` | `230411100014@campus.itb.ac.id` | `RPL` | 2023 | Dosen C | `081331002314` (Privat) | `password` |
| 20 | Wahyu Eko Saputra | `230411100015` | `230411100015@campus.itb.ac.id` | `TEL` | 2023 | Dosen D | `081331002315` (Tampil) | `password` |
| 21 | Putri Wulandari | `230411100016` | `230411100016@campus.itb.ac.id` | `TIN` | 2023 | Dosen E | `081331002316` (Privat) | `password` |
| 22 | Mochammad Ilham | `230411100017` | `230411100017@campus.itb.ac.id` | `TIF` | 2023 | Dosen A | `081331002317` (Privat) | `password` |
| 23 | Lailatul Maghfiroh | `230411100018` | `230411100018@campus.itb.ac.id` | `SIF` | 2023 | Dosen B | `081331002318` (Tampil) | `password` |
| 24 | Dimas Anggara Wijaya | `240411100021` | `240411100021@campus.itb.ac.id` | `TIF` | 2024 | Dosen A | `081331002421` (Tampil) | `password` |
| 25 | Anisa Fitriani | `240411100022` | `240411100022@campus.itb.ac.id` | `SIF` | 2024 | Dosen B | `081331002422` (Tampil) | `password` |
| 26 | Alvin Hidayat | `240411100023` | `240411100023@campus.itb.ac.id` | `RPL` | 2024 | Dosen C | `081331002423` (Privat) | `password` |
| 27 | Salsa Bila Rahmah | `240411100024` | `240411100024@campus.itb.ac.id` | `RPL` | 2024 | Dosen C | `081331002424` (Tampil) | `password` |
| 28 | Fikri Haikal Hakim | `240411100025` | `240411100025@campus.itb.ac.id` | `TEL` | 2024 | Dosen D | `081331002425` (Tampil) | `password` |
| 29 | Nurul Aini Azzahra | `240411100026` | `240411100026@campus.itb.ac.id` | `TIN` | 2024 | Dosen E | `081331002426` (Privat) | `password` |
| 30 | Rendi Setiawan | `240411100027` | `240411100027@campus.itb.ac.id` | `TEL` | 2024 | Dosen D | `081331002427` (Privat) | `password` |
| 31 | Nabila Khairunnisa | `250411100110` | `250411100110@campus.itb.ac.id` | `SIF` | 2025 | Dosen B | `081331002510` (Tampil) | `password` |
| 32 | Yoga Pratama Putra | `250411100111` | `250411100111@campus.itb.ac.id` | `RPL` | 2025 | Dosen C | `081331002511` (Privat) | `password` |
| 33 | Syarifah Maulidiyah | `250411100112` | `250411100112@campus.itb.ac.id` | `TEL` | 2025 | Dosen D | `081331002512` (Tampil) | `password` |
| 34 | Arif Budiman | `250411100113` | `250411100113@campus.itb.ac.id` | `TIN` | 2025 | Dosen E | `081331002513` (Privat) | `password` |
| 35 | Khairul Anam | `250411100114` | `250411100114@campus.itb.ac.id` | `TIF` | 2025 | Dosen A | `081331002514` (Tampil) | `password` |
| 36 | Zahra Amelia Putri | `250411100115` | `250411100115@campus.itb.ac.id` | `RPL` | 2025 | Dosen C | `081331002515` (Tampil) | `password` |

---

## Nomor Sertifikat Contoh untuk Uji Cek Keaslian (`/cek-sertifikat`)

| Nomor Sertifikat | Pemilik | Status | Perilaku yang Diharapkan |
| :--- | :--- | :---: | :--- |
| `BNSP-JWD-2025-00841` | Fahrul Rhezi (`250411100101`) | **Disetujui** | Tampil **Sertifikat Sah** + QR Code + pratinjau PDF.js langsung & tombol Unduh |
| `BPTI-GEM-2026-0412` | Fahrul Rhezi (`250411100101`) | **Disetujui** | Tampil **Sertifikat Sah** + QR Code + tautan kredensial eksternal |
| `LSP-ASA-2025-0192` | Rahmad Bagus Setyawan (`250411100102`) | **Disetujui** | Tampil **Sertifikat Sah** (Prodi Sistem Informasi) |
| `PDN-MSIB-2026-119` | Fahrul Rhezi (`250411100101`) | **Menunggu** | **Tidak tampil** di publik & `/media/...` mengembalikan **403 Forbidden** bagi tamu (hanya bisa dilihat pemilik, Dosen A, dan Admin) |
| `ITB-HMTI-2026-0045` | Fahrul Rhezi (`250411100101`) | **Ditolak** | **Tidak tampil** di publik; menampilkan banner alasan penolakan BAAK pada halaman edit mahasiswa & tinjauan Dosen A |

---

## Master Data Bawaan

### Program Studi (5 Prodi)
| Kode | Program Studi | Jenjang | Fakultas |
| :---: | :--- | :---: | :--- |
| `TIF` | Teknik Informatika | S1 | Fakultas Teknik & Informatika |
| `SIF` | Sistem Informasi | S1 | Fakultas Teknik & Informatika |
| `RPL` | Rekayasa Perangkat Lunak | S1 | Fakultas Teknik & Informatika |
| `TEL` | Teknik Elektro | S1 | Fakultas Teknologi Industri & Rekayasa |
| `TIN` | Teknik Industri | S1 | Fakultas Teknologi Industri & Rekayasa |

### Kategori Sertifikat (5 Kategori)
1. **Kompetisi & Lomba** — GEMASTIK, PKM, hackathon, dan kejuaraan akademik/rekayasa.
2. **Sertifikasi Profesi** — BNSP, AWS, Cisco, Oracle, Google Cloud, Microsoft.
3. **Seminar & Workshop** — Kuliah tamu, simposium ilmiah, dan lokakarya teknis.
4. **Organisasi & Kepanitiaan** — BEM, Himpunan Mahasiswa, UKM, dan kepanitiaan kampus.
5. **Magang & Industri** — Kerja praktik, MSIB Kampus Merdeka, dan riset kolaborasi industri.

---

## Pemetaan 7 Modul Perkuliahan & Fitur Tambahan

| Modul | Topik Utama | Implementasi pada LokEding |
| :--- | :--- | :--- |
| **Modul I** | Laravel 13, MVC, Blade, Vite | Struktur MVC, named route & route group, middleware di `bootstrap/app.php`, atribut `#[Middleware]`, Blade layout (`@extends`/`@section`/`@yield`), Blade Component (`<x-stat-card>`, `<x-status-badge>`, `<x-empty-state>`, `<x-brand-mark>`), dan Vite 7. |
| **Modul II** | Database & Eloquent ORM | 12+ tabel domain berurutan sesuai ketergantungan FK, Model (`$fillable`, `$casts`), Factory + State, Seeder 42 akun & 60 sertifikat, Local Query Scope (`scopeDisetujui`, `scopeMenunggu`, `scopeDitolak`, `scopeAngkatan`), relasi Eloquent, `with()`, `withCount()`, dan `Model::preventLazyLoading()`. |
| **Modul III** | CRUD & Validasi Data | Resource Controller 7 method untuk Sertifikat, Portofolio, Keahlian, Pengalaman, Kategori, Program Studi, dan Pengguna; Route Model Binding; Form Request (`Store...Request` & `Update...Request`); `$request->validated()`, `preventSilentlyDiscardingAttributes()`, `when()`, `paginate()->withQueryString()`, `Paginator::useBootstrapFive()`. |
| **Modul IV** | RESTful API & Konsumsi API | Endpoint `/api/v1/` (login, me, logout, program-studi, mahasiswa + filter angkatan, profil publik, dan CRUD sertifikat Sanctum), `ForceJsonResponse`, API Resource (`JsonResource`, `whenLoaded()`, `whenCounted()`), serta klien pencarian live berbasis `fetch()` + `async/await` + `esc()`. |
| **Modul V** | Autentikasi & RBAC | Autentikasi session internal kampus (Login via Email/NIM/NIDN, Logout, Ubah Kata Sandi mandiri yang mencabut token Sanctum aktif — tanpa registrasi publik), rate limiter login, middleware `auth`/`guest`, serta RBAC Spatie (`admin`, `dosen`, `mahasiswa`) dan direktif `@role`/`@can`. |
| **Modul VI** | Keamanan Web & Otorisasi | Anti-XSS (`{{ }}`, `url:http,https`, `esc()`), Anti-SQLi (Eloquent binding & whitelist `orderBy`), Anti-CSRF (`@csrf`), Anti-IDOR (6 Policy termasuk `SertifikatPolicy`, `PortofolioPolicy`, `KeahlianPolicy`, `PengalamanPolicy`, `MahasiswaPolicy`, `KategoriPolicy`), Anti-BFLA (`Gate` + `role:` + `can:`), Privasi Media `403` untuk berkas belum disetujui, Anti-CSV Formula Injection, dan Security Headers (`X-Frame-Options`, `X-Content-Type-Options`, HSTS). |
| **Modul VII** | SPA, CI/CD, & Deployment | Kesiapan produksi (`APP_ENV=production`, `APP_DEBUG=false`, `npm run build`), `vercel.json` (`vercel-php@0.9.0`), `api/index.php`, `.vercelignore`, optimasi region `sin1`, Supabase PostgreSQL (`PDO::ATTR_EMULATE_PREPARES => true`, `ilike`, skema terisolasi `lokeding`), dan **Vercel Private Blob** permanen. |

### Fitur Tambahan di Luar Modul I–VII (`[Tambahan di Luar Modul]`)
- **Pratinjau Sertifikat Langsung via Mozilla PDF.js (`<canvas>`) + Unduh Eksplisit (`?download=1`):** Dokumen PDF tampil seketika di dalam halaman/modal dengan kontrol zoom dan scroll internal tanpa memicu auto-download (aman dari pembajakan IDM, pengaturan Chrome PDF, maupun browser mobile). Berkas baru terunduh saat tombol **Unduh** (`Content-Disposition: attachment`) diklik.
- **Penyimpanan Media Cloud Permanen & Privat (`MediaStorageService`):** Validasi ketat MIME (`pdf,jpg,jpeg,png,webp`, maks **4 MB** agar aman di bawah batas 4.5 MB serverless Vercel), nama berkas acak kriptografis 40 karakter, penyimpanan permanen otomatis ke **Vercel Private Blob** (atau Supabase Storage jika `SUPABASE_SECRET_KEY` diisi), serta proxy terotorisasi `/media/{path}` dengan proteksi path traversal & privasi sertifikat `403`.
- **Cetak CV / Portofolio PDF Khusus Pemilik Akun + QR Code:** Rute `/mahasiswa/profil/cetak` hanya dapat diakses oleh mahasiswa pemilik akun yang sedang login, memuat QR Code verifikasi profil (`chillerlan/php-qrcode`), dan halaman profil publik `/m/{nim}` otomatis diblokir dari pencetakan tamu melalui `@media print`.
- **Profil Akademik Kaya Informasi:** Unggah/hapus foto profil (Mahasiswa & Dosen, tampil juga di sidebar), nomor HP/WhatsApp dengan sakelar privasi (`tampilkan_no_hp`), dan repeater sosial media dinamis hingga 8 platform.
- **Animasi Interaktif Terukur & Notifikasi Dinamis:** Sidebar lipat (*collapsible*), latar kanvas geometris interaktif, *cursor spotlight*, koreografi **GSAP + ScrollTrigger**, mikro-interaksi pegas **Motion**, guliran halus **Lenis**, modal pop-up konfirmasi sukses & hapus kustom, lonceng & angka notifikasi per peran, halaman galat kustom (`403`, `404`, `419`, `429`, `500`), serta kepatuhan `prefers-reduced-motion`.

---

## Daftar Endpoint RESTful API v1

| Method | Endpoint | Akses | Deskripsi |
| :---: | :--- | :---: | :--- |
| `POST` | `/api/v1/login` | Publik (throttle) | Login email + password, mengembalikan Bearer token Sanctum berprefiks `lokeding_` |
| `GET` | `/api/v1/me` | `auth:sanctum` | Profil pengguna yang sedang terautentikasi |
| `POST` | `/api/v1/logout` | `auth:sanctum` | Mencabut token Sanctum saat ini |
| `GET` | `/api/v1/program-studi` | Publik (throttle) | Daftar seluruh program studi ITB |
| `GET` | `/api/v1/mahasiswa` | Publik (throttle) | Direktori mahasiswa (parameter: `cari`, `prodi`, `angkatan`, `keahlian`, `urut`) |
| `GET` | `/api/v1/mahasiswa/{nim}` | Publik (throttle) | Detail profil publik mahasiswa (hanya sertifikat disetujui; `no_hp` hanya jika diizinkan) |
| `GET/POST/PUT/DELETE` | `/api/v1/sertifikat[/{id}]` | `auth:sanctum` | CRUD sertifikat milik mahasiswa terautentikasi (terproteksi `SertifikatPolicy`) |

---

## Arsitektur Produksi Cloud & Environment Variables

- **Serverless Runtime:** Vercel region **`sin1` (Singapura)** dengan PHP 8.5 (`vercel-php@0.9.0`).
- **Basis Data:** Supabase PostgreSQL (`ap-southeast-1`, skema terisolasi `lokeding`, RLS aktif pada **25/25 tabel**, Transaction Pooler port `6543` untuk runtime & Session Pooler port `5432` untuk migrasi).
- **Penyimpanan Media Permanen:** Vercel Private Blob Store (`lokeding-media`, `access: private`, region `sin1`) melalui `BLOB_READ_WRITE_TOKEN` + `BLOB_STORE_ID`.

### Ringkasan Variabel Lingkungan Utama (lihat [.env.example](.env.example))

| Kelompok | Variabel Penting |
| :--- | :--- |
| **Aplikasi & Waktu** | `APP_NAME`, `APP_ENV`, `APP_KEY` *(secret)*, `APP_DEBUG`, `APP_URL`, `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, `APP_TIMEZONE=Asia/Jakarta`, `VITE_APP_NAME` |
| **Database** | `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` *(secret)*, `DB_SCHEMA=lokeding`, `DB_SSLMODE=require` |
| **Sesi, Cache & Keamanan** | `SESSION_DRIVER=database`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax`, `SESSION_COOKIE=lokeding_itb_session`, `CACHE_STORE=database`, `CACHE_PREFIX=lokeding_cache_`, `BCRYPT_ROUNDS=12`, `SANCTUM_STATEFUL_DOMAINS`, `SANCTUM_TOKEN_PREFIX=lokeding_` |
| **Media Cloud Permanen** | `BLOB_READ_WRITE_TOKEN` *(secret)*, `BLOB_STORE_ID`, `BLOB_ACCESS=private`, *(opsional)* `SUPABASE_URL`, `SUPABASE_SECRET_KEY` *(secret)*, `SUPABASE_STORAGE_BUCKET=lokeding-media` |
| **Serverless `/tmp` & Log** | `LOG_CHANNEL=stderr`, `LOG_LEVEL=warning`, `QUEUE_CONNECTION=sync`, `APP_MAINTENANCE_DRIVER=cache`, `APP_MAINTENANCE_STORE=database`, `VIEW_COMPILED_PATH=/tmp/storage/framework/views`, `APP_*_CACHE=/tmp/*.php`, `MAIL_FROM_ADDRESS=baak@campus.itb.ac.id` |

---

## Cara Instalasi & Menjalankan di Lokal (Laragon)

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database MySQL bernama `db_lokeding_itb` (charset `utf8mb4`, collation `utf8mb4_unicode_ci`) lalu jalankan:

```bash
php artisan config:clear
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Akses aplikasi di `http://127.0.0.1:8000`.

---

## Pengujian Otomatis

Seluruh fitur fungsional, integritas relasi (tanpa N+1 lazy loading), privasi media, Vercel Private Blob / Supabase Storage, serta audit keamanan OWASP (XSS, SQLi, Mass Assignment, IDOR, BFLA, CSV Formula Injection, Upload Security, Rate-Limit, Session Hardening) diuji otomatis melalui **26 test case (474 assertion)**:

```bash
php artisan test
```
