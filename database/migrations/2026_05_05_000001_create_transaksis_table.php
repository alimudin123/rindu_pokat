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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            // Tambahkan kolom user_id yang berelasi dengan tabel users
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('kode_transaksi')->nullable();
            $table->string('nama_pembeli')->nullable();
            $table->integer('total_harga');
            $table->string('status')->default('selesai'); // Kolom status yang kita bahas kemarin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
