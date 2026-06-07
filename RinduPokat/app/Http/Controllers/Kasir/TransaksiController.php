<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use App\Models\Pengeluaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Http\Controllers\Kasir\DashboardKasirController;

class TransaksiController extends Controller
{
    // 1. Tampilan Kasir POS Offline
    public function index()
    {
        $produks = Produk::where('stok', '>', 0)->get();
        return view('transaksi.index', compact('produks'));
    }

    // 2. Simpan Transaksi POS Kasir (URUTAN NOTA RESET PER HARI)
    public function store(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'nullable|string|max:255',
            'produk_id'    => 'required|array',
            'qty'          => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            $hariIni = Carbon::today()->format('Y-m-d');
            $formatTanggalNota = Carbon::today()->format('Ymd');

            $jumlahTransaksiHariIni = Transaksi::whereDate('created_at', $hariIni)->count();
            $nomorUrutBerikutnya = $jumlahTransaksiHariIni + 1;

            $kodeTransaksiPerHari = 'RP-' . $formatTanggalNota . '-' . str_pad($nomorUrutBerikutnya, 3, '0', STR_PAD_LEFT);

            $transaksi = Transaksi::create([
                'user_id'        => Auth::id(),
                'nama_pembeli'   => $request->nama_pembeli ?? 'Pelanggan Umum',
                'total_harga'    => 0,
                'status'         => 'selesai',
                'kode_transaksi' => $kodeTransaksiPerHari,
            ]);

            $totalHargaTransaksi = 0;

            foreach ($request->produk_id as $key => $produkId) {
                $qtyPesan = intval($request->qty[$key] ?? 1);
                $produk = Produk::find($produkId);

                if ($produk) {
                    $hargaSatuan = $produk->harga;
                    $subtotalItem = $hargaSatuan * $qtyPesan;
                    $totalHargaTransaksi += $subtotalItem;

                    TransaksiItem::create([
                        'penjualan_id' => $transaksi->id,
                        'produk_id'    => $produkId,
                        'text_id'      => null,
                        'jumlah'       => $qtyPesan,
                        'subtotal'     => $subtotalItem,
                    ]);
                }
            }

            $transaksi->update([
                'total_harga' => $totalHargaTransaksi
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi Rindu Pokat Berhasil Diproses!',
                'transaksi_id' => $transaksi->id,
                'kode_transaksi' => $transaksi->kode_transaksi,
                'redirect_url' => route('riwayat.harian')
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    // 3. Riwayat Transaksi Harian
    public function riwayat()
    {
        $riwayat = Transaksi::whereDate('created_at', Carbon::today())
            ->with('items.produk')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalHariIni = Transaksi::whereDate('created_at', Carbon::today())->sum('total_harga');
        $totalNotaHariIni = Transaksi::whereDate('created_at', Carbon::today())->count();

        return view('kasir.riwayat', compact('riwayat', 'totalHariIni', 'totalNotaHariIni'));
    }

    // 4. Laporan Berbasis Grup Tanggal
    public function laporan(Request $request)
    {
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
        } else {
            $startDate = Carbon::now()->toDateString();
            $endDate = Carbon::now()->toDateString();
        }

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $transaksisPaginator = Transaksi::with(['items.produk', 'user'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $transaksisGrouped = $transaksisPaginator->groupBy(function ($item) {
            return $item->created_at->format('Y-m-d');
        });

        $totalOmzet = Transaksi::whereBetween('created_at', [$start, $end])->sum('total_harga');
        $totalPengeluaran = Pengeluaran::whereBetween('tanggal', [$startDate, $endDate])->sum('nominal');
        $labaBersih = $totalOmzet - $totalPengeluaran;

        return view('transaksi.laporan', [
            'transaksis' => $transaksisPaginator,
            'groupedTransaksis' => $transaksisGrouped,
            'totalOmzet' => $totalOmzet,
            'totalPengeluaran' => $totalPengeluaran,
            'labaBersih' => $labaBersih,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }

    // 5. Dashboard Statistik Toko
    public function dashboard(Request $request)
    {
        $user = Auth::user();

        if ($user->email == 'admin@gmail.com' || $user->role == 'kasir') {
            return app(DashboardKasirController::class)->index($request);
        }

        $totalProduk = Produk::count();
        $totalTransaksi = Transaksi::where('user_id', $user->id)->count();
        $totalOmzet = Transaksi::where('user_id', $user->id)->sum('total_harga');

        $produks = Produk::where('stok', '>', 0)->get();

        $startDate = $request->get('start_date', Carbon::now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->toDateString());

        $minumanBestSeller = TransaksiItem::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'))
            ->whereHas('produk', function ($query) {
                $query->where('kategori_id', 1);
            })
            ->groupBy('produk_id')->orderBy('total_terjual', 'desc')->with('produk')->take(5)->get();

        $makananBestSeller = TransaksiItem::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'))
            ->whereHas('produk', function ($query) {
                $query->where('kategori_id', 2);
            })
            ->groupBy('produk_id')->orderBy('total_terjual', 'desc')->with('produk')->take(5)->get();

        return view('dashboard', compact('produks', 'totalProduk', 'totalTransaksi', 'totalOmzet', 'minumanBestSeller', 'makananBestSeller', 'startDate', 'endDate'));
    }

    // 6. Cetak Nota PDF Struk
    public function cetak($id)
    {
        $transaksi = Transaksi::with(['items.produk', 'user'])->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('transaksi.nota', compact('transaksi'));
        return $pdf->stream('Nota-' . $transaksi->kode_transaksi . '.pdf');
    }

    // 7. INTEGRASI ONLINE
    public function pesananOnline()
    {
        $pesananOnline = Transaksi::whereIn('status', ['pending', 'proses'])
            ->with('items.produk')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('kasir.online', compact('pesananOnline'));
    }

    // 8. INTEGRASI ONLINE Konfirmasi
    public function konfirmasiPesananOnline($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['status' => 'selesai']);

        return redirect()->route('transaksi.online')->with('success', 'Pesanan online berhasil diterima!');
    }
}
