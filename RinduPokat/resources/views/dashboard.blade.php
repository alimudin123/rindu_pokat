<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Analisis') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border-l-4 border-blue-500 transition hover:shadow-md">
                        <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Menu</h3>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalProduk ?? 0 }} Produk</p>
                        <span class="text-[11px] text-gray-400 italic block mt-1">Aktif di Aplikasi</span>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border-l-4 border-purple-500 transition hover:shadow-md">
                        <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Transaksi Hari Ini</h3>
                        <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalTransaksiHariIni ?? 0 }} Kali</p>
                        <span class="text-[11px] text-gray-400 italic block mt-1">Nota terbit khusus hari ini</span>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border-l-4 border-green-500 transition hover:shadow-md">
                        <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Omzet Hari Ini</h3>
                        <p class="text-3xl font-extrabold text-green-600 mt-1">Rp {{ number_format($omzetHariIni ?? 0, 0, ',', '.') }}</p>
                        <span class="text-[11px] text-emerald-600 font-medium block mt-1">✨ Real-time Hari Ini</span>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <form action="{{ url()->current() }}" method="GET" class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                        <div>
                            <h4 class="text-sm font-extrabold text-gray-800 uppercase tracking-wider">🔥 Analisis Produk Terlaris (Best Seller)</h4>
                            <p class="text-xs text-gray-400 mt-0.5">Tentukan rentang tanggal bebas untuk melihat peringkat menu makanan & minuman.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-start lg:justify-end">
                            <div class="flex items-center gap-2">
                                <label for="start_date" class="text-xs font-bold text-gray-500 uppercase tracking-wide">Dari:</label>
                                <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                                    class="text-xs font-semibold text-gray-700 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition cursor-pointer">
                            </div>

                            <div class="flex items-center gap-2">
                                <label for="end_date" class="text-xs font-bold text-gray-500 uppercase tracking-wide">Sampai:</label>
                                <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                                    class="text-xs font-semibold text-gray-700 bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition cursor-pointer">
                            </div>

                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2.5 rounded-lg shadow-sm hover:shadow-md transition duration-200 tracking-wider uppercase whitespace-nowrap">
                                Filter Data
                            </button>
                        </div>
                    </form>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 w-full">

                    <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border-l-4 border-emerald-500">
                        <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-100">
                            <h3 class="text-gray-800 text-sm font-extrabold uppercase tracking-wider flex items-center gap-2">
                                🍹 Best Seller - Minuman
                            </h3>
                            <span class="text-[10px] bg-emerald-100 text-emerald-700 font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide">Top 5</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                        <th class="px-4 py-3">Nama Menu Minuman</th>
                                        <th class="px-4 py-3 text-center w-32">Total Terjual</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($minumanBestSeller as $item)
                                    <tr class="hover:bg-gray-50/70 transition text-sm">
                                        <td class="px-4 py-3.5 font-bold text-gray-700">
                                            {{ $item->produk->nama ?? 'Menu Minuman' }}
                                        </td>
                                        <td class="px-4 py-3.5 text-center">
                                            <span class="inline-block bg-emerald-50 text-emerald-700 font-extrabold px-3 py-1 rounded-md text-xs border border-emerald-100">
                                                {{ $item->total_terjual }} Porsi
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-8 text-center text-gray-400 italic text-xs bg-gray-50/30">
                                            Belum ada data penjualan minuman untuk periode ini.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border-l-4 border-orange-500">
                        <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-100">
                            <h3 class="text-gray-800 text-sm font-extrabold uppercase tracking-wider flex items-center gap-2">
                                🍔 Best Seller - Makanan
                            </h3>
                            <span class="text-[10px] bg-orange-100 text-orange-700 font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wide">Top 5</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                        <th class="px-4 py-3">Nama Menu Makanan</th>
                                        <th class="px-4 py-3 text-center w-32">Total Terjual</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($makananBestSeller as $item)
                                    <tr class="hover:bg-gray-50/70 transition text-sm">
                                        <td class="px-4 py-3.5 font-bold text-gray-700">
                                            {{ $item->produk->nama ?? 'Menu Makanan' }}
                                        </td>
                                        <td class="px-4 py-3.5 text-center">
                                            <span class="inline-block bg-orange-50 text-orange-700 font-extrabold px-3 py-1 rounded-md text-xs border border-orange-100">
                                                {{ $item->total_terjual }} Porsi
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-8 text-center text-gray-400 italic text-xs bg-gray-50/30">
                                            Belum ada data penjualan makanan untuk periode ini.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>