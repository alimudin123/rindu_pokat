<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produk extends Model
{
    use HasFactory, SoftDeletes; // Mempertahankan SoftDeletes untuk fitur arsip produk kamu

    // Tambahkan kategori_id ke dalam fillable agar bisa diisi massal lewat Controller
    protected $fillable = [
        'nama',
        'kategori_id', // Membaca relasi master kategori baru
        'harga',
        'stok',
        'foto',
        'variants',
        'deskripsi'
    ];

    protected $casts = [
        'variants' => 'array',
    ];

    protected $attributes = [
        'variants' => '[]',
    ];

    // Relasi ke item transaksi penjualan
    public function items()
    {
        return $this->hasMany(TransaksiItem::class);
    }

    // REVISI DOSPEM: Relasi Produk menginduk ke Master Kategori (Foreign Key)
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
