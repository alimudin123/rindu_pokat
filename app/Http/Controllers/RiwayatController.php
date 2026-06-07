<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    /**
     * Menampilkan riwayat transaksi khusus untuk Pelanggan (Pembeli).
     */
    public function index()
    {
        $user = Auth::user();

        // JALUR 1: Jika Kasir atau Admin kesasar membuka halaman ini,
        // berikan hak akses global agar mereka tetap bisa melihat seluruh datanya.
        if ($user->email == 'admin@gmail.com' || $user->role == 'kasir') {
            $riwayat = Transaksi::with(['items.produk', 'user'])
                ->orderBy('created_at', 'desc') // <--- PENGURUTAN NOTA TERBARU KASIR
                ->paginate(10);

            return view('riwayat.index', compact('riwayat'));
        }

        // JALUR 2: Jika Pembeli asli, kunci data hanya milik dirinya sendiri agar aman
        $riwayat = Transaksi::with(['items.produk'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc') // <--- PENGURUTAN NOTA TERBARU PELANGGAN
            ->paginate(10);

        return view('riwayat.index', compact('riwayat'));
    }
}
