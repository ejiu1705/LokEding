<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikats', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategoris')->cascadeOnDelete();
            $table->string('judul', 180);
            $table->string('penyelenggara', 150);
            $table->string('nomor_sertifikat', 100)->unique();
            $table->date('tanggal_terbit');
            $table->date('tanggal_kedaluwarsa')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->string('status_verifikasi', 20)->default('menunggu')->index();
            $table->string('tautan_kredensial', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};
