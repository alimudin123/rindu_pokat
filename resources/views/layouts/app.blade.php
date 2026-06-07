<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Rindu Pokat</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900">
    <div class="min-h-screen bg-gray-100 flex">

        <aside class="w-72 bg-white shadow-md border-r min-h-screen hidden md:block flex-shrink-0">
            <div class="p-6 border-b">
                <a href="{{ url('/') }}" class="group block">
                    <h2 class="text-2xl font-bold text-green-600 group-hover:text-green-700 transition-colors">
                        🥑 Rindu Pokat
                    </h2>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mt-1 flex items-center gap-1 group-hover:text-gray-700">
                        Sistem Informasi
                        <span class="opacity-0 group-hover:opacity-100 transition-opacity text-[10px]">
                            &rarr; Ke Beranda
                        </span>
                    </p>
                </a>
            </div>

            <nav class="mt-6 px-4 space-y-1">
                {{-- ====================================================================== --}}
                {{-- BLOK SIDEBAR BERDASARKAN ROLE (MURNI ADMIN & KASIR SAJA)                --}}
                {{-- ====================================================================== --}}
                @if(Auth::user()->email == 'admin@gmail.com')
                {{-- 1. MENU KHUSUS ADMIN --}}
                <p class="text-xs font-semibold text-gray-400 uppercase px-3 mb-2">Utama (Admin)</p>
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="w-full justify-start py-2 border-none">
                    📊 Dashboard
                </x-nav-link>

                <p class="text-xs font-semibold text-gray-400 uppercase px-3 mt-6 mb-2">Manajemen Data</p>
                <x-nav-link :href="route('produk.index')" :active="request()->routeIs('produk.index')" class="w-full justify-start py-2 border-none">
                    🥑 Kelola Produk
                </x-nav-link>

                <x-nav-link :href="route('pengeluaran.index')" :active="request()->routeIs('pengeluaran.index*')" class="w-full justify-start py-2 border-none">
                    💸 Kelola Pengeluaran
                </x-nav-link>

                <x-nav-link :href="route('riwayat.harian')" :active="request()->routeIs('riwayat.harian')" class="w-full justify-start py-2 border-none">
                    🕒 Riwayat Transaksi Harian
                </x-nav-link>

                <p class="text-xs font-semibold text-gray-400 uppercase px-3 mt-6 mb-2">Laporan</p>
                <x-nav-link :href="route('laporan.index')" :active="request()->routeIs('laporan.index')" class="w-full justify-start py-2 border-none">
                    📋 Laporan Penjualan
                </x-nav-link>

                @elseif(Auth::user()->role == 'kasir')
                {{-- 2. MENU KHUSUS KASIR --}}
                <p class="text-xs font-semibold text-gray-400 uppercase px-3 mb-2">Menu Kasir</p>
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="w-full justify-start py-2 border-none">
                    📊 Dashboard
                </x-nav-link>
                <x-nav-link :href="route('transaksi.index')" :active="request()->routeIs('transaksi.index')" class="w-full justify-start py-2 border-none">
                    🛒 Kasir Offline
                </x-nav-link>
                <x-nav-link :href="route('riwayat.harian')" :active="request()->routeIs('riwayat.harian')" class="w-full justify-start py-2 border-none">
                    🕒 Riwayat Transaksi Harian
                </x-nav-link>
                @endif
            </nav>
        </aside>

        <div class="flex-1 overflow-y-auto flex flex-col min-h-screen">
            @include('layouts.navigation')

            @isset($header)
            <header class="bg-white shadow border-b border-gray-100">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
            @endisset

            <main class="p-8 flex-1">
                {{ $slot }}
            </main>
        </div>

    </div>
</body>

</html>