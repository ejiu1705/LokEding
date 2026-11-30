<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('program_studi_id')->constrained('program_studis')->cascadeOnDelete();
            $table->foreignId('dosen_id')->nullable()->constrained('dosens')->nullOnDelete();
            $table->string('nim', 30)->unique();
            $table->unsignedSmallInteger('angkatan');
            $table->string('headline', 160)->nullable();
            $table->text('bio')->nullable();
            $table->string('foto_profil', 255)->nullable();
            $table->string('tautan_github', 255)->nullable();
            $table->string('tautan_linkedin', 255)->nullable();
            $table->string('tautan_website', 255)->nullable();
            $table->string('slug', 120)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
