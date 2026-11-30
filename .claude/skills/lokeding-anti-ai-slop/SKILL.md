---
name: lokeding-anti-ai-slop-laravel
description: Skill pengembangan UI/UX Anti-AI-Slop (diadaptasi dari GitHub Krirox/anti-ai-slop-skills) yang dipadukan dengan standar arsitektur Laravel 13, kepatuhan 7 Modul Perkuliahan, dan keamanan OWASP untuk proyek LokEding — Institut Teknologi Bangkalan (ITB).
---

# LokEding — Anti-AI-Slop & Laravel 13 Craft Skill

Skill ini menggabungkan kerangka kerja **Anti-AI-Slop UI/UX** dari repositori GitHub [Krirox/anti-ai-slop-skills](https://github.com/Krirox/anti-ai-slop-skills) dengan aturan teknis **7 Modul Pemrograman Berbasis Web Lanjut (Laravel 13)** untuk proyek **LokEding — Sistem Manajemen Sertifikat & Portofolio Mahasiswa Institut Teknologi Bangkalan (ITB)**.

---

## 1. Kerangka Anti-AI-Slop (Adaptasi `Krirox/anti-ai-slop-skills`)

AI slop pada antarmuka web muncul akibat *distributional convergence* — kecenderungan model meruntuhkan desain ke rata-rata statistik SaaS generik (gradien ungu, kartu `rounded-2xl` seragam, grid tiga fitur klise, dan copywriting penuh buzzword).

### 4 Akar Masalah Slop yang Wajib Dieliminasi
Setiap keputusan desain dan kode frontend pada **LokEding** harus mengatasi keempat akar masalah ini:
1. **No hierarchy** — Semua elemen punya bobot visual sama sehingga mata pengguna tidak tertuntun.
2. **No specificity** — Teks generik, visual generik, tanpa angka nyata atau nama entitas kampus ITB yang konkret.
3. **No restraint** — Menumpuk gradien + glassmorphism + neon + emoji + animasi berlebihan dalam satu layar.
4. **No opinion** — Desain terasa cocok untuk perusahaan mana saja tanpa karakter kampus teknik **Institut Teknologi Bangkalan**.

### Rubrik Penilaian Slop (10 Dimensi — Skor Maksimal 30)
Sebelum menyelesaikan halaman Blade, komponen, atau dashboard apa pun, nilai output pada 10 dimensi berikut (`0 = bersih`, `3 = slop murni`). **Target wajib LokEding: skor total 0–7 (Strong).**

| # | Dimensi | Yang Harus Dihindari (Slop = 3) | Standar Wajib LokEding (Bersih = 0) |
| :--- | :--- | :--- | :--- |
| 1 | **Visual signature** | Gradien ungu/neon, glassmorphism berlebihan, palet default template | Palet kustom kampus ITB (`#0B1326`, `#2B4963`, `#5B93A4`, `#D0EBE2`) berbasis CSS variables solid & kontras tinggi |
| 2 | **Typography** | Satu font datar, tanpa hierarki ukuran/bobot, tembok teks panjang | Pairing tegas: `Plus Jakarta Sans` + `JetBrains Mono` untuk NIM/kode/angka (`tabular-nums`) |
| 3 | **Hero pattern** | Headline rata tengah, 2 tombol generik, subjudul kabur | Header fungsional langsung ke pencarian mahasiswa ITB & ringkasan terverifikasi |
| 4 | **Feature blocks** | Grid 3 kartu paralel dengan judul klise & ikon emoji | Tata letak kontekstual (direktori, tabel verifikasi, grid sertifikat, profil 2 kolom) dengan Bootstrap Icons |
| 5 | **Copy register** | Buzzword AI (*"Seamlessly"*, *"Unleash"*, *"Transform your workflow"*, *"Revolusioner"*) | Bahasa Indonesia akademik yang lugas, konkret, dan menyebut entitas ITB nyata |
| 6 | **Structural skeleton** | Anatomi landing page SaaS generik dalam urutan bawaan | Struktur berbasis tugas 4 aktor (Admin, Dosen, Mahasiswa, Pengunjung) |
| 7 | **Social proof** | Testimoni palsu & logo placeholder generik | Statistik terverifikasi dari database (jumlah sertifikat disetujui, prodi, karya) |
| 8 | **State coverage** | Hanya *happy path* dan spinner generik | Wajib tersedia **empty state, loading state, error state, edge state, dan zero state** |
| 9 | **Specificity** | Bisa ditempelkan ke industri mana saja tanpa diubah | Spesifik untuk NIM, Prodi, Dosen Pembimbing, dan alur verifikasi BAAK ITB |
| 10 | **Aesthetic commitment** | Campuran tren acak tanpa arah jelas | Komitmen penuh pada arah **Editorial / Swiss Academic** yang bersih dan terstruktur |

---

## 2. Sistem Desain & Token Warna Kustom LokEding (ITB)

Seluruh warna didefinisikan sebagai CSS Custom Properties di `resources/css/app.css` mengikuti palet kustom proyek:

```css
:root {
  /* Palet Utama Kustom LokEding ITB */
  --itb-midnight: #0B1326;    /* Deep Midnight Navy — header, sidebar gelap, teks paling tegas */
  --itb-slate: #2B4963;       /* Academic Slate Navy — tombol primer, heading aksen, struktur utama */
  --itb-cerulean: #5B93A4;    /* Coastal Cerulean Teal — aksen interaktif, border aktif, indikator fokus */
  --itb-mint: #D0EBE2;        /* Soft Mint Aqua — tint permukaan terverifikasi, badge halus, sorotan */

  /* Permukaan Editorial & Kontras Tinggi */
  --bg-canvas: #F4F8F7;       /* Kanvas terang bernuansa dingin-kertas agar kontras tetap tinggi */
  --bg-surface: #FFFFFF;      /* Kartu & panel konten */
  --bg-subtle: #EBF4F1;       /* Hover baris, pill netral, banner ringan */
  --border-subtle: #D5E2E0;   /* Garis batas 1px tipis */
  --text-primary: #0B1326;    /* Teks utama (kontras > 14:1) */
  --text-secondary: #435768;  /* Subjudul & metadata (kontras > 7:1) */

  /* Semantik Verifikasi */
  --status-approved: #15803D;
  --status-pending: #B45309;
  --status-rejected: #B91C1C;
}
```

### Aturan Tata Letak & Animasi Halus `[Tambahan di Luar Modul]`
- **Halaman Profil Publik (`/m/{nim}` & `/profil/{slug}`):** Header dua lapis dengan banner drafting geometris tenang (`#0B1326` + `#2B4963` + garis `#5B93A4`), avatar bulat berbingkai putih, nama, NIM, prodi, angkatan, headline, tombol *Salin Tautan Profil*. Konten desktop 2 kolom (8/12 & 4/12) dan 1 kolom di mobile.
- **Navigasi Dashboard:** Sidebar kiri tetap (`256px`) di desktop dengan warna `#0B1326` dan aksen aktif `#5B93A4` / `#D0EBE2`, berubah menjadi offcanvas drawer di `< 992px`, menu dinamis berbasis `@role` dan `@can`.
- **Animasi Interaktif Terukur:** Staggered entrance reveal (`IntersectionObserver`), count-up angka `tabular-nums`, hover micro-lift (`180ms–240ms cubic-bezier(0.22, 1, 0.36, 1)`), SVG progress ring animasi, skeleton loading shimmer untuk pencarian API, modal pratinjau sertifikat, toast notifikasi, dan kepatuhan penuh `@media (prefers-reduced-motion: reduce)`.

---

## 3. Kepatuhan Arsitektur Laravel 13 & 7 Modul

- **Modul I:** Routing & named route, middleware di `bootstrap/app.php` (bukan `Kernel.php`), PHP Attribute `#[Middleware]`, Blade layout (`@extends`, `@section`, `@yield`, `@include`), Blade Component (`<x-stat-card>`, `<x-status-badge>`, `<x-empty-state>`), Vite (`@vite`).
- **Modul II:** Migration berurutan induk → anak, `$fillable`, `$casts`, Factory + State, Seeder realistis ITB, Local Query Scope, relasi Eloquent, Eager Loading (`with()`, `withCount()`, `Model::preventLazyLoading()`).
- **Modul III:** Resource Controller (7 method), Route Model Binding, Post-Redirect-Get, `_form.blade.php`, Form Request (`Store...Request`, `Update...Request`), `$request->validated()`, `Model::preventSilentlyDiscardingAttributes()`, filter `when()`, `paginate()->withQueryString()`, `Paginator::useBootstrapFive()`.
- **Modul IV:** Laravel Sanctum (`HasApiTokens`), `/api/v1`, `ForceJsonResponse`, `Route::apiResource`, `JsonResource` (`whenLoaded()`, `whenCounted()`), klien `fetch()` + `async/await` + `esc()`.
- **Modul V:** Autentikasi Laravel Breeze (Blade), middleware `auth`/`guest`, RBAC `spatie/laravel-permission` (`admin`, `dosen`, `mahasiswa`), `@role`, `@can`.
- **Modul VI:** Pertahanan OWASP Top 10 — XSS (`{{ }}`, `url:http,https`, `esc()`), SQLi (binding & whitelist kolom `orderBy`), CSRF (`@csrf`, `PreventRequestForgery`), IDOR (`SertifikatPolicy`, `PortofolioPolicy`, `KeahlianPolicy`, `PengalamanPolicy`, `MahasiswaPolicy`), BFLA (`Gate` + `role:` + `can:`), Upload Security (`mimes:pdf,jpg,jpeg,png`, `max:4096`, nama acak `Storage`).
- **Modul VII:** Kesiapan produksi (`APP_ENV=production`, `APP_DEBUG=false`, `npm run build`), `vercel.json` (`vercel-php@0.9.0`), `api/index.php`, Supabase PostgreSQL (`PDO::ATTR_EMULATE_PREPARES => true`, `SESSION_DRIVER=database`).
