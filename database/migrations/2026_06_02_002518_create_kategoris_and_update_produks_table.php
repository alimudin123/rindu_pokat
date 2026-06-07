<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat MASTER TABEL KATEGORI terpisah
        Schema::create('kategoris', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('nama_kategori'); // Tempat menampung teks: minuman, makanan, topping
            $blueprint->timestamps();
        });

        // 2. Isi data default ke tabel kategoris secara otomatis agar aplikasi tidak kosong
        DB::table('kategoris')->insert([
            ['id' => 1, 'nama_kategori' => 'minuman', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nama_kategori' => 'makanan', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nama_kategori' => 'topping', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Modifikasi tabel produks: Tambah foreign key kategori_id, lalu hapus kolom kategori string lama
        Schema::table('produks', function (Blueprint $blueprint) {
            // Pasang kategori_id integer, letakkan setelah kolom id utama, default mengarah ke minuman (1)
            $blueprint->foreignId('kategori_id')->default(1)->after('id')->constrained('kategoris')->onDelete('cascade');
        });

        // Sinkronisasi data lama: Ubah nilai kategori_id berdasarkan teks kategori lama sebelum dihapus
        DB::statement("UPDATE produks SET kategori_id = 1 WHERE kategori = 'minuman'");
        DB::statement("UPDATE produks SET kategori_id = 2 WHERE kategori = 'makanan'");
        DB::statement("UPDATE produks SET kategori_id = 3 WHERE kategori = 'topping'");

        // Setelah datanya aman disinkronkan ke kategori_id, baru kita hapus kolom teks lama
        Schema::table('produks', function (Blueprint $blueprint) {
            $blueprint->dropColumn('kategori');
        });
    }

    public function down(): void
    {
        // Kembalikan struktur jika di-rollback
        Schema::table('produks', function (Blueprint $blueprint) {
            $blueprint->enum('kategori', ['minuman', 'makanan', 'topping'])->after('stok');
        });

        Schema::table('produks', function (Blueprint $blueprint) {
            $blueprint->dropForeign(['kategori_id']);
            $blueprint->dropColumn('kategori_id');
        });

        Schema::dropIfExists('kategoris');
    }
};
