<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // <-- Pastikan namespace Carbon di-import di atas

class KeranjangController extends Controller
{
    /**
     * Menampilkan halaman keranjang belanja.
     */
    public function index()
    {
        return view('keranjang.index');
    }

    /**
     * Memproses checkout pesanan dari pelanggan.
     */
    public function checkout(Request $request)
    {
        // Gunakan Database Transaction agar aman dari data corrupt
        DB::beginTransaction();
        try {
            // 1. Tangkap data kiriman dari JavaScript
            $items = $request->items;

            if (empty($items)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keranjang belanja kamu kosong!'
                ], 400);
            }

            // FIX LOGIKA URUTAN PER HARI KHUSUS ONLINE ORDER:
            $hariIni = Carbon::today()->format('Y-m-d');
            $formatTanggalNota = Carbon::today()->format('Ymd');

            // Hitung jumlah transaksi (baik offline maupun online) yang sudah masuk hari ini
            $jumlahTransaksiHariIni = Transaksi::whereDate('created_at', $hariIni)->count();
            $nomorUrutBerikutnya = $jumlahTransaksiHariIni + 1;

            // Susun nomor kode transaksi harian (Contoh: RP-20260523-001)
            $kodeTransaksiPerHari = 'RP-' . $formatTanggalNota . '-' . str_pad($nomorUrutBerikutnya, 3, '0', STR_PAD_LEFT);

            // 2. Membuat Transaksi Induk Baru di Database
            $transaksi = Transaksi::create([
                'user_id' => Auth::id(),
                'nama_pembeli' => Auth::user()->name,
                'total_harga' => $request->total_harga,
                'status' => 'pending', // Menunggu konfirmasi kasir
                'kode_transaksi' => $kodeTransaksiPerHari, // Menggunakan kode urutan harian baru
            ]);

            // 3. Menyimpan Detail Item Produk ke Tabel Anak (TransaksiItem)
            foreach ($items as $item) {
                $produkId = $item['id'];
                $qtyPesan = isset($item['qty']) ? intval($item['qty']) : 1;
                $hargaSatuan = isset($item['harga']) ? intval($item['harga']) : 0;

                // Hitung subtotal item secara mandiri
                $subtotalItem = $hargaSatuan * $qtyPesan;

                TransaksiItem::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id'    => $produkId,
                    'jumlah'       => $qtyPesan,
                    'subtotal'     => $subtotalItem,
                ]);
            }

            DB::commit(); // Simpan permanen ke database

            // 4. Respon Sukses JSON untuk Ditangkap JavaScript Front-End
            return response()->json([
                'success' => true,
                'message' => 'Pesanan Rindu Pokat berhasil dibuat! Silakan selesaikan pembayaran.',
                'redirect' => route('riwayat.index')
            ]);
        } catch (\Exception $e) {
            DB::rollback(); // Batalkan semua jika ada eror di tengah jalan

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pesanan: ' . $e->getMessage()
            ], 500);
        }
    }
}
