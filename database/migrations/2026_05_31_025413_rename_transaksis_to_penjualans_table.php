<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Rename tabel utama
        Schema::rename('transaksis', 'penjualans');

        // 2. Rename tabel items
        Schema::rename('transaksi_items', 'penjualan_items');

        // 3. Ubah nama kolom foreign key di tabel items agar sinkron
        Schema::table('penjualan_items', function (Blueprint $table) {
            $table->renameColumn('transaksi_id', 'penjualan_id');
        });
    }

    public function down(): void
    {
        // Kembalikan ke struktur semula jika di-rollback
        Schema::table('penjualan_items', function (Blueprint $table) {
            $table->renameColumn('penjualan_id', 'transaksi_id');
        });

        Schema::rename('penjualan_items', 'transaksi_items');
        Schema::rename('penjualans', 'transaksis');
    }
};
