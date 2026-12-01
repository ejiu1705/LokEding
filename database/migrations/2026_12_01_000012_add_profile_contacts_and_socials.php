<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table): void {
            $table->string('no_hp', 30)->nullable()->after('foto_profil');
            $table->boolean('tampilkan_no_hp')->default(false)->after('no_hp');
            $table->json('sosial_media')->nullable()->after('tautan_website');
        });

        Schema::table('dosens', function (Blueprint $table): void {
            $table->string('foto_profil', 255)->nullable()->after('no_hp');
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table): void {
            $table->dropColumn(['no_hp', 'tampilkan_no_hp', 'sosial_media']);
        });

        Schema::table('dosens', function (Blueprint $table): void {
            $table->dropColumn('foto_profil');
        });
    }
};
