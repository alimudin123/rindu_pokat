<?php

use App\Http\Controllers\Kasir\TransaksiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Kasir\DashboardKasirController;
use App\Http\Controllers\PengeluaranController;
use Illuminate\Support\Facades\Route;

// 1. Route Halaman Utama (Landing Page)
Route::get('/', function () {
    $produks = App\Models\Produk::all();
    return view('welcome', compact('produks'));
});

// =========================================================================
// REVISI DOSPEM: TABRAK & MATIKAN AKSES REGISTER SECARA TOTAL
// =========================================================================
Route::get('/register', function () {
    return abort(404); // Paksa lempar ke halaman 404 Not Found
});
Route::post('/register', function () {
    return abort(404);
});
// =========================================================================

// 2. Grup Route Middleware Auth (Semua Fitur yang Butuh Login)
Route::middleware(['auth', 'verified'])->group(function () {

    // --- FITUR DASHBOARD (MURNI UNTUK ADMIN & KASIR OFFLINE) ---
    Route::get('/dashboard', function () {
        // Karena pelanggan online dihapus, rute langsung memanggil index analitik dashboard kasir
        return app(DashboardKasirController::class)->index(request());
    })->name('dashboard');


    // --- MANAJEMEN USER (Admin Only) ---
    Route::resource('users', UserController::class);
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');


    // --- MANAJEMEN PRODUK & TOPPING ---
    Route::get('/produk/arsip', [ProdukController::class, 'arsip'])->name('produk.arsip');
    Route::patch('/produk/{id}/restore', [ProdukController::class, 'restore'])->name('produk.restore');
    Route::get('/topping/create', [ProdukController::class, 'createTopping'])->name('topping.create');
    Route::post('/topping/store', [ProdukController::class, 'storeTopping'])->name('topping.store');
    Route::patch('/produk/{id}/toggle-status', [ProdukController::class, 'toggleStatus'])->name('produk.toggleStatus');

    // Rute Resource Produk Utama diletakkan di paling bawah agar tidak memicu bentrok 'show'
    Route::resource('produk', ProdukController::class);


    // --- MANAJEMEN PENGELUARAN (Admin Only) ---
    Route::resource('pengeluaran', PengeluaranController::class);


    // --- TRANSAKSI POS KASIR OFFLINE ---
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/cetak/{id}', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');


    // --- REKAP & LAPORAN PENJUALAN KASIR (GLOBAL) ---
    Route::get('/riwayat-harian', [TransaksiController::class, 'riwayat'])->name('riwayat.harian');
    Route::get('/laporan', [TransaksiController::class, 'laporan'])->name('laporan.index');


    // --- PROFILE USER MANAGEMENT ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
