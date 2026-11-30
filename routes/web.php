<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\ProgramStudiController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\KeahlianController;
use App\Http\Controllers\Mahasiswa\PengalamanController;
use App\Http\Controllers\Mahasiswa\PortofolioController;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\Mahasiswa\SertifikatController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. Rute Publik (Pengunjung tanpa login — Modul I & III)
// =========================================================================
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/direktori', [PublicController::class, 'direktori'])->name('direktori.index');
Route::get('/m/{nim}', [PublicController::class, 'profilByNim'])->name('profil.publik.nim');
Route::get('/profil/{slug}', [PublicController::class, 'profilBySlug'])->name('profil.publik.slug');
Route::get('/api-explorer', [PublicController::class, 'apiExplorer'])->name('api.explorer');

// =========================================================================
// 2. Autentikasi Session Pola Laravel Breeze (Modul V)
// =========================================================================
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login-attempt');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Pengalih pintar menuju dashboard sesuai peran Spatie
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->dashboardRouteName()))
        ->name('dashboard');
});

// =========================================================================
// 3. Rute Mahasiswa (role:mahasiswa + Policy Anti-IDOR per Model — Modul III, V, VI)
// =========================================================================
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function (): void {
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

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
        Route::delete('/catatan/{catatan}', [DosenDashboardController::class, 'destroyCatatan'])->name('bimbingan.catatan.destroy');
    });

// =========================================================================
// 5. Rute Admin Kampus / BAAK (role:admin + Gate Anti-BFLA — Modul V & VI)
// =========================================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::middleware('can:verifikasi-sertifikat')->group(function (): void {
            Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
            Route::get('/verifikasi/{sertifikat}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
            Route::post('/verifikasi/{sertifikat}', [VerifikasiController::class, 'proses'])->name('verifikasi.proses');
        });

        Route::resource('kategori', KategoriController::class)->middleware('can:kelola-kategori');
        Route::resource('prodi', ProgramStudiController::class)->middleware('can:kelola-prodi');
        Route::resource('pengguna', PenggunaController::class)->middleware('can:kelola-pengguna');
    });
