<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardKasirController extends Controller
{
    public function index(Request $request)
    {
        // 1. Statistik Blok Atas
        // SINKRONISASI: Hanya menghitung menu yang aktif/tersedia (stok lebih dari 0)
        $totalProduk = Produk::where('stok', '>', 0)->count();
        $totalTransaksi = Transaksi::count();

        // DISESUAIKAN: Nama variabel diubah jadi $omzetHariIni agar langsung terbaca oleh file View kamu
        $omzetHariIni = Transaksi::whereDate('created_at', Carbon::today())->sum('total_harga');

        // 2. Tangkap Input Rentang Tanggal Filter Best Seller (Default: 1 Bulan Terakhir)
        $startDate = $request->get('start_date', Carbon::now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->toDateString());

        // Konversi string ke Object Carbon untuk pencarian waktu penuh (00:00:00 s/d 23:59:59)
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        // 3. Ambil Data Best Seller Kategori MAKANAN (Berdasarkan Rentang Tanggal)
        $makananBestSeller = TransaksiItem::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'))
            ->whereHas('produk', function ($query) {
                $query->where('kategori', 'makanan');
            })
            ->whereHas('transaksi', function ($query) use ($start, $end) {
                $query->whereBetween('created_at', [$start, $end]);
            })
            ->groupBy('produk_id')
            ->orderBy('total_terjual', 'desc')
            ->with('produk')
            ->take(5)
            ->get();

        // 4. Ambil Data Best Seller Kategori MINUMAN (Berdasarkan Rentang Tanggal)
        $minumanBestSeller = TransaksiItem::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'))
            ->whereHas('produk', function ($query) {
                $query->where('kategori', 'minuman');
            })
            ->whereHas('transaksi', function ($query) use ($start, $end) {
                $query->whereBetween('created_at', [$start, $end]);
            })
            ->groupBy('produk_id')
            ->orderBy('total_terjual', 'desc')
            ->with('produk')
            ->take(5)
            ->get();

        // 5. Kirim seluruh data penting ke view dashboard kasir (Nama view disesuaikan dengan return aslimu)
        return view('kasir.dashboard', compact(
            'totalProduk',
            'totalTransaksi',
            'omzetHariIni',
            'makananBestSeller',
            'minumanBestSeller',
            'startDate',
            'endDate'
        ));
    }
}
