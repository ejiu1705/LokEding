<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\KeahlianController;
use App\Http\Controllers\Mahasiswa\PengalamanController;
use App\Http\Controllers\Mahasiswa\PortofolioController;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\Mahasiswa\SertifikatController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. Rute Publik (Pengunjung, Rekruter & Panitia Beasiswa tanpa login)
// =========================================================================
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/direktori', [PublicController::class, 'direktori'])->name('direktori.index');
Route::get('/cek-sertifikat', [PublicController::class, 'cekSertifikat'])
    ->middleware('throttle:api-public')
    ->name('cek.sertifikat');
Route::get('/m/{nim}', [PublicController::class, 'profilByNim'])->name('profil.publik.nim');
Route::get('/profil/{slug}', [PublicController::class, 'profilBySlug'])->name('profil.publik.slug');

// =========================================================================
// 2. Autentikasi Internal Kampus (Tanpa Register Mandiri — Akun Dikelola BAAK)
// =========================================================================
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login-attempt');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Ubah kata sandi mandiri untuk seluruh civitas (Admin, Dosen, Mahasiswa)
    Route::get('/akun/kata-sandi', [PasswordController::class, 'edit'])->name('akun.password.edit');
    Route::put('/akun/kata-sandi', [PasswordController::class, 'update'])->name('akun.password.update');

    // Pengalih pintar menuju dashboard sesuai peran Spatie
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->dashboardRouteName()))
        ->name('dashboard');
});

// =========================================================================
// 3. Rute Mahasiswa (role:mahasiswa + Policy Anti-IDOR per Model)
// =========================================================================
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function (): void {
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
        // Cetak CV / Portofolio PDF khusus pemilik akun yang sedang login (anti-IDOR)
        Route::get('/profil/cetak', [ProfilController::class, 'cetak'])->name('profil.cetak');

        Route::resource('sertifikat', SertifikatController::class);
        Route::resource('portofolio', PortofolioController::class);
        Route::resource('keahlian', KeahlianController::class);
        Route::resource('pengalaman', PengalamanController::class);
    });

// =========================================================================
// 4. Rute Dosen Pembimbing (role:dosen + Gate + MahasiswaPolicy Anti-IDOR)
// =========================================================================
Route::middleware(['auth', 'role:dosen', 'can:lihat-bimbingan'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function (): void {
        Route::get('/dashboard', [DosenDashboardController::class, 'index'])->name('dashboard');
        Route::get('/bimbingan/{mahasiswa}', [DosenDashboardController::class, 'show'])->name('bimbingan.show');
        Route::post('/bimbingan/{mahasiswa}/catatan', [DosenDashboardController::class, 'storeCatatan'])->name('bimbingan.catatan.store');
        Route::put('/catatan/{catatan}', [DosenDashboardController::class, 'updateCatatan'])->name('bimbingan.catatan.update');
        Route::delete('/catatan/{catatan}', [DosenDashboardController::class, 'destroyCatatan'])->name('bimbingan.catatan.destroy');
        Route::get('/catatan', [DosenDashboardController::class, 'catatanIndex'])->name('catatan.index');
        Route::get('/laporan', [DosenDashboardController::class, 'laporan'])->name('laporan.index');
        Route::get('/laporan/ekspor-csv', [DosenDashboardController::class, 'eksporLaporanCsv'])->name('laporan.ekspor');
        Route::get('/profil', [DosenDashboardController::class, 'editProfil'])->name('profil.edit');
        Route::put('/profil', [DosenDashboardController::class, 'updateProfil'])->name('profil.update');
    });

// =========================================================================
// 5. Rute Admin Kampus / BAAK (role:admin + Gate Anti-BFLA)
// =========================================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [AdminDashboardController::class, 'editProfil'])->name('profil.edit');
        Route::put('/profil', [AdminDashboardController::class, 'updateProfil'])->name('profil.update');

        Route::middleware('can:verifikasi-sertifikat')->group(function (): void {
            Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
            Route::get('/verifikasi/riwayat', [VerifikasiController::class, 'riwayat'])->name('verifikasi.riwayat');
            Route::get('/verifikasi/ekspor-csv', [VerifikasiController::class, 'eksporCsv'])->name('verifikasi.ekspor');
            Route::get('/verifikasi/{sertifikat}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
            Route::post('/verifikasi/{sertifikat}', [VerifikasiController::class, 'proses'])->name('verifikasi.proses');
        });

        Route::resource('kategori', KategoriController::class)->middleware('can:kelola-kategori');
        Route::resource('prodi', ProgramStudiController::class)->middleware('can:kelola-prodi');
        Route::resource('pengguna', PenggunaController::class)->middleware('can:kelola-pengguna');
    });

// =========================================================================
// 6. Penyajian Media Storage Aman untuk Lokal & Vercel Serverless (Modul VII)
//    Menggunakan prefix /media agar tidak bentrok dengan rute internal storage.local Laravel 13
// =========================================================================
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->middleware('throttle:media-access')
    ->name('media.show');
