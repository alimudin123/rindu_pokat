<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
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
        // 1. Ringkasan Statistik Utama Toko
        $totalTransaksi = Transaksi::count();

        // FIX SINKRON DOSPEM: Mengubah pengecekan teks 'kategori' menjadi 'kategori_id' murni (1 = Minuman, 2 = Makanan)
        $totalProduk = Produk::whereIn('kategori_id', [1, 2])
            ->where('stok', '>', 0)
            ->count();

        // Ambil tanggal harian berdasarkan objek Carbon secara presisi
        $hariIni = Carbon::today()->toDateString();

        // Omzet khusus Hari Ini (Real-time harian)
        $omzetHariIni = Transaksi::whereDate('created_at', $hariIni)->sum('total_harga');

        // Hitung jumlah nota yang terbit KHUSUS HARI INI saja
        $totalTransaksiHariIni = Transaksi::whereDate('created_at', $hariIni)->count();


        // 2. Filter Kalender Rentang Tanggal Bebas (Default: 1 bulan terakhir)
        $startDate = $request->get('start_date', Carbon::now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->toDateString());

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();


        // 3. Analisis Menu Minuman Terlaris (Best Seller)
        $minumanBestSeller = TransaksiItem::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'))
            ->whereHas('produk', function ($query) {
                // FIX SINKRON DOSPEM: Ganti pencarian kata 'minuman' ke ID angka 1
                $query->where('kategori_id', 1);
            })
            ->whereHas('transaksi', function ($query) use ($start, $end) {
                $query->whereBetween('created_at', [$start, $end]);
            })
            ->groupBy('produk_id')
            ->orderBy('total_terjual', 'desc')
            ->with('produk')
            ->take(5)
            ->get();


        // 4. Analisis Menu Makanan/Topping Terlaris
        $makananBestSeller = TransaksiItem::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'))
            ->whereHas('produk', function ($query) {
                // FIX SINKRON DOSPEM: Ganti pencarian kata 'makanan' ke ID angka 2
                $query->where('kategori_id', 2);
            })
            ->whereHas('transaksi', function ($query) use ($start, $end) {
                $query->whereBetween('created_at', [$start, $end]);
            })
            ->groupBy('produk_id')
            ->orderBy('total_terjual', 'desc')
            ->with('produk')
            ->take(5)
            ->get();


        // Kirim semua data analitik ke file view dashboard asli
        return view('dashboard', [
            'totalProduk' => $totalProduk,
            'totalTransaksi' => $totalTransaksi,
            'totalTransaksiHariIni' => $totalTransaksiHariIni,
            'omzetHariIni' => $omzetHariIni,
            'minumanBestSeller' => $minumanBestSeller,
            'makananBestSeller' => $makananBestSeller,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
}
