<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        // Halaman Kelola Admin mengambil SEMUA produk (On maupun Off)
        $produks = Produk::all();

        // FIX SINKRON DOSPEM: Pisahkan kategori menggunakan kategori_id relasi baru
        $menuUtama = Produk::whereIn('kategori_id', [1, 2])->get();
        $listTopping = Produk::where('kategori_id', 3)->get();

        return view('produk.index', compact('produks', 'menuUtama', 'listTopping'));
    }

    public function create()
    {
        return view('produk.create');
    }

    // FIX SINKRON DOSPEM: Validasi & simpan menggunakan kategori_id integer
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kategori_id' => 'required|integer|in:1,2,3', // Menggantikan teks string lama
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $variants = [];
        if ($request->has('variant_types')) {
            foreach ($request->variant_types as $type) {
                $variants[$type] = [
                    'harga' => (int) ($request->variant_price[$type] ?? 0),
                    'stok' => (int) ($request->variant_stock[$type] ?? 0)
                ];
            }
        }

        $hargaFinal = count($variants) > 0 ? reset($variants)['harga'] : ($request->harga ?? 0);
        $stokFinal = count($variants) > 0 ? array_sum(array_column($variants, 'stok')) : ($request->stok ?? 999);

        Produk::create([
            'nama' => $request->nama,
            'kategori_id' => $request->kategori_id, // Menggunakan ID relasi baru
            'deskripsi' => $request->deskripsi,
            'variants' => $variants,
            'foto' => $request->hasFile('foto') ? $request->file('foto')->store('produk', 'public') : null,
            'harga' => $hargaFinal,
            'stok' => $stokFinal,
        ]);

        return redirect()->route('produk.index')->with('success', 'Menu berhasil ditambah!');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    // FIX SINKRON DOSPEM: Validasi & update menggunakan kategori_id integer
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'kategori_id' => 'required|integer|in:1,2,3', // Menggantikan teks string lama
            'deskripsi' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $produk = Produk::findOrFail($id);

        // Buat array data baru untuk di-update secara massal
        $data = [
            'nama' => $request->nama,
            'kategori_id' => $request->kategori_id, // Menggunakan ID relasi baru
            'deskripsi' => $request->deskripsi,
        ];

        $variants = [];
        if ($request->has('variant_types')) {
            foreach ($request->variant_types as $type) {
                $variants[$type] = [
                    'harga' => (int) ($request->variant_price[$type] ?? 0),
                    'stok' => (int) ($request->variant_stock[$type] ?? 0)
                ];
            }
            $data['variants'] = $variants;
            $data['harga'] = count($variants) > 0 ? reset($variants)['harga'] : ($request->harga ?? 0);
            $data['stok'] = count($variants) > 0 ? array_sum(array_column($variants, 'stok')) : ($request->stok ?? 999);
        } else {
            $data['variants'] = null;
            $data['harga'] = $request->harga ?? 0;
            $data['stok'] = $request->stok ?? ($produk->stok > 0 ? $produk->stok : 999);
        }

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Menu berhasil dipindahkan ke ruang arsip!');
    }

    public function arsip()
    {
        $produksTerarsip = Produk::onlyTrashed()->get();
        return view('produk.arsip', compact('produksTerarsip'));
    }

    public function restore($id)
    {
        $produk = Produk::onlyTrashed()->findOrFail($id);
        $produk->restore();

        return redirect()->route('produk.arsip')->with('success', 'Menu berhasil dikembalikan ke daftar aktif!');
    }

    public function toggleStatus($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->stok = $produk->stok > 0 ? 0 : 999;
        $produk->save();

        return response()->json(['success' => true, 'new_stok' => $produk->stok]);
    }

    public function createTopping()
    {
        return view('produk.create_topping');
    }

    // FIX SINKRON DOSPEM: Untuk pembuatan topping otomatis dikunci ke kategori_id = 3
    public function storeTopping(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'is_tersedia' => 'required|boolean',
        ]);

        Produk::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kategori_id' => 3, // Otomatis mengarah ke ID Kategori Topping
            'stok' => $request->is_tersedia ? 999 : 0,
            'deskripsi' => '-',
        ]);

        return redirect()->route('produk.index')->with('success', 'Topping baru berhasil ditambahkan!');
    }
}
