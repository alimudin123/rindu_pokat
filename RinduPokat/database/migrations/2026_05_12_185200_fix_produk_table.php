<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            // Cek dulu apakah kolom deskripsi belum ada, baru buat
            if (!Schema::hasColumn('produks', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('nama');
            }
            // Cek dulu apakah kolom variants belum ada, baru buat
            if (!Schema::hasColumn('produks', 'variants')) {
                $table->json('variants')->nullable()->after('kategori');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            //
        });
    }
};
