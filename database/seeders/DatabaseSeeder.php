<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. OTOMATIS BULATKAN AKUN ADMIN UTAMA
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // Mencegah duplikat jika email sudah ada
            [
                'name' => 'Admin Rindu Pokat',
                'password' => Hash::make('admin123'), // Mengamankan password dengan enkripsi Laravel
                'role' => 'admin',
            ]
        );

        // 2. OTOMATIS BULATKAN AKUN KASIR INTERNAL
        User::updateOrCreate(
            ['email' => 'kasir@gmail.com'], // Mencegah duplikat jika email sudah ada
            [
                'name' => 'Kasir Toko',
                'password' => Hash::make('kasir123'), // Mengamankan password dengan enkripsi Laravel
                'role' => 'kasir',
            ]
        );
    }
}
