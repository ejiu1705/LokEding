<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keahlians', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->string('nama_keahlian', 100);
            $table->string('tingkat', 20)->default('Menengah');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keahlians');
    }
};
