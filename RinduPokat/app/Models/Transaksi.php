<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    // REVISI DOSPEM: Mengarahkan model Transaksi ke tabel baru 'penjualans'
    protected $table = 'penjualans';

    // Mempertahankan semua field asli bawaan aplikasi kamu agar tidak eror
    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'total_harga',
        'nama_pembeli',
        'status'
    ];

    // REVISI DOSPEM: Menyesuaikan foreign key ke 'penjualan_id' di tabel items
    public function items()
    {
        return $this->hasMany(TransaksiItem::class, 'penjualan_id');
    }

    // Mempertahankan relasi ke user/kasir asli milikmu
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
