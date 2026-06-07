<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiItem extends Model
{
    // REVISI DOSPEM: Mengarahkan ke nama tabel penjualan yang baru
    protected $table = 'penjualan_items';

    // Menyesuaikan isi fillable asli dengan foreign key baru (tanpa catatan karena di model aslimu tidak ada)
    protected $fillable = [
        'penjualan_id', // Menggantikan transaksi_id
        'produk_id',
        'jumlah',
        'subtotal',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    // REVISI DOSPEM: Relasi balik ke model Transaksi menggunakan penjualan_id
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'penjualan_id');
    }
}
