<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Analitik') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100 border-l-4 border-green-500">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Menu Aktif</h3>
                    <p class="text-3xl font-extrabold text-gray-900 mt-1">{{ $totalProduk }}</p>
                    <span class="text-[11px] text-gray-400 block mt-1">Menu tersedia di kasir & beranda</span>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100 border-l-4 border-indigo-500">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Nota Terbit Hari Ini</h3>
                    <p class="text-3xl font-extrabold text-indigo-600 mt-1">{{ $totalTransaksiHariIni }} Kali</p>
                    <span class="text-[11px] text-gray-400 block mt-1">Jumlah nota terbit khusus hari ini</span>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100 border-l-4 border-emerald-500">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Omzet Hari Ini</h3>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</p>
                    <span class="text-[11px] text-gray-400 block mt-1">Pendapatan kotor real-time</span>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100 mb-6">
                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            class="rounded-lg border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                            class="rounded-lg border-gray-200 text-sm focus:border-green-500 focus:ring-green-500">
                    </div>
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold px-4 py-2 rounded-lg text-sm transition shadow-sm">
                        🔍 Filter Analisis
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                    <h3 class="text-sm font-extrabold text-gray-800 uppercase tracking-wider mb-4">🥤 Top 5 Minuman Best Seller</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    <th class="py-2.5 px-3">Nama Menu</th>
                                    <th class="py-2.5 px-3 text-center">Total Terjual</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @forelse($minumanBestSeller as $item)
                                <tr>
                                    <td class="py-3 px-3 font-semibold text-gray-700">{{ $item->produk->nama ?? 'Menu' }}</td>
                                    <td class="py-3 px-3 text-center font-bold text-green-600">{{ $item->total_terjual }} Porsi</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="py-6 text-center text-gray-400 italic text-xs">Belum ada data di rentang tanggal ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 border border-gray-100">
                    <h3 class="text-sm font-extrabold text-gray-800 uppercase tracking-wider mb-4">🍫 Top 5 Makanan / Topping Terlaris</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    <th class="py-2.5 px-3">Nama Topping</th>
                                    <th class="py-2.5 px-3 text-center">Total Terjual</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @forelse($makananBestSeller as $item)
                                <tr>
                                    <td class="py-3 px-3 font-semibold text-gray-700">{{ $item->produk->nama ?? 'Topping' }}</td>
                                    <td class="py-3 px-3 text-center font-bold text-indigo-600">{{ $item->total_terjual }}x</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="py-6 text-center text-gray-400 italic text-xs">Belum ada data di rentang tanggal ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>