<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class PengeluaranController extends Controller
{
    // 1. Tampilkan Halaman Utama & Tabel Pengeluaran
    // 1. Tampilkan Halaman Utama & Tabel Pengeluaran
    public function index(Request $request)
    {
        // Fitur filter tanggal pengeluaran (Default: 1 bulan terakhir)
        $startDate = $request->get('start_date', Carbon::now()->subMonth()->toDateString());
        $endDate = $request->get('end_date', Carbon::now()->toDateString());

        // PERBAIKAN: Pastikan penulisan nama Model bersih tanpa backslash nyasar
        $pengeluarans = Pengeluaran::whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        // Hitung total pengeluaran sesuai filter tanggal
        $totalPengeluaran = Pengeluaran::whereBetween('tanggal', [$startDate, $endDate])->sum('nominal');

        return view('pengeluaran.index', compact('pengeluarans', 'totalPengeluaran', 'startDate', 'endDate'));
    }

    // 2. Tampilkan Form Tambah Pengeluaran
    public function create()
    {
        return view('pengeluaran.create');
    }

    // 3. Simpan Data Pengeluaran Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_pengeluaran' => 'required|string|max:255',
            'nominal'          => 'required|numeric|min:0',
            'tanggal'          => 'required|date',
            'catatan'          => 'nullable|string',
        ]);

        Pengeluaran::create($request->all());

        return redirect()->route('pengeluaran.index')->with('success', 'Catatan pengeluaran berhasil disimpan!');
    }

    // 4. Hapus Catatan Pengeluaran
    public function destroy($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index')->with('success', 'Catatan pengeluaran berhasil dihapus!');
    }
}
