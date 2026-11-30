<?php

namespace Tests\Feature;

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

    public function test_sembilan_mahasiswa_angkatan_2025_terdaftar_dengan_nim_awalan_25(): void
    {
        $namaWajib = [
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
        $this->assertCount(9, $mahasiswas);

        foreach ($namaWajib as $nama) {
            $mhs = $mahasiswas->first(fn (Mahasiswa $m) => $m->user->name === $nama);
            $this->assertNotNull($mhs, "Mahasiswa {$nama} harus ada di database.");
            $this->assertStringStartsWith('25', $mhs->nim);
            $this->assertSame(2025, $mhs->angkatan);
            $this->assertStringEndsWith('@student.itb-bangkalan.ac.id', $mhs->user->email);
        }
    }

    public function test_halaman_publik_tujuan_web_cek_sertifikat_dan_profil_terkurasi(): void
    {
        $home = $this->get(route('home'))->assertOk();
        $home->assertSee('Untuk Siapa LokEding Dibuat?');
        $home->assertDontSee('REST API v1');
        $home->assertDontSee('Daftar Mahasiswa');

        // Rute register publik sudah dinonaktifkan (sistem internal kampus)
        $this->get('/register')->assertNotFound();
        $this->post('/register', [])->assertNotFound();

        $this->get(route('login'))->assertOk()->assertDontSee('Akun Uji Lokal');
        $this->get(route('direktori.index'))->assertOk()->assertSee('Fahrul Rhezi');

        // Cek Keaslian Sertifikat Publik hanya menampilkan yang DISETUJUI
        $this->get(route('cek.sertifikat', ['nomor' => 'BNSP-JWD-2025-00841']))
            ->assertOk()
            ->assertSee('Sertifikat Sah')
            ->assertSee('Fahrul Rhezi');

        // Sertifikat berstatus menunggu/ditolak tidak boleh bocor di cek keaslian publik
        $this->get(route('cek.sertifikat', ['nomor' => 'PDN-MSIB-2026-119']))
            ->assertOk()
            ->assertSee('Nomor Sertifikat Tidak Ditemukan');

        $fahrul = Mahasiswa::where('nim', '250411100101')->firstOrFail();

        $res = $this->get(route('profil.publik.nim', $fahrul->nim));
        $res->assertOk();
        $res->assertSee('Junior Web Developer');
        $res->assertSee('Salin Link');
        $res->assertDontSee('Penyelesaian Magang MSIB');
        $res->assertDontSee('Workshop Keamanan Aplikasi Web OWASP Top 10');

        $this->get(route('profil.publik.slug', $fahrul->slug))->assertOk()->assertSee($fahrul->nim);
    }

    public function test_notifikasi_angka_sidebar_hanya_muncul_saat_ada_permintaan_dan_hilang_jika_nol(): void
    {
        $admin = User::where('email', 'admin@itb-bangkalan.ac.id')->firstOrFail();
        $dosenA = User::where('email', 'dosen.a@itb-bangkalan.ac.id')->firstOrFail();
        $mhsA = User::where('email', 'fahrul.rhezi@student.itb-bangkalan.ac.id')->firstOrFail();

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

        // Dosen A melihat badge alert karena mahasiswa bimbingannya masih punya 1 sertifikat ditolak
        $this->actingAs($dosenA)->get(route('dosen.dashboard'))
            ->assertOk()
            ->assertSee('lok-nav-badge is-alert', false);

        // Mahasiswa A memiliki catatan belum dibaca -> muncul lalu hilang setelah membuka Dashboard
        $this->actingAs($mhsA)->get(route('mahasiswa.sertifikat.index'))
            ->assertOk()
            ->assertSee('lok-nav-badge is-info', false)
            ->assertSee('lok-nav-badge is-alert', false);

        $this->actingAs($mhsA)->get(route('mahasiswa.dashboard'))->assertOk();
        $this->actingAs($mhsA)->get(route('mahasiswa.portofolio.index'))
            ->assertOk()
            ->assertDontSee('lok-nav-badge is-info', false);
    }

    public function test_login_berbasis_peran_dan_ubah_kata_sandi_mandiri(): void
    {
        $this->post(route('login'), [
            'email' => 'admin@itb-bangkalan.ac.id',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'))->assertRedirect(route('home'));

        $mhsUser = User::where('email', 'fahrul.rhezi@student.itb-bangkalan.ac.id')->firstOrFail();

        // Gagal jika kata sandi saat ini salah
        $this->actingAs($mhsUser)->put(route('akun.password.update'), [
            'current_password' => 'salah-banget',
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ])->assertSessionHasErrors('current_password');

        // Berhasil ubah kata sandi
        $this->actingAs($mhsUser)->put(route('akun.password.update'), [
            'current_password' => 'password',
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ])->assertRedirect(route('akun.password.edit'))
            ->assertSessionHas('popup_title', 'Kata Sandi Diperbarui');

        $this->assertTrue(Hash::check('sandibaru123', $mhsUser->fresh()->password));
    }

    public function test_crud_mahasiswa_popup_dan_reset_status_jika_sertifikat_disetujui_diedit(): void
    {
        Storage::fake('public');

        $mhsUser = User::where('email', 'fahrul.rhezi@student.itb-bangkalan.ac.id')->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $pdf = UploadedFile::fake()->create('sertifikat-baru.pdf', 250, 'application/pdf');
        $this->actingAs($mhsUser)->post(route('mahasiswa.sertifikat.store'), [
            'kategori_id' => $kategori->id,
            'judul' => 'Juara 1 Kompetisi Web Nasional ITB',
            'penyelenggara' => 'Institut Teknologi Bangkalan',
            'nomor_sertifikat' => 'ITB-TEST-2026-9999',
            'tanggal_terbit' => '2026-10-01',
            'file_sertifikat' => $pdf,
            'tautan_kredensial' => 'https://kredensial.itb-bangkalan.ac.id/9999',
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

        // Portofolio, keahlian, pengalaman
        $this->actingAs($mhsUser)->post(route('mahasiswa.portofolio.store'), [
            'judul' => 'Portal Beasiswa ITB',
            'deskripsi' => 'Aplikasi seleksi berkas beasiswa mahasiswa Institut Teknologi Bangkalan.',
            'teknologi' => 'Laravel 13, MySQL, Bootstrap 5',
            'tautan_demo' => 'https://beasiswa.itb-bangkalan.ac.id',
            'tautan_repo' => 'https://github.com/fahrulrhezi-itb/beasiswa-itb',
            'tahun' => 2026,
        ])->assertRedirect(route('mahasiswa.portofolio.index'))
            ->assertSessionHas('popup_title', 'Portofolio Ditambahkan');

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

    public function test_admin_verifikasi_ekspor_csv_dan_role_dosen_lengkap(): void
    {
        $admin = User::where('email', 'admin@itb-bangkalan.ac.id')->firstOrFail();
        $dosenA = User::where('email', 'dosen.a@itb-bangkalan.ac.id')->firstOrFail();
        $fahrul = Mahasiswa::where('nim', '250411100101')->firstOrFail();
        $sertifikatMenunggu = Sertifikat::menunggu()->where('mahasiswa_id', $fahrul->id)->firstOrFail();

        // Admin dashboard menampilkan nomor sertifikat di antrean & bisa ekspor CSV
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($sertifikatMenunggu->nomor_sertifikat);

        $csvRes = $this->actingAs($admin)->get(route('admin.verifikasi.ekspor'));
        $csvRes->assertOk();
        $csvContent = $csvRes->streamedContent();
        $this->assertStringContainsString('BNSP-JWD-2025-00841', $csvContent);
        $this->assertStringContainsString('Fahrul Rhezi', $csvContent);

        // Verifikasi sertifikat
        $this->actingAs($admin)->post(route('admin.verifikasi.proses', $sertifikatMenunggu), [
            'status' => 'disetujui',
            'catatan' => 'Valid sesuai surat keterangan MSIB.',
        ])->assertRedirect(route('admin.verifikasi.index', ['status' => 'menunggu']))
            ->assertSessionHas('popup_title', 'Keputusan Verifikasi Tersimpan');

        $this->get(route('profil.publik.nim', $fahrul->nim))
            ->assertOk()
            ->assertSee($sertifikatMenunggu->judul);

        // Role Dosen: filter, detail, catatan, riwayat catatan, laporan progres, profil dosen
        $this->actingAs($dosenA)->get(route('dosen.dashboard', ['filter' => 'perhatian']))->assertOk();
        $this->actingAs($dosenA)->get(route('dosen.bimbingan.show', $fahrul))->assertOk();
        $this->actingAs($dosenA)->post(route('dosen.bimbingan.catatan.store', $fahrul), [
            'kategori_catatan' => 'Rekomendasi',
            'isi_catatan' => 'Pertahankan kualitas dokumentasi proyek untuk sidang akhir semester depan.',
        ])->assertRedirect(route('dosen.bimbingan.show', $fahrul))
            ->assertSessionHas('popup_title', 'Catatan Pembimbing Terkirim');

        $this->actingAs($dosenA)->get(route('dosen.catatan.index'))->assertOk()->assertSee('Belum dibaca');
        $this->actingAs($dosenA)->get(route('dosen.laporan.index'))->assertOk()->assertSee('Fahrul Rhezi');
        $this->actingAs($dosenA)->put(route('dosen.profil.update'), [
            'name' => 'Dr. Hendra Wijaya, M.Kom.',
            'jabatan' => 'Lektor Kepala — Pembimbing Akademik',
            'no_hp' => '081234509999',
        ])->assertRedirect(route('dosen.profil.edit'))
            ->assertSessionHas('popup_title', 'Profil Dosen Diperbarui');
    }

    public function test_restful_api_v1_publik_dan_sanctum_terproteksi(): void
    {
        $this->getJson('/api/v1/program-studi')->assertOk()->assertJsonStructure(['data']);
        $this->getJson('/api/v1/mahasiswa?cari=Fahrul')->assertOk()->assertJsonFragment(['nim' => '250411100101']);
        $this->getJson('/api/v1/mahasiswa/250411100101')->assertOk()->assertJsonPath('data.nim', '250411100101');

        $this->getJson('/api/v1/me')->assertUnauthorized();
        $this->getJson('/api/v1/sertifikat')->assertUnauthorized();

        $login = $this->postJson('/api/v1/login', [
            'email' => 'fahrul.rhezi@student.itb-bangkalan.ac.id',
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
            'penyelenggara' => 'ITB Bangkalan',
            'nomor_sertifikat' => 'API-ITB-2026-0001',
            'tanggal_terbit' => '2026-10-15',
        ]);
        $created->assertCreated()->assertJsonPath('data.status_verifikasi', 'menunggu');

        $certId = $created->json('data.id');
        $this->withHeaders($headers)->putJson("/api/v1/sertifikat/{$certId}", [
            'kategori_id' => $kategori->id,
            'judul' => 'Sertifikat Via API Diperbarui',
            'penyelenggara' => 'ITB Bangkalan',
            'nomor_sertifikat' => 'API-ITB-2026-0001',
            'tanggal_terbit' => '2026-10-15',
        ])->assertOk()->assertJsonPath('data.judul', 'Sertifikat Via API Diperbarui');

        $this->withHeaders($headers)->deleteJson("/api/v1/sertifikat/{$certId}")->assertNoContent();
        $this->withHeaders($headers)->postJson('/api/v1/logout')->assertOk();
    }

    public function test_seluruh_halaman_blade_admin_dosen_dan_mahasiswa_render_200_tanpa_lazy_loading(): void
    {
        $admin = User::where('email', 'admin@itb-bangkalan.ac.id')->firstOrFail();
        $dosenA = User::where('email', 'dosen.a@itb-bangkalan.ac.id')->firstOrFail();
        $mhsA = User::where('email', 'fahrul.rhezi@student.itb-bangkalan.ac.id')->firstOrFail();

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
