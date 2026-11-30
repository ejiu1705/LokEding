<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portofolios', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->string('judul', 180);
            $table->text('deskripsi');
            $table->string('teknologi', 255);
            $table->string('tautan_demo', 255)->nullable();
            $table->string('tautan_repo', 255)->nullable();
            $table->string('thumbnail', 255)->nullable();
            $table->unsignedSmallInteger('tahun');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portofolios');
    }
};
