<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_studis', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_prodi', 20)->unique();
            $table->string('nama', 120);
            $table->string('fakultas', 120)->default('Fakultas Teknik & Informatika');
            $table->string('jenjang', 10)->default('S1');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_studis');
    }
};
