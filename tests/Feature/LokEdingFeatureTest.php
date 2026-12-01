<?php

namespace Tests\Feature;

use App\Models\CatatanPembimbing;
use App\Models\Kategori;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\Sertifikat;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LokEdingFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_data_dummy_mahasiswa_36_orang_dengan_format_email_nim_campus_seragam(): void
    {
        $namaWajib2025 = [
            'Fahrul Rhezi',
            'Rahmad Bagus Setyawan',
            'Risma Putri Murdiono',
            'Muhammad Faisal Arifin',
            'Mustofa',
            'Muhammad Maulana Ramadhan',
            'Wildan Firdaus',
            'Miftahul Ulum',
            'Akbar Imam Maulana',
        ];

        $mahasiswas = Mahasiswa::with('user')->get();
        $this->assertCount(36, $mahasiswas);

        foreach ($mahasiswas as $mhs) {
            $this->assertSame(
                strtolower($mhs->nim).'@campus.itb.ac.id',
                $mhs->user->email,
                "Email mahasiswa {$mhs->nim} wajib mengikuti format NIM@campus.itb.ac.id"
            );
            $this->assertTrue(Hash::check('password', $mhs->user->password));
        }

        foreach ($namaWajib2025 as $nama) {
            $mhs = $mahasiswas->first(fn (Mahasiswa $m) => $m->user->name === $nama);
            $this->assertNotNull($mhs, "Mahasiswa {$nama} harus ada di database.");
            $this->assertStringStartsWith('25', $mhs->nim);
            $this->assertSame(2025, $mhs->angkatan);
        }

        // Pastikan tersedia multi-angkatan (2022–2025)
        $angkatans = $mahasiswas->pluck('angkatan')->unique()->sort()->values()->all();
        $this->assertSame([2022, 2023, 2024, 2025], $angkatans);
    }

    public function test_branding_navbar_institut_teknologi_bangkalan_dan_halaman_publik(): void
    {
        $home = $this->get(route('home'))->assertOk();
        $home->assertSee('Institut Teknologi Bangkalan');
        $home->assertDontSee('ITB · BANGKALAN');
        $home->assertDontSee('ITB BANGKALAN · LIVE');
        $home->assertDontSee('ITB-Bangkalan');
        $home->assertSee('Untuk Siapa LokEding Dibuat?');
        $home->assertDontSee('REST API v1');
        $home->assertDontSee('Daftar Mahasiswa');

        // Rute register publik sudah dinonaktifkan (sistem internal kampus)
        $this->get('/register')->assertNotFound();
        $this->post('/register', [])->assertNotFound();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Institut Teknologi Bangkalan')
            ->assertSee('Email Kampus / NIM / NIDN')
            ->assertDontSee('Akun Uji Lokal');

        // Direktori + filter angkatan
        $this->get(route('direktori.index'))->assertOk()->assertSee('Fahrul Rhezi');
        $this->get(route('direktori.index', ['angkatan' => 2022]))
            ->assertOk()
            ->assertSee('· 2022')
            ->assertDontSee('Fahrul Rhezi');

        // Cek Keaslian Sertifikat Publik hanya menampilkan yang DISETUJUI + QR Code SVG
        $this->get(route('cek.sertifikat', ['nomor' => 'BNSP-JWD-2025-00841']))
            ->assertOk()
            ->assertSee('Sertifikat Sah')
            ->assertSee('Fahrul Rhezi')
            ->assertSee('data:image/svg+xml;base64,', false);

        // Sertifikat berstatus menunggu/ditolak tidak boleh bocor di cek keaslian publik
        $this->get(route('cek.sertifikat', ['nomor' => 'PDN-MSIB-2026-119']))
            ->assertOk()
            ->assertSee('Nomor Sertifikat Tidak Ditemukan');

        $fahrul = Mahasiswa::where('nim', '250411100101')->firstOrFail();

        $res = $this->get(route('profil.publik.nim', $fahrul->nim));
        $res->assertOk();
        $res->assertSee('Junior Web Developer');
        $res->assertSee('Salin Link');
        $res->assertSee('og:title', false);
        $res->assertDontSee('Cetak CV / PDF');
        $res->assertDontSee('Penyelesaian Magang MSIB');
        $res->assertDontSee('Workshop Keamanan Aplikasi Web OWASP Top 10');

        $this->get(route('profil.publik.slug', $fahrul->slug))->assertOk()->assertSee($fahrul->nim);
    }

    public function test_cetak_pdf_hanya_dapat_diakses_pemilik_akun_yang_login(): void
    {
        $fahrulUser = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $mahasiswaLain = User::where('email', '250411100102@campus.itb.ac.id')->firstOrFail();
        $admin = User::where('email', 'admin@campus.itb.ac.id')->firstOrFail();
        $dosenA = User::where('email', 'dosen.a@campus.itb.ac.id')->firstOrFail();

        // Guest tidak melihat tombol cetak & ditolak ke login saat akses rute cetak
        $this->get(route('profil.publik.nim', '250411100101'))
            ->assertOk()
            ->assertDontSee('Cetak CV / PDF')
            ->assertSee('lok-print-owner-only', false);

        $this->get(route('mahasiswa.profil.cetak'))->assertRedirect(route('login'));

        // Mahasiswa lain yang login TIDAK melihat tombol cetak pada header profil Fahrul & blok cetak aktif
        $this->actingAs($mahasiswaLain)
            ->get(route('profil.publik.nim', '250411100101'))
            ->assertOk()
            ->assertSee('lok-print-owner-only', false)
            ->assertDontSee('<a href="'.route('mahasiswa.profil.cetak').'" class="btn btn-mint btn-sm">', false);

        // Admin & Dosen juga tidak bisa mengakses rute cetak pribadi mahasiswa (403)
        $this->actingAs($admin)->get(route('mahasiswa.profil.cetak'))->assertForbidden();
        $this->actingAs($dosenA)->get(route('mahasiswa.profil.cetak'))->assertForbidden();

        // Hanya pemilik akun (Fahrul) yang melihat tombol cetak di profilnya & bisa membuka halaman cetak CV PDF
        $this->actingAs($fahrulUser)
            ->get(route('profil.publik.nim', '250411100101'))
            ->assertOk()
            ->assertSee('<a href="'.route('mahasiswa.profil.cetak').'" class="btn btn-mint btn-sm">', false)
            ->assertDontSee('lok-print-owner-only', false);

        $this->actingAs($fahrulUser)
            ->get(route('mahasiswa.profil.cetak'))
            ->assertOk()
            ->assertSee('Fahrul Rhezi')
            ->assertSee('Institut Teknologi Bangkalan')
            ->assertSee('Junior Web Developer')
            ->assertSee('data:image/svg+xml;base64,', false)
            ->assertDontSee('Penyelesaian Magang MSIB');
    }

    public function test_notifikasi_angka_sidebar_hanya_muncul_saat_ada_permintaan_dan_hilang_jika_nol(): void
    {
        $admin = User::where('email', 'admin@campus.itb.ac.id')->firstOrFail();
        $dosenA = User::where('email', 'dosen.a@campus.itb.ac.id')->firstOrFail();
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();

        $this->get(route('home'))->assertOk()->assertDontSee('lok-nav-badge', false);

        $jumlahMenunggu = Sertifikat::menunggu()->count();
        $this->assertGreaterThan(0, $jumlahMenunggu);
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('lok-nav-badge is-alert', false)
            ->assertSee('lok-topbar-notif-dot', false);

        // Setelah seluruh sertifikat menunggu disetujui, badge notifikasi Admin HILANG bersih
        Sertifikat::menunggu()->update(['status_verifikasi' => Sertifikat::STATUS_DISETUJUI]);
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('lok-nav-badge', false)
            ->assertDontSee('lok-topbar-notif-dot', false);

        // Dosen A melihat badge alert karena mahasiswa bimbingannya masih punya sertifikat ditolak
        $this->actingAs($dosenA)->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('lok-nav-badge is-alert', false);

        // Tambahkan 5 catatan belum dibaca ekstra (total > 4) untuk memverifikasi bug read-all teratasi
        $dosenModel = $dosenA->dosen;
        for ($i = 1; $i <= 5; $i++) {
            CatatanPembimbing::forceCreate([
                'dosen_id' => $dosenModel->id,
                'mahasiswa_id' => $mhsA->mahasiswa->id,
                'kategori_catatan' => 'Evaluasi',
                'isi_catatan' => "Catatan evaluasi uji ke-{$i} untuk memastikan semua catatan ditandai terbaca.",
                'dibaca_pada' => null,
            ]);
        }

        // Mahasiswa A memiliki catatan belum dibaca -> muncul lalu SEMUA hilang setelah membuka Dashboard
        $this->actingAs($mhsA)->get(route('mahasiswa.sertifikat.index'))
            ->assertOk()
            ->assertSee('lok-nav-badge is-info', false)
            ->assertSee('lok-nav-badge is-alert', false);

        $this->actingAs($mhsA)->get(route('mahasiswa.dashboard'))->assertOk();
        $this->assertSame(0, $mhsA->mahasiswa->catatanPembimbings()->whereNull('dibaca_pada')->count());

        $this->actingAs($mhsA)->get(route('mahasiswa.portofolio.index'))
            ->assertOk()
            ->assertDontSee('lok-nav-badge is-info', false);
    }

    public function test_login_via_email_nim_nidn_dan_ubah_kata_sandi_mencabut_token(): void
    {
        // Login dengan Email (Admin)
        $this->post(route('login'), [
            'email' => 'admin@campus.itb.ac.id',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->post(route('logout'))->assertRedirect(route('home'));

        // Login dengan NIM (Mahasiswa)
        $this->post(route('login'), [
            'email' => '250411100101',
            'password' => 'password',
        ])->assertRedirect(route('mahasiswa.dashboard'));
        $this->post(route('logout'))->assertRedirect(route('home'));

        // Login dengan NIDN (Dosen)
        $this->post(route('login'), [
            'email' => '0714088501',
            'password' => 'password',
        ])->assertRedirect(route('dosen.dashboard'));
        $this->post(route('logout'))->assertRedirect(route('home'));

        $mhsUser = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $mhsUser->createToken('sesi-api-lama');
        $this->assertSame(1, $mhsUser->tokens()->count());

        // Gagal jika kata sandi saat ini salah
        $this->actingAs($mhsUser)->put(route('akun.password.update'), [
            'current_password' => 'salah-banget',
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ])->assertSessionHasErrors('current_password');

        // Gagal jika kata sandi baru sama persis dengan kata sandi lama
        $this->actingAs($mhsUser)->put(route('akun.password.update'), [
            'current_password' => 'password',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');

        // Berhasil ubah kata sandi & mencabut token Sanctum aktif
        $this->actingAs($mhsUser)->put(route('akun.password.update'), [
            'current_password' => 'password',
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ])->assertRedirect(route('akun.password.edit'))
            ->assertSessionHas('popup_title', 'Kata Sandi Diperbarui');

        $this->assertTrue(Hash::check('sandibaru123', $mhsUser->fresh()->password));
        $this->assertSame(0, $mhsUser->fresh()->tokens()->count());
    }

    public function test_edit_profil_mahasiswa_sosmed_dinamis_no_hp_privasi_foto_dan_kunci_prodi(): void
    {
        Storage::fake('public');

        $mhsUser = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $mhs = $mhsUser->mahasiswa;
        $prodiAwal = $mhs->program_studi_id;
        $angkatanAwal = $mhs->angkatan;
        $prodiLain = ProgramStudi::where('id', '!=', $prodiAwal)->firstOrFail();

        $foto = UploadedFile::fake()->create('avatar.png', 150, 'image/png');

        // Simpan foto, no_hp (tampilkan_no_hp = 0), sosmed dinamis, serta coba ubah prodi/angkatan (harus diabaikan)
        $this->actingAs($mhsUser)->put(route('mahasiswa.profil.update'), [
            'name' => 'Fahrul Rhezi',
            'slug' => $mhs->slug,
            'program_studi_id' => $prodiLain->id,
            'angkatan' => 2020,
            'headline' => 'Fullstack Engineer · Institut Teknologi Bangkalan',
            'bio' => 'Membangun aplikasi web terukur.',
            'no_hp' => '081234567890',
            'tampilkan_no_hp' => '0',
            'tautan_github' => 'https://github.com/fahrulrhezi-itb',
            'tautan_linkedin' => 'https://linkedin.com/in/fahrulrhezi-itb',
            'tautan_website' => 'https://fahrulrhezi.my.id',
            'sosial_media' => [
                ['platform' => 'instagram', 'label' => '@fahrul.dev', 'url' => 'https://instagram.com/fahrul.dev'],
                ['platform' => 'youtube', 'label' => 'Fahrul Tech', 'url' => 'https://youtube.com/@fahrultech'],
            ],
            'foto_profil' => $foto,
        ])->assertRedirect(route('mahasiswa.profil.edit'))
            ->assertSessionHas('popup_title', 'Profil Akademik Diperbarui');

        $mhs->refresh();
        $this->assertSame($prodiAwal, $mhs->program_studi_id);
        $this->assertSame($angkatanAwal, $mhs->angkatan);
        $this->assertSame('081234567890', $mhs->no_hp);
        $this->assertFalse($mhs->tampilkan_no_hp);
        $this->assertNotNull($mhs->foto_profil);
        $this->assertCount(2, $mhs->sosial_media);

        // Saat tampilkan_no_hp = false, nomor telepon TIDAK tampil di publik maupun API
        $this->get(route('profil.publik.nim', $mhs->nim))
            ->assertOk()
            ->assertSee('@fahrul.dev')
            ->assertSee('Fahrul Tech')
            ->assertDontSee('wa.me/6281234567890');

        $this->getJson('/api/v1/mahasiswa/'.$mhs->nim)
            ->assertOk()
            ->assertJsonPath('data.no_hp', null)
            ->assertJsonCount(5, 'data.sosial_media')
            ->assertJsonFragment(['platform' => 'instagram', 'label' => '@fahrul.dev'])
            ->assertJsonFragment(['platform' => 'youtube', 'label' => 'Fahrul Tech']);

        // Aktifkan tampilkan_no_hp = 1 dan hapus foto profil
        $this->actingAs($mhsUser)->put(route('mahasiswa.profil.update'), [
            'name' => 'Fahrul Rhezi',
            'slug' => $mhs->slug,
            'headline' => 'Fullstack Engineer · Institut Teknologi Bangkalan',
            'bio' => 'Membangun aplikasi web terukur.',
            'no_hp' => '081234567890',
            'tampilkan_no_hp' => '1',
            'hapus_foto' => '1',
            'sosial_media' => [
                ['platform' => 'instagram', 'label' => '@fahrul.dev', 'url' => 'https://instagram.com/fahrul.dev'],
            ],
        ])->assertRedirect(route('mahasiswa.profil.edit'));

        $mhs->refresh();
        $this->assertTrue($mhs->tampilkan_no_hp);
        $this->assertNull($mhs->foto_profil);

        $this->get(route('profil.publik.nim', $mhs->nim))
            ->assertOk()
            ->assertSee('wa.me/6281234567890');

        $this->getJson('/api/v1/mahasiswa/'.$mhs->nim)
            ->assertOk()
            ->assertJsonPath('data.no_hp', '081234567890');

        // Tolak link beda platform & domain spoofing (Instagram diisi YouTube / fakeinstagram.com, GitHub diisi GitLab, LinkedIn diisi TikTok)
        $this->actingAs($mhsUser)->put(route('mahasiswa.profil.update'), [
            'name' => 'Fahrul Rhezi',
            'slug' => $mhs->slug,
            'tautan_github' => 'https://gitlab.com/fahrul',
            'tautan_linkedin' => 'https://tiktok.com/@fahrul',
            'sosial_media' => [
                ['platform' => 'instagram', 'label' => 'IG Salah', 'url' => 'https://youtube.com/@fahrul'],
                ['platform' => 'instagram', 'label' => 'Spoofing', 'url' => 'https://fakeinstagram.com/fahrul'],
                ['platform' => 'tiktok', 'label' => 'TikTok Salah', 'url' => 'https://instagram.com/fahrul'],
            ],
        ])->assertSessionHasErrors([
            'tautan_github',
            'tautan_linkedin',
            'sosial_media.0.url',
            'sosial_media.1.url',
            'sosial_media.2.url',
        ]);

        // Terima subdomain/alias resmi per platform dan URL bebas khusus pilihan 'lainnya'
        $this->actingAs($mhsUser)->put(route('mahasiswa.profil.update'), [
            'name' => 'Fahrul Rhezi',
            'slug' => $mhs->slug,
            'tautan_github' => 'https://www.github.com/fahrulrhezi-itb',
            'tautan_linkedin' => 'https://www.linkedin.com/in/fahrul-rhezi',
            'sosial_media' => [
                ['platform' => 'instagram', 'label' => 'IG Resmi', 'url' => 'https://www.instagram.com/fahrul.dev'],
                ['platform' => 'youtube', 'label' => 'YT Short', 'url' => 'https://youtu.be/dQw4w9WgXcQ'],
                ['platform' => 'x', 'label' => 'Twitter Lama', 'url' => 'https://twitter.com/fahrul_dev'],
                ['platform' => 'medium', 'label' => 'Subdomain Medium', 'url' => 'https://fahrul.medium.com/laravel'],
                ['platform' => 'lainnya', 'label' => 'Blog Bebas', 'url' => 'https://catatan.fahrul.my.id'],
            ],
        ])->assertRedirect(route('mahasiswa.profil.edit'))
            ->assertSessionHasNoErrors();
    }

    public function test_crud_mahasiswa_popup_dan_reset_status_jika_sertifikat_disetujui_diedit(): void
    {
        Storage::fake('public');

        $mhsUser = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $pdf = UploadedFile::fake()->create('sertifikat-baru.pdf', 250, 'application/pdf');
        $this->actingAs($mhsUser)->post(route('mahasiswa.sertifikat.store'), [
            'kategori_id' => $kategori->id,
            'judul' => 'Juara 1 Kompetisi Web Nasional ITB',
            'penyelenggara' => 'Institut Teknologi Bangkalan',
            'nomor_sertifikat' => 'ITB-TEST-2026-9999',
            'tanggal_terbit' => '2026-10-01',
            'file_sertifikat' => $pdf,
            'tautan_kredensial' => 'https://kredensial.campus.itb.ac.id/9999',
        ])->assertRedirect(route('mahasiswa.sertifikat.index'))
            ->assertSessionHas('popup_title', 'Sertifikat Berhasil Diunggah');

        // Celah integritas: mengubah judul sertifikat yang SUDAH disetujui wajib mengembalikan status ke menunggu
        $sertifikatSah = Sertifikat::disetujui()->where('mahasiswa_id', $mhsUser->mahasiswa->id)->firstOrFail();
        $this->actingAs($mhsUser)->put(route('mahasiswa.sertifikat.update', $sertifikatSah), [
            'kategori_id' => $sertifikatSah->kategori_id,
            'judul' => 'Judul Diubah Setelah Disetujui',
            'penyelenggara' => $sertifikatSah->penyelenggara,
            'nomor_sertifikat' => $sertifikatSah->nomor_sertifikat,
            'tanggal_terbit' => $sertifikatSah->tanggal_terbit->format('Y-m-d'),
        ])->assertRedirect(route('mahasiswa.sertifikat.show', $sertifikatSah));

        $this->assertSame(Sertifikat::STATUS_MENUNGGU, $sertifikatSah->fresh()->status_verifikasi);

        // Portofolio dengan thumbnail lalu hapus thumbnail
        $thumb = UploadedFile::fake()->create('thumb.png', 100, 'image/png');
        $this->actingAs($mhsUser)->post(route('mahasiswa.portofolio.store'), [
            'judul' => 'Portal Beasiswa ITB',
            'deskripsi' => 'Aplikasi seleksi berkas beasiswa mahasiswa Institut Teknologi Bangkalan.',
            'teknologi' => 'Laravel 13, MySQL, Bootstrap 5',
            'tautan_demo' => 'https://beasiswa.campus.itb.ac.id',
            'tautan_repo' => 'https://github.com/fahrulrhezi-itb/beasiswa-itb',
            'tahun' => 2026,
            'thumbnail_file' => $thumb,
        ])->assertRedirect(route('mahasiswa.portofolio.index'))
            ->assertSessionHas('popup_title', 'Portofolio Ditambahkan');

        $portoBaru = $mhsUser->mahasiswa->portofolios()->where('judul', 'Portal Beasiswa ITB')->firstOrFail();
        $this->assertNotNull($portoBaru->thumbnail);

        $this->actingAs($mhsUser)->put(route('mahasiswa.portofolio.update', $portoBaru), [
            'judul' => 'Portal Beasiswa ITB v2',
            'deskripsi' => 'Aplikasi seleksi berkas beasiswa mahasiswa Institut Teknologi Bangkalan.',
            'teknologi' => 'Laravel 13, MySQL, Bootstrap 5',
            'tahun' => 2026,
            'hapus_thumbnail' => '1',
        ])->assertRedirect(route('mahasiswa.portofolio.index'))
            ->assertSessionHas('popup_title', 'Portofolio Diperbarui');

        $this->assertNull($portoBaru->fresh()->thumbnail);

        // Keahlian & pengalaman
        $this->actingAs($mhsUser)->post(route('mahasiswa.keahlian.store'), [
            'nama_keahlian' => 'PostgreSQL Supabase',
            'tingkat' => 'Menengah',
        ])->assertRedirect(route('mahasiswa.keahlian.index'));

        $this->actingAs($mhsUser)->post(route('mahasiswa.pengalaman.store'), [
            'judul_posisi' => 'Ketua Divisi Teknologi',
            'organisasi' => 'BEM Institut Teknologi Bangkalan',
            'jenis' => 'Organisasi',
            'tanggal_mulai' => '2026-01-10',
            'deskripsi' => 'Mengelola portal informasi kemahasiswaan kampus.',
        ])->assertRedirect(route('mahasiswa.pengalaman.index'));
    }

    public function test_admin_verifikasi_riwayat_profil_ekspor_csv_dan_role_dosen_lengkap(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@campus.itb.ac.id')->firstOrFail();
        $dosenA = User::where('email', 'dosen.a@campus.itb.ac.id')->firstOrFail();
        $dosenB = User::where('email', 'dosen.b@campus.itb.ac.id')->firstOrFail();
        $fahrul = Mahasiswa::where('nim', '250411100101')->firstOrFail();
        $sertifikatMenunggu = Sertifikat::menunggu()->where('mahasiswa_id', $fahrul->id)->firstOrFail();

        // Admin dashboard menampilkan nomor sertifikat di antrean & bisa ekspor CSV lengkap dengan kolom Catatan Verifikasi
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($sertifikatMenunggu->nomor_sertifikat);

        $csvRes = $this->actingAs($admin)->get(route('admin.verifikasi.ekspor'));
        $csvRes->assertOk();
        $csvContent = $csvRes->streamedContent();
        $this->assertStringContainsString('Catatan Verifikasi', $csvContent);
        $this->assertStringContainsString('BNSP-JWD-2025-00841', $csvContent);
        $this->assertStringContainsString('Fahrul Rhezi', $csvContent);

        // Pencarian Prodi & filter tanpa_dosen pada Pengguna
        $this->actingAs($admin)->get(route('admin.prodi.index', ['cari' => 'TIF']))
            ->assertOk()
            ->assertSee('Teknik Informatika');

        $this->actingAs($admin)->get(route('admin.pengguna.index', ['tanpa_dosen' => 1]))
            ->assertOk();

        // Edit Profil Admin
        $this->actingAs($admin)->put(route('admin.profil.update'), [
            'name' => 'Admin BAAK Institut Teknologi Bangkalan',
            'email' => 'admin@campus.itb.ac.id',
        ])->assertRedirect(route('admin.profil.edit'))
            ->assertSessionHas('popup_title', 'Profil Admin Diperbarui');

        // Verifikasi sertifikat + lanjut otomatis ke antrean berikutnya
        $nextPending = Sertifikat::menunggu()->where('id', '!=', $sertifikatMenunggu->id)->latest()->first();
        $verifRes = $this->actingAs($admin)->post(route('admin.verifikasi.proses', $sertifikatMenunggu), [
            'status' => 'disetujui',
            'catatan' => 'Valid sesuai surat keterangan MSIB.',
            'lanjut_berikutnya' => '1',
        ]);
        if ($nextPending) {
            $verifRes->assertRedirect(route('admin.verifikasi.show', $nextPending))
                ->assertSessionHas('success');
        } else {
            $verifRes->assertRedirect(route('admin.verifikasi.index', ['status' => 'menunggu']))
                ->assertSessionHas('popup_title', 'Keputusan Verifikasi Tersimpan');
        }

        // Riwayat audit verifikasi menampilkan log terbaru
        $this->actingAs($admin)->get(route('admin.verifikasi.riwayat'))
            ->assertOk()
            ->assertSee('Valid sesuai surat keterangan MSIB.');

        $this->get(route('profil.publik.nim', $fahrul->nim))
            ->assertOk()
            ->assertSee($sertifikatMenunggu->judul);

        // Role Dosen: filter, detail, tambah & edit catatan (beserta guard lintas dosen), riwayat cari, laporan & CSV, foto profil dosen
        $this->actingAs($dosenA)->get(route('dosen.dashboard', ['filter' => 'perhatian']))->assertOk();
        $this->actingAs($dosenA)->get(route('dosen.bimbingan.show', $fahrul))
            ->assertOk()
            ->assertSee($fahrul->user->email);

        $this->actingAs($dosenA)->post(route('dosen.bimbingan.catatan.store', $fahrul), [
            'kategori_catatan' => 'Rekomendasi',
            'isi_catatan' => 'Pertahankan kualitas dokumentasi proyek untuk sidang akhir semester depan.',
        ])->assertRedirect(route('dosen.bimbingan.show', $fahrul))
            ->assertSessionHas('popup_title', 'Catatan Pembimbing Terkirim');

        $catatanBaru = CatatanPembimbing::where('dosen_id', $dosenA->dosen->id)
            ->where('mahasiswa_id', $fahrul->id)
            ->latest('id')
            ->firstOrFail();

        // Dosen B tidak boleh mengubah catatan milik Dosen A (403)
        $this->actingAs($dosenB)->put(route('dosen.bimbingan.catatan.update', $catatanBaru), [
            'kategori_catatan' => 'Evaluasi',
            'isi_catatan' => 'Percobaan ubah lintas dosen pembimbing.',
        ])->assertForbidden();

        // Dosen A mengubah catatannya sendiri
        $this->actingAs($dosenA)->put(route('dosen.bimbingan.catatan.update', $catatanBaru), [
            'kategori_catatan' => 'Apresiasi',
            'isi_catatan' => 'Catatan telah diperbarui: kualitas dokumentasi proyek sangat baik.',
        ])->assertRedirect(route('dosen.bimbingan.show', $fahrul))
            ->assertSessionHas('popup_title', 'Catatan Diperbarui');

        $this->actingAs($dosenA)->get(route('dosen.catatan.index', ['cari' => 'sangat baik']))
            ->assertOk()
            ->assertSee('sangat baik');

        $this->actingAs($dosenA)->get(route('dosen.laporan.index', ['angkatan' => 2025]))
            ->assertOk()
            ->assertSee('Fahrul Rhezi');

        $dosenCsv = $this->actingAs($dosenA)->get(route('dosen.laporan.ekspor', ['angkatan' => 2025]));
        $dosenCsv->assertOk();
        $this->assertStringContainsString('Fahrul Rhezi', $dosenCsv->streamedContent());

        $fotoDosen = UploadedFile::fake()->create('dosen.png', 100, 'image/png');
        $this->actingAs($dosenA)->put(route('dosen.profil.update'), [
            'name' => 'Dr. Hendra Wijaya, M.Kom.',
            'jabatan' => 'Lektor Kepala — Pembimbing Akademik',
            'no_hp' => '081234509999',
            'foto_profil' => $fotoDosen,
        ])->assertRedirect(route('dosen.profil.edit'))
            ->assertSessionHas('popup_title', 'Profil Dosen Diperbarui');

        $this->assertNotNull($dosenA->dosen->fresh()->foto_profil);
    }

    public function test_restful_api_v1_publik_dan_sanctum_terproteksi(): void
    {
        $this->getJson('/api/v1/program-studi')->assertOk()->assertJsonStructure(['data']);
        $this->getJson('/api/v1/mahasiswa')->assertOk()->assertJsonPath('meta.total', 36);
        $this->getJson('/api/v1/mahasiswa?angkatan=2025')->assertOk()->assertJsonFragment(['nim' => '250411100101']);
        $this->getJson('/api/v1/mahasiswa?cari=Fahrul')->assertOk()->assertJsonFragment(['nim' => '250411100101']);
        $this->getJson('/api/v1/mahasiswa/250411100101')->assertOk()->assertJsonPath('data.nim', '250411100101');

        $this->getJson('/api/v1/me')->assertUnauthorized();
        $this->getJson('/api/v1/sertifikat')->assertUnauthorized();

        $login = $this->postJson('/api/v1/login', [
            'email' => '250411100101@campus.itb.ac.id',
            'password' => 'password',
            'device_name' => 'phpunit',
        ]);
        $login->assertOk()->assertJsonStructure(['token', 'user']);
        $token = $login->json('token');

        $headers = ['Authorization' => "Bearer {$token}"];
        $this->withHeaders($headers)->getJson('/api/v1/me')->assertOk();
        $this->withHeaders($headers)->getJson('/api/v1/sertifikat')->assertOk();

        $kategori = Kategori::firstOrFail();
        $created = $this->withHeaders($headers)->postJson('/api/v1/sertifikat', [
            'kategori_id' => $kategori->id,
            'judul' => 'Sertifikat Via API Sanctum',
            'penyelenggara' => 'Institut Teknologi Bangkalan',
            'nomor_sertifikat' => 'API-ITB-2026-0001',
            'tanggal_terbit' => '2026-10-15',
        ]);
        $created->assertCreated()->assertJsonPath('data.status_verifikasi', 'menunggu');

        $certId = $created->json('data.id');
        $this->withHeaders($headers)->putJson("/api/v1/sertifikat/{$certId}", [
            'kategori_id' => $kategori->id,
            'judul' => 'Sertifikat Via API Diperbarui',
            'penyelenggara' => 'Institut Teknologi Bangkalan',
            'nomor_sertifikat' => 'API-ITB-2026-0001',
            'tanggal_terbit' => '2026-10-15',
        ])->assertOk()->assertJsonPath('data.judul', 'Sertifikat Via API Diperbarui');

        $this->withHeaders($headers)->deleteJson("/api/v1/sertifikat/{$certId}")->assertNoContent();
        $this->withHeaders($headers)->postJson('/api/v1/logout')->assertOk();
    }

    public function test_seluruh_halaman_blade_admin_dosen_dan_mahasiswa_render_200_tanpa_lazy_loading(): void
    {
        $admin = User::where('email', 'admin@campus.itb.ac.id')->firstOrFail();
        $dosenA = User::where('email', 'dosen.a@campus.itb.ac.id')->firstOrFail();
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();

        $kategori = Kategori::firstOrFail();
        $prodi = ProgramStudi::firstOrFail();
        $sertifikatA = $mhsA->mahasiswa->sertifikats()->firstOrFail();
        $portofolioA = $mhsA->mahasiswa->portofolios()->firstOrFail();
        $keahlianA = $mhsA->mahasiswa->keahlians()->firstOrFail();
        $pengalamanA = $mhsA->mahasiswa->pengalamans()->firstOrFail();

        $this->get(route('login'))->assertOk();
        $this->get(route('cek.sertifikat'))->assertOk();

        // Admin
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.verifikasi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.verifikasi.riwayat'))->assertOk();
        $this->actingAs($admin)->get(route('admin.verifikasi.show', $sertifikatA))->assertOk();
        $this->actingAs($admin)->get(route('admin.kategori.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.kategori.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.kategori.edit', $kategori))->assertOk();
        $this->actingAs($admin)->get(route('admin.prodi.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.prodi.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.prodi.edit', $prodi))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengguna.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengguna.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.pengguna.edit', $mhsA))->assertOk();
        $this->actingAs($admin)->get(route('admin.profil.edit'))->assertOk();
        $this->actingAs($admin)->get(route('akun.password.edit'))->assertOk();

        // Dosen
        $this->actingAs($dosenA)->get(route('dosen.dashboard'))->assertOk();
        $this->actingAs($dosenA)->get(route('dosen.bimbingan.show', $mhsA->mahasiswa))->assertOk();
        $this->actingAs($dosenA)->get(route('dosen.catatan.index'))->assertOk();
        $this->actingAs($dosenA)->get(route('dosen.laporan.index'))->assertOk();
        $this->actingAs($dosenA)->get(route('dosen.profil.edit'))->assertOk();
        $this->actingAs($dosenA)->get(route('akun.password.edit'))->assertOk();

        // Mahasiswa
        $this->actingAs($mhsA)->get(route('mahasiswa.dashboard'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.profil.edit'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.profil.cetak'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.sertifikat.index'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.sertifikat.create'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.sertifikat.show', $sertifikatA))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.sertifikat.edit', $sertifikatA))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.portofolio.index'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.portofolio.create'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.portofolio.show', $portofolioA))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.portofolio.edit', $portofolioA))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.keahlian.index'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.keahlian.create'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.keahlian.edit', $keahlianA))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.pengalaman.index'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.pengalaman.create'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.pengalaman.edit', $pengalamanA))->assertOk();
        $this->actingAs($mhsA)->get(route('akun.password.edit'))->assertOk();
    }
}
