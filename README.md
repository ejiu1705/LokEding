# LokEding — Sistem Manajemen Sertifikat & Portofolio Mahasiswa

**LokEding** adalah platform web proyek akhir perkuliahan untuk **Institut Teknologi Bangkalan (ITB)** yang digunakan mahasiswa untuk mendokumentasikan, memverifikasi, dan mempublikasikan sertifikat akademik/non-akademik, portofolio karya, keahlian, serta riwayat pengalaman selama masa studi.

Berbeda dari sekadar arsip berkas, LokEding menghadirkan halaman **Profil Publik Mahasiswa** bergaya profesional yang terkurasi—hanya menampilkan sertifikat yang telah diverifikasi oleh Admin Kampus—sehingga siap dibagikan kepada dosen, panitia beasiswa, maupun rekruter industri.

---

## Ringkasan Proyek

| Atribut | Keterangan |
| :--- | :--- |
| **Nama Aplikasi** | LokEding |
| **Institusi Target** | Institut Teknologi Bangkalan (ITB) — Bangkalan, Madura, Jawa Timur |
| **Framework & Runtime** | Laravel 13, PHP 8.4/8.5 (mendukung PHP 8.3–8.5) |
| **Database** | MySQL / MariaDB (`db_lokeding_itb` via Laragon) & PostgreSQL / Supabase (opsi produksi) |
| **Frontend** | Blade Template Engine, Bootstrap 5.3.3, Bootstrap Icons, Custom CSS Tokens, Vite, Fetch API |
| **Palet Kustom** | `#0B1326` (Midnight Navy), `#2B4963` (Academic Slate), `#5B93A4` (Cerulean Teal), `#D0EBE2` (Soft Mint) |
| **Standar Desain UI/UX** | Anti-AI-Slop Engineering ([SKILL.md](.claude/skills/lokeding-anti-ai-slop/SKILL.md), adaptasi `Krirox/anti-ai-slop-skills`) |
| **Autentikasi & Otorisasi** | Laravel Breeze (Blade Session), Laravel Sanctum (API Bearer Token), Spatie Laravel Permission (RBAC), Laravel Gate & Policy |

---

## Pemetaan 7 Modul Perkuliahan ke Fitur LokEding

| Modul | Topik Utama | Implementasi pada LokEding |
| :--- | :--- | :--- |
| **Modul I** | Laravel 13, MVC, Blade, Vite | Struktur MVC, named route & route group, middleware di `bootstrap/app.php`, atribut `#[Middleware]`, Blade layout (`@extends`/`@section`/`@yield`), Blade Component (`<x-stat-card>`, `<x-status-badge>`, `<x-empty-state>`), dan Vite. |
| **Modul II** | Database & Eloquent ORM | 11 tabel utama berurutan sesuai ketergantungan FK, Model (`$fillable`, `$casts`), Factory + State, Seeder data ITB, Local Query Scope (`scopeDisetujui`, `scopeMenunggu`), relasi Eloquent, `with()`, `withCount()`, dan `Model::preventLazyLoading()`. |
| **Modul III** | CRUD & Validasi Data | Resource Controller 7 method untuk Sertifikat, Portofolio, Keahlian, Pengalaman, Kategori, Program Studi, dan Pengguna; Route Model Binding; Form Request (`Store...Request` & `Update...Request`); `$request->validated()`, `preventSilentlyDiscardingAttributes()`, `when()`, `paginate()->withQueryString()`, `Paginator::useBootstrapFive()`. |
| **Modul IV** | RESTful API & Konsumsi API | Endpoint `/api/v1/` (login, me, logout, program-studi, mahasiswa, profil publik, dan CRUD sertifikat Sanctum), `ForceJsonResponse`, API Resource (`JsonResource`, `whenLoaded()`, `whenCounted()`), serta klien pencarian live berbasis `fetch()` + `async/await` + `esc()`. |
| **Modul V** | Autentikasi & RBAC | Autentikasi session internal kampus (Login, Logout, Ubah Kata Sandi mandiri — tanpa registrasi publik, akun dikelola BAAK) berstandar Laravel Breeze dengan rate limiter, middleware `auth`/`guest`, serta RBAC Spatie (`admin`, `dosen`, `mahasiswa`) dan direktif `@role`/`@can`. |
| **Modul VI** | Keamanan Web & Otorisasi | Anti-XSS (`{{ }}`, `url:http,https`, `esc()`), Anti-SQLi (Eloquent binding & whitelist `orderBy`), Anti-CSRF (`@csrf`, `PreventRequestForgery`), Anti-IDOR (5 Policy: `SertifikatPolicy`, `PortofolioPolicy`, `KeahlianPolicy`, `PengalamanPolicy`, `MahasiswaPolicy`), Anti-BFLA (`Gate` + `role:` + `can:`), dan konfigurasi aman. |
| **Modul VII** | SPA, CI/CD, & Deployment | Kesiapan produksi (`APP_ENV=production`, `APP_DEBUG=false`, `npm run build`), `vercel.json` (`vercel-php@0.9.0`), `api/index.php`, `.vercelignore`, dan dukungan penuh Supabase PostgreSQL (`PDO::ATTR_EMULATE_PREPARES => true`, `ilike`, `SESSION_DRIVER=database`) + **Supabase Storage** untuk file permanen di Vercel. |

### Fitur Tambahan di Luar Modul I–VII (`[Tambahan di Luar Modul]`)
- **Upload & Penyimpanan File Sertifikat/Thumbnail/Foto Profil:** Validasi ketat MIME (`mimes:pdf,jpg,jpeg,png`, maks 4 MB agar aman di bawah batas 4.5 MB Vercel), nama berkas acak kriptografis, penyimpanan otomatis lokal (`Storage::disk('public')`) atau permanen ke **Supabase Storage** di produksi Vercel melalui `MediaStorageService`, serta penyajian aman `/media/{path}` dengan proteksi path traversal & `X-Content-Type-Options: nosniff`.
- **Animasi Interaktif Terukur & Sistem Desain Anti-AI-Slop:** Sidebar lipat (*collapsible*), latar kanvas geometris interaktif, *cursor spotlight*, koreografi **GSAP + ScrollTrigger**, mikro-interaksi pegas **Motion**, guliran halus **Lenis**, pop-up modal konfirmasi sukses & hapus kustom, lonceng & angka notifikasi dinamis per peran, serta kepatuhan `prefers-reduced-motion`.
- **Verifikasi Keaslian Sertifikat Publik (`/cek-sertifikat`), Cetak PDF (`@media print`), & Ekspor CSV Admin:** Cek nomor sertifikat resmi tanpa login, indikator masa berlaku (`Aktif`/`Kedaluwarsa`), cetak laporan progres bimbingan Dosen & profil portofolio Mahasiswa, serta ekspor rekap CSV BAAK.
- **Catatan & Rekomendasi Pembimbing (`catatan_pembimbings`) dengan Status Terbaca (`dibaca_pada`):** Dosen memantau keterbacaan catatan yang dikirim kepada mahasiswa perwalian, disertai fitur Ubah Kata Sandi mandiri dan akses tertutup kampus tanpa registrasi publik.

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

## Akun Uji Bawaan (Seeder — Hanya untuk Lokal)

| Peran | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin Kampus** | `admin@itb-bangkalan.ac.id` | `password` | Kelola master data & verifikasi sertifikat |
| **Dosen Pembimbing A** | `dosen.a@itb-bangkalan.ac.id` | `password` | Pembimbing Mahasiswa A (uji IDOR dosen) |
| **Dosen Pembimbing B** | `dosen.b@itb-bangkalan.ac.id` | `password` | Pembimbing Mahasiswa B (uji IDOR dosen) |
| **Mahasiswa A (Fahrul Rhezi)** | `fahrul.rhezi@student.itb-bangkalan.ac.id` | `password` | NIM `250411100101` (Angkatan 2025, Dosen A) |
| **Mahasiswa B (Rahmad Bagus Setyawan)** | `rahmad.bagus@student.itb-bangkalan.ac.id` | `password` | NIM `250411100102` (Angkatan 2025, Dosen B) |
| **Risma Putri Murdiono** | `risma.putri@student.itb-bangkalan.ac.id` | `password` | NIM `250411100103` (Angkatan 2025, Dosen A) |
| **Muhammad Faisal Arifin** | `faisal.arifin@student.itb-bangkalan.ac.id` | `password` | NIM `250411100104` (Angkatan 2025, Dosen B) |
| **Mustofa** | `mustofa@student.itb-bangkalan.ac.id` | `password` | NIM `250411100105` (Angkatan 2025, Dosen A) |
| **Muhammad Maulana Ramadhan** | `maulana.ramadhan@student.itb-bangkalan.ac.id` | `password` | NIM `250411100106` (Angkatan 2025, Dosen B) |
| **Wildan Firdaus** | `wildan.firdaus@student.itb-bangkalan.ac.id` | `password` | NIM `250411100107` (Angkatan 2025, Dosen A) |
| **Miftahul Ulum** | `miftahul.ulum@student.itb-bangkalan.ac.id` | `password` | NIM `250411100108` (Angkatan 2025, Dosen B) |
| **Akbar Imam Maulana** | `akbar.imam@student.itb-bangkalan.ac.id` | `password` | NIM `250411100109` (Angkatan 2025, Dosen A) |

---

## Pengujian Otomatis

```bash
php artisan test
```
