<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua pengguna (Admin & Kasir).
     */
    public function index()
    {
        // Mengambil semua user untuk ditampilkan di tabel manajemen
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Menyimpan pengguna baru ke dalam sistem.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,kasir'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'Akun pengguna berhasil ditambahkan!');
    }

    /**
     * Memperbarui Role pengguna secara cepat.
     */
    public function updateRole(Request $request, $id)
    {
        // 1. Validasi input agar hanya menerima pilihan role yang sah
        $request->validate([
            'role' => 'required|in:admin,kasir,pelanggan',
        ]);

        // 2. Cari data user berdasarkan ID
        $user = \App\Models\User::findOrFail($id);

        // 3. Keamanan Ekstra: Cegah perubahan role untuk akun admin utama agar tidak terkunci sendiri
        if ($user->email == 'admin@gmail.com') {
            return redirect()->back()->with('error', 'Role Admin Utama tidak dapat diubah!');
        }

        // 4. Update langsung secara tegas ke database
        $user->role = $request->role;
        $user->save();

        return redirect()->back()->with('success', 'Role ' . $user->name . ' berhasil diperbarui menjadi ' . $user->role . '!');
    }

    /**
     * Menghapus pengguna dari sistem dengan proteksi admin utama.
     */
    public function destroy(User $user)
    {
        // Proteksi 1: Tidak bisa menghapus diri sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang Anda gunakan!');
        }

        // Proteksi 2: Tidak bisa menghapus Admin Utama (Super Admin)
        if ($user->email === 'admin@gmail.com') {
            return back()->with('error', 'Akun Admin Utama dilindungi sistem dan tidak dapat dihapus!');
        }

        $user->delete();

        return back()->with('success', 'Akun ' . $user->name . ' telah berhasil dihapus.');
    }
}
