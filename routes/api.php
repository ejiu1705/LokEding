<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\MahasiswaController;
use App\Http\Controllers\Api\V1\ProgramStudiController;
use App\Http\Controllers\Api\V1\SertifikatController;
use Illuminate\Support\Facades\Route;

// Modul IV: RESTful API v1 (seluruh respons dipaksa JSON oleh ForceJsonResponse di bootstrap/app.php)
Route::prefix('v1')->name('api.v1.')->group(function (): void {
    // Autentikasi Sanctum
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login-attempt')->name('login');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me'])->name('me');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

    // Endpoint Publik (Direktori & Profil Terverifikasi)
    Route::middleware('throttle:api-public')->group(function (): void {
        Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('prodi.index');
        Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
        Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');
    });

    // CRUD Sertifikat Terproteksi Sanctum (menggunakan atribut #[Middleware('auth:sanctum')] di controller)
    Route::apiResource('sertifikat', SertifikatController::class);
});
