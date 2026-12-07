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

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/direktori', [PublicController::class, 'direktori'])->name('direktori.index');
Route::get('/cek-sertifikat', [PublicController::class, 'cekSertifikat'])
    ->middleware('throttle:api-public')
    ->name('cek.sertifikat');
Route::get('/m/{nim}', [PublicController::class, 'profilByNim'])->name('profil.publik.nim');
Route::get('/profil/{slug}', [PublicController::class, 'profilBySlug'])->name('profil.publik.slug');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login-attempt');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/akun/kata-sandi', [PasswordController::class, 'edit'])->name('akun.password.edit');
    Route::put('/akun/kata-sandi', [PasswordController::class, 'update'])->name('akun.password.update');

    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->dashboardRouteName()))
        ->name('dashboard');
});

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function (): void {
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil/saya', [ProfilController::class, 'show'])->name('profil.show');
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

        Route::get('/profil/cetak', [ProfilController::class, 'cetak'])->name('profil.cetak');
        Route::get('/profil/cetak/pdf', [ProfilController::class, 'cetakPdf'])->name('profil.cetak.pdf');

        Route::resource('sertifikat', SertifikatController::class);
        Route::resource('portofolio', PortofolioController::class);
        Route::resource('keahlian', KeahlianController::class);
        Route::resource('pengalaman', PengalamanController::class);
    });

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
        Route::get('/laporan/ekspor-pdf', [DosenDashboardController::class, 'eksporLaporanPdf'])->name('laporan.pdf');
        Route::get('/laporan/ekspor-csv', [DosenDashboardController::class, 'eksporLaporanCsv'])->name('laporan.ekspor');
        Route::get('/profil', [DosenDashboardController::class, 'editProfil'])->name('profil.edit');
        Route::put('/profil', [DosenDashboardController::class, 'updateProfil'])->name('profil.update');
    });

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
            Route::get('/verifikasi/ekspor-pdf', [VerifikasiController::class, 'eksporPdf'])->name('verifikasi.pdf');
            Route::get('/verifikasi/ekspor-csv', [VerifikasiController::class, 'eksporCsv'])->name('verifikasi.ekspor');
            Route::get('/verifikasi/{sertifikat}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
            Route::post('/verifikasi/{sertifikat}', [VerifikasiController::class, 'proses'])->name('verifikasi.proses');
        });

        Route::resource('kategori', KategoriController::class)->middleware('can:kelola-kategori');
        Route::resource('prodi', ProgramStudiController::class)->middleware('can:kelola-prodi');
        Route::resource('pengguna', PenggunaController::class)->middleware('can:kelola-pengguna');
    });

Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->middleware('throttle:media-access')
    ->name('media.show');
