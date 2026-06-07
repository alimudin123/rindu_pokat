<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Transaksi Hari Ini') }} - {{ date('d M Y') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Ringkasan Cepat -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6 border-l-4 border-orange-500">
                <h3 class="text-gray-500 text-sm font-medium uppercase">Total Pemasukan Hari Ini</h3>
                <p class="text-3xl font-bold text-orange-600">Rp {{ number_format($totalHariIni, 0, ',', '.') }}</p>
            </div>

            <!-- Tabel Riwayat -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="py-3 px-4">Jam</th>
                                <th class="py-3 px-4">Kode</th>
                                <th class="py-3 px-4">Pembeli</th>
                                <th class="py-3 px-4">Pesanan</th>
                                <th class="py-3 px-4 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $item)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-3 px-4 text-sm">{{ $item->created_at->format('H:i') }} WIB</td>
                                <td class="py-3 px-4 font-mono text-xs text-blue-600">{{ $item->kode_transaksi }}</td>
                                <td class="py-3 px-4">{{ $item->nama_pembeli }}</td>
                                <td class="py-3 px-4 text-xs">
                                    @foreach($item->items as $detail)
                                    <span class="block">• {{ $detail->produk->nama ?? 'Menu Tidak Tersedia' }} ({{ $detail->jumlah }})</span>
                                    @endforeach
                                </td>
                                <td class="py-3 px-4 text-right font-bold text-green-600">
                                    Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-gray-500 italic">Belum ada transaksi masuk hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>