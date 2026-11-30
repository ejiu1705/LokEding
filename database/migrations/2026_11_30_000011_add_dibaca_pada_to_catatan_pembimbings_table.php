<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('catatan_pembimbings', function (Blueprint $table): void {
            $table->timestamp('dibaca_pada')->nullable()->after('isi_catatan');
        });
    }

    public function down(): void
    {
        Schema::table('catatan_pembimbings', function (Blueprint $table): void {
            $table->dropColumn('dibaca_pada');
        });
    }
};
