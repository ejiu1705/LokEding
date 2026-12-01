<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Mahasiswa;
use App\Models\Portofolio;
use App\Models\Sertifikat;
use App\Models\User;
use App\Services\MediaStorageService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OwaspSecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_anti_xss_mengescape_tag_script_pada_blade(): void
    {
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $payloadXss = "<script>alert('XSS')</script>";

        $this->actingAs($mhsA)->post(route('mahasiswa.keahlian.store'), [
            'nama_keahlian' => $payloadXss,
            'tingkat' => 'Mahir',
        ])->assertRedirect(route('mahasiswa.keahlian.index'));

        $response = $this->actingAs($mhsA)->get(route('mahasiswa.keahlian.index'));
        $response->assertOk();
        $response->assertDontSee($payloadXss, false);
        $response->assertSee('&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;', false);
    }

    public function test_anti_url_injection_menolak_skema_javascript(): void
    {
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();

        $this->actingAs($mhsA)->post(route('mahasiswa.portofolio.store'), [
            'judul' => 'Uji Skema URL Berbahaya',
            'deskripsi' => 'Menguji penolakan tautan javascript.',
            'teknologi' => 'HTML',
            'tautan_demo' => 'javascript:alert(1)',
            'tahun' => 2026,
        ])->assertSessionHasErrors('tautan_demo');

        // Sosial media dinamis juga menolak skema javascript:
        $this->actingAs($mhsA)->put(route('mahasiswa.profil.update'), [
            'name' => 'Fahrul Rhezi',
            'slug' => $mhsA->mahasiswa->slug,
            'sosial_media' => [
                ['platform' => 'instagram', 'label' => 'hack', 'url' => 'javascript:alert(1)'],
            ],
        ])->assertSessionHasErrors('sosial_media.0.url');
    }

    public function test_anti_sqli_pencarian_dan_whitelist_orderby(): void
    {
        $res = $this->get("/direktori?cari=' OR '1'='1&urut=DROP TABLE users");
        $res->assertOk();

        $apiRes = $this->getJson("/api/v1/mahasiswa?cari=' OR '1'='1&urut=invalid_column");
        $apiRes->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_anti_mass_assignment_tidak_bisa_memalsukan_status_verifikasi_atau_pemilik(): void
    {
        Storage::fake('public');
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $mhsB = Mahasiswa::where('nim', '250411100102')->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $this->actingAs($mhsA)->post(route('mahasiswa.sertifikat.store'), [
            'kategori_id' => $kategori->id,
            'judul' => 'Uji Manipulasi Status',
            'penyelenggara' => 'Institut Teknologi Bangkalan',
            'nomor_sertifikat' => 'MASS-ASSIGN-001',
            'tanggal_terbit' => '2026-10-20',
            'file_sertifikat' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
            'status_verifikasi' => 'disetujui',
            'mahasiswa_id' => $mhsB->id,
        ])->assertRedirect(route('mahasiswa.sertifikat.index'));

        $sertifikat = Sertifikat::where('nomor_sertifikat', 'MASS-ASSIGN-001')->firstOrFail();
        $this->assertSame(Sertifikat::STATUS_MENUNGGU, $sertifikat->status_verifikasi);
        $this->assertSame($mhsA->mahasiswa->id, $sertifikat->mahasiswa_id);
    }

    public function test_validasi_tanggal_masa_depan_dan_anti_duplikasi_keahlian(): void
    {
        Storage::fake('public');
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $kategori = Kategori::firstOrFail();

        // Tanggal terbit di masa depan wajib ditolak
        $this->actingAs($mhsA)->post(route('mahasiswa.sertifikat.store'), [
            'kategori_id' => $kategori->id,
            'judul' => 'Sertifikat Masa Depan',
            'penyelenggara' => 'Institut Teknologi Bangkalan',
            'nomor_sertifikat' => 'FUTURE-CERT-2099',
            'tanggal_terbit' => '2099-12-31',
            'file_sertifikat' => UploadedFile::fake()->create('future.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('tanggal_terbit');

        // Tanggal mulai pengalaman di masa depan wajib ditolak
        $this->actingAs($mhsA)->post(route('mahasiswa.pengalaman.store'), [
            'judul_posisi' => 'Magang Masa Depan',
            'organisasi' => 'PT Uji',
            'jenis' => 'Magang',
            'tanggal_mulai' => '2099-05-01',
        ])->assertSessionHasErrors('tanggal_mulai');

        // Anti duplikasi keahlian (case-insensitive) untuk mahasiswa yang sama
        $existingSkill = $mhsA->mahasiswa->keahlians()->firstOrFail();
        $this->actingAs($mhsA)->post(route('mahasiswa.keahlian.store'), [
            'nama_keahlian' => strtoupper($existingSkill->nama_keahlian),
            'tingkat' => 'Mahir',
        ])->assertSessionHasErrors('nama_keahlian');
    }

    public function test_anti_csv_formula_injection_pada_ekspor_admin(): void
    {
        $admin = User::where('email', 'admin@campus.itb.ac.id')->firstOrFail();
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $kategori = Kategori::firstOrFail();

        Sertifikat::forceCreate([
            'mahasiswa_id' => $mhsA->mahasiswa->id,
            'kategori_id' => $kategori->id,
            'judul' => '=CMD("calc")',
            'penyelenggara' => '+EVIL',
            'nomor_sertifikat' => 'CSV-SAFE-001',
            'tanggal_terbit' => '2026-01-01',
            'file_path' => 'sertifikat/sample-csv-safe.pdf',
            'status_verifikasi' => Sertifikat::STATUS_DISETUJUI,
        ]);

        $csvContent = $this->actingAs($admin)->get(route('admin.verifikasi.ekspor'))->streamedContent();
        $this->assertStringContainsString("'=CMD", $csvContent);
        $this->assertStringContainsString("'+EVIL", $csvContent);
    }

    public function test_anti_idor_mahasiswa_a_ditolak_403_mengakses_data_mahasiswa_b(): void
    {
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $mhsB = Mahasiswa::where('nim', '250411100102')->firstOrFail();
        $sertifikatB = Sertifikat::where('mahasiswa_id', $mhsB->id)->firstOrFail();
        $portofolioB = Portofolio::where('mahasiswa_id', $mhsB->id)->firstOrFail();

        $this->actingAs($mhsA)->get(route('mahasiswa.sertifikat.edit', $sertifikatB))->assertForbidden();
        $this->actingAs($mhsA)->delete(route('mahasiswa.sertifikat.destroy', $sertifikatB))->assertForbidden();
        $this->actingAs($mhsA)->get(route('mahasiswa.portofolio.edit', $portofolioB))->assertForbidden();
        $this->actingAs($mhsA)->delete(route('mahasiswa.portofolio.destroy', $portofolioB))->assertForbidden();

        $tokenA = $mhsA->createToken('idor-test')->plainTextToken;
        $this->withHeader('Authorization', "Bearer {$tokenA}")
            ->deleteJson("/api/v1/sertifikat/{$sertifikatB->id}")
            ->assertForbidden();
    }

    public function test_anti_idor_dosen_a_ditolak_403_membuka_bimbingan_dosen_b(): void
    {
        $dosenA = User::where('email', 'dosen.a@campus.itb.ac.id')->firstOrFail();
        // Rahmad Bagus Setyawan (250411100102) adalah mahasiswa bimbingan Dosen B
        $mhsBimbinganDosenB = Mahasiswa::where('nim', '250411100102')->firstOrFail();

        $this->actingAs($dosenA)
            ->get(route('dosen.bimbingan.show', $mhsBimbinganDosenB))
            ->assertForbidden();

        $this->actingAs($dosenA)
            ->post(route('dosen.bimbingan.catatan.store', $mhsBimbinganDosenB), [
                'kategori_catatan' => 'Evaluasi',
                'isi_catatan' => 'Percobaan menyisipkan catatan lintas dosen wali.',
            ])
            ->assertForbidden();
    }

    public function test_anti_bfla_mahasiswa_ditolak_403_mengakses_rute_admin_dan_dosen(): void
    {
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();

        $this->actingAs($mhsA)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('admin.verifikasi.index'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('admin.verifikasi.riwayat'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('admin.verifikasi.ekspor'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('admin.kategori.index'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('admin.prodi.index'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('admin.pengguna.index'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('admin.profil.edit'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('dosen.dashboard'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('dosen.laporan.index'))->assertForbidden();
        $this->actingAs($mhsA)->get(route('dosen.laporan.ekspor'))->assertForbidden();
    }

    public function test_keamanan_upload_file_menolak_php_dan_ukuran_lebih_dari_4mb(): void
    {
        Storage::fake('public');
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $kategori = Kategori::firstOrFail();

        $shellFile = UploadedFile::fake()->create('exploit.php', 10, 'application/x-httpd-php');
        $this->actingAs($mhsA)->post(route('mahasiswa.sertifikat.store'), [
            'kategori_id' => $kategori->id,
            'judul' => 'Uji Upload PHP',
            'penyelenggara' => 'Institut Teknologi Bangkalan',
            'nomor_sertifikat' => 'UPLOAD-PHP-001',
            'tanggal_terbit' => '2026-10-20',
            'file_sertifikat' => $shellFile,
        ])->assertSessionHasErrors('file_sertifikat');

        $oversizePdf = UploadedFile::fake()->create('besar.pdf', 4500, 'application/pdf');
        $this->actingAs($mhsA)->post(route('mahasiswa.sertifikat.store'), [
            'kategori_id' => $kategori->id,
            'judul' => 'Uji Upload Terlalu Besar',
            'penyelenggara' => 'Institut Teknologi Bangkalan',
            'nomor_sertifikat' => 'UPLOAD-BIG-001',
            'tanggal_terbit' => '2026-10-20',
            'file_sertifikat' => $oversizePdf,
        ])->assertSessionHasErrors('file_sertifikat');
    }

    public function test_media_controller_menolak_path_traversal_privasi_sertifikat_dan_fallback_pdf(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@campus.itb.ac.id')->firstOrFail();
        $dosenA = User::where('email', 'dosen.a@campus.itb.ac.id')->firstOrFail();
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $mhsB = User::where('email', '250411100102@campus.itb.ac.id')->firstOrFail();

        // Anti path traversal & folder di luar whitelist harus 404
        $this->get('/media/sertifikat/../../.env')->assertNotFound();
        $this->get('/media/sertifikat/..secret.pdf')->assertNotFound();
        $this->get('/media/private/rahasia.pdf')->assertNotFound();

        // Sertifikat belum disetujui (menunggu) milik Fahrul tidak boleh diakses publik atau mahasiswa lain (403)
        $pendingCert = Sertifikat::menunggu()
            ->where('mahasiswa_id', $mhsA->mahasiswa->id)
            ->whereNotNull('file_path')
            ->firstOrFail();

        $this->get('/media/'.$pendingCert->file_path)->assertForbidden();
        $this->actingAs($mhsB)->get('/media/'.$pendingCert->file_path)->assertForbidden();

        // Pemilik, dosen pembimbing, dan admin BOLEH melihatnya (200 OK + Cache-Control private, no-store)
        $ownerRes = $this->actingAs($mhsA)->get('/media/'.$pendingCert->file_path)->assertOk();
        $this->assertStringContainsString('private', (string) $ownerRes->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', (string) $ownerRes->headers->get('Cache-Control'));

        $this->actingAs($dosenA)->get('/media/'.$pendingCert->file_path)->assertOk();
        $this->actingAs($admin)->get('/media/'.$pendingCert->file_path)->assertOk();

        // Fallback PDF Vercel untuk file contoh seeder yang SUDAH DISETUJUI tetap dapat diakses publik
        $sampleCert = Sertifikat::disetujui()
            ->whereNotNull('file_path')
            ->where('file_path', 'like', 'sertifikat/sample-%')
            ->firstOrFail();

        $this->app['auth']->logout();
        $res = $this->get('/media/'.$sampleCert->file_path);
        $res->assertOk();
        $res->assertHeader('Content-Type', 'application/pdf');
        $res->assertHeader('X-Content-Type-Options', 'nosniff');
        $res->assertHeader('Content-Security-Policy', "default-src 'none'; sandbox");
        $this->assertStringStartsWith('inline;', (string) $res->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-1.4', $res->getContent());

        // Mode ?preview=1 menyajikan octet-stream inline agar viewer PDF.js tidak dibajak download manager
        $previewRes = $this->get('/media/'.$sampleCert->file_path.'?preview=1');
        $previewRes->assertOk();
        $previewRes->assertHeader('Content-Type', 'application/octet-stream');
        $this->assertStringStartsWith('inline;', (string) $previewRes->headers->get('Content-Disposition'));

        // Mode ?download=1 memaksa attachment hanya saat pengguna mengklik tombol Unduh
        $dlRes = $this->get('/media/'.$sampleCert->file_path.'?download=1');
        $dlRes->assertOk();
        $dlRes->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('attachment;', (string) $dlRes->headers->get('Content-Disposition'));
    }

    public function test_supabase_storage_upload_proxy_dan_hapus_berjalan_aman(): void
    {
        Storage::fake('public');

        config()->set('services.supabase.url', 'https://example.supabase.co');
        config()->set('services.supabase.secret_key', 'sb_secret_test_key_lokeding');
        config()->set('services.supabase.bucket', 'lokeding-media');

        $fakePdfBytes = "%PDF-1.4\n%LokEdingSupabaseTest\n%%EOF";

        Http::fake([
            'https://example.supabase.co/storage/v1/object/lokeding-media/sertifikat/*' => Http::sequence()
                ->push(['Key' => 'lokeding-media/sertifikat/mock.pdf'], 200)
                ->push($fakePdfBytes, 200, ['Content-Type' => 'application/pdf']),
            'https://example.supabase.co/storage/v1/object/lokeding-media' => Http::response([], 200),
        ]);

        $service = app(MediaStorageService::class);
        $this->assertTrue($service->isSupabaseEnabled());

        $uploaded = UploadedFile::fake()->create('sertif-uji.pdf', 120, 'application/pdf');
        $storedPath = $service->store($uploaded, 'sertifikat');

        $this->assertMatchesRegularExpression('#^sertifikat/[A-Za-z0-9]{40}\.pdf$#', $storedPath);

        // Proxy baca melalui /media/{path} saat disk lokal kosong (skenario cold start Vercel)
        $res = $this->get('/media/'.$storedPath);
        $res->assertOk();
        $res->assertHeader('Content-Type', 'application/pdf');
        $res->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertSame($fakePdfBytes, $res->getContent());

        // Hapus objek dari Supabase Storage
        $service->delete($storedPath);

        Http::assertSentCount(3);
    }

    public function test_vercel_private_blob_upload_proxy_dan_hapus_berjalan_aman(): void
    {
        Storage::fake('public');

        config()->set('services.supabase.url', '');
        config()->set('services.supabase.secret_key', '');
        config()->set('services.vercel_blob.token', 'vercel_blob_rw_k14qyplrzX6TiKfP_testsecret123456');
        config()->set('services.vercel_blob.store_id', 'store_k14qyplrzX6TiKfP');
        config()->set('services.vercel_blob.access', 'private');
        config()->set('services.vercel_blob.api_url', 'https://vercel.com/api/blob');

        $fakePngBytes = "\x89PNG\r\n\x1a\nLOKEDING_BLOB_TEST";

        Http::fake([
            'https://vercel.com/api/blob/?pathname=*' => Http::response([
                'url' => 'https://k14qyplrzx6tikfp.private.blob.vercel-storage.com/foto-profil/mock.png',
                'pathname' => 'foto-profil/mock.png',
            ], 200),
            'https://k14qyplrzx6tikfp.private.blob.vercel-storage.com/foto-profil/*' => Http::response(
                $fakePngBytes,
                200,
                ['Content-Type' => 'image/png']
            ),
            'https://vercel.com/api/blob/delete' => Http::response([], 200),
        ]);

        $service = app(MediaStorageService::class);
        $this->assertFalse($service->isSupabaseEnabled());
        $this->assertTrue($service->isVercelBlobEnabled());

        $uploaded = UploadedFile::fake()->create('avatar-uji.png', 50, 'image/png');
        $storedPath = $service->store($uploaded, 'foto-profil');

        $this->assertMatchesRegularExpression('#^foto-profil/[A-Za-z0-9]{40}\.png$#', $storedPath);

        // Proxy baca melalui /media/{path} dari Vercel Private Blob saat disk lokal kosong
        $res = $this->get('/media/'.$storedPath);
        $res->assertOk();
        $res->assertHeader('Content-Type', 'image/png');
        $res->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertSame($fakePngBytes, $res->getContent());

        // Hapus objek dari Vercel Private Blob
        $service->delete($storedPath);

        Http::assertSentCount(3);
    }

    public function test_hardening_audit_rate_limit_nim_email_bypass_upload_admin_guard_dan_intended(): void
    {
        $admin = User::where('email', 'admin@campus.itb.ac.id')->firstOrFail();
        $mhsA = User::where('email', '250411100101@campus.itb.ac.id')->firstOrFail();
        $kategori = Kategori::firstOrFail();

        // 1. Web upload sertifikat TIDAK dapat di-bypass dengan header Accept: application/json
        $this->actingAs($mhsA)
            ->withHeader('Accept', 'application/json')
            ->post(route('mahasiswa.sertifikat.store'), [
                'kategori_id' => $kategori->id,
                'judul' => 'Uji Bypass Upload Via Header JSON',
                'penyelenggara' => 'Institut Teknologi Bangkalan',
                'nomor_sertifikat' => 'BYPASS-HDR-001',
                'tanggal_terbit' => '2026-10-10',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('file_sertifikat');

        $this->flushHeaders();

        // 2. Admin tidak boleh menurunkan perannya sendiri (self-demotion guard)
        $this->actingAs($admin)
            ->put(route('admin.pengguna.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'mahasiswa',
                'program_studi_id' => 1,
                'nim' => '999999999999',
                'angkatan' => 2025,
            ])
            ->assertSessionHasErrors('role');
        $this->assertTrue($admin->fresh()->hasRole('admin'));

        // 3. Reset kata sandi pengguna oleh Admin mencabut token API Sanctum pengguna tersebut
        $mhsA->createToken('stolen-api-token');
        $this->assertSame(1, $mhsA->tokens()->count());
        $this->actingAs($admin)
            ->put(route('admin.pengguna.update', $mhsA), [
                'name' => $mhsA->name,
                'email' => $mhsA->email,
                'role' => 'mahasiswa',
                'password' => 'ResetBaru123!',
                'program_studi_id' => $mhsA->mahasiswa->program_studi_id,
                'dosen_id' => $mhsA->mahasiswa->dosen_id,
                'nim' => $mhsA->mahasiswa->nim,
                'angkatan' => $mhsA->mahasiswa->angkatan,
            ])
            ->assertRedirect(route('admin.pengguna.index'));
        $this->assertSame(0, $mhsA->fresh()->tokens()->count());

        // 4. Akun admin yang memiliki riwayat audit verifikasi tidak boleh dihapus oleh admin lain
        $admin2 = User::factory()->create(['email' => 'admin2@campus.itb.ac.id']);
        $admin2->syncRoles(['admin']);
        $this->actingAs($admin2)
            ->delete(route('admin.pengguna.destroy', $admin))
            ->assertRedirect(route('admin.pengguna.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // 5. Cross-role url.intended: Mahasiswa yang sebelumnya mengakses /admin/dashboard diarahkan aman ke /mahasiswa/dashboard
        $this->app['auth']->logout();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->post(route('login'), [
            'email' => '250411100102',
            'password' => 'password',
        ])->assertRedirect(route('mahasiswa.dashboard'));
        $this->post(route('logout'));

        // 6. Rate-limit login menyatukan percobaan gagal NIM + Email untuk akun yang sama (maks 5)
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('login'), ['email' => '250411100103', 'password' => 'salah']);
        }
        for ($i = 0; $i < 2; $i++) {
            $this->post(route('login'), ['email' => '250411100103@campus.itb.ac.id', 'password' => 'salah']);
        }
        $this->post(route('login'), ['email' => '250411100103', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        // 7. API Sanctum mendukung NIM dan menyertakan expires_at (masa berlaku 7 hari)
        $apiLogin = $this->postJson('/api/v1/login', [
            'email' => '250411100102',
            'password' => 'password',
            'device_name' => 'audit-test',
        ]);
        $apiLogin->assertOk()->assertJsonStructure(['token', 'expires_at', 'user']);
        $this->assertNotNull($apiLogin->json('expires_at'));
    }
}
