<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Belanja Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 p-6">

                <div class="mb-5">
                    <h3 class="text-sm font-extrabold text-gray-800 uppercase tracking-wider">📜 Catatan Belanja Pembeli</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Daftar lengkap riwayat pembelian menu makanan dan minuman kamu di Rindu Pokat.</p>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                <th class="px-6 py-3.5">Waktu Transaksi</th>
                                <th class="px-6 py-3.5">Kode Nota</th>
                                <th class="px-6 py-3.5">Detail Menu & Porsi</th>
                                <th class="px-6 py-3.5 text-center">Total Bayar</th>
                                <th class="px-6 py-3.5 text-center">Status Pesanan</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($riwayat as $transaksi)
                            <tr class="hover:bg-gray-50/80 transition duration-150">
                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap font-medium">
                                    {{ $transaksi->created_at->translatedFormat('d F Y, H:i') }} WITA
                                </td>
                                <td class="px-6 py-4 text-sm font-mono font-bold text-indigo-600 whitespace-nowrap tracking-wide">
                                    {{ $transaksi->kode_transaksi }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-2">
                                        @foreach($transaksi->items as $item)
                                        <div class="text-sm leading-relaxed">
                                            <span class="font-bold text-gray-800">{{ $item->produk->nama ?? 'Menu Rindu Pokat' }}</span>
                                            <span class="text-gray-400 font-extrabold text-xs ml-1 bg-gray-100 px-2 py-0.5 rounded">{{ $item->jumlah }}x</span>
                                            @if($item->catatan)
                                            <div class="mt-1 pl-2">
                                                <span class="inline-block bg-orange-50 text-orange-700 text-[10px] font-bold px-2 py-0.5 rounded-md border border-orange-100/70 shadow-sm">➕ Extra: {{ $item->catatan }}</span>
                                            </div>
                                            @endif
                                        </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center font-extrabold text-green-700 text-sm whitespace-nowrap">
                                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center whitespace-nowrap">
                                    @if(($transaksi->status ?? 'selesai') === 'selesai')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-extrabold border border-green-200/60 shadow-sm uppercase tracking-wider text-[10px]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>Selesai
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 rounded-full text-xs font-extrabold border border-amber-200/60 shadow-sm uppercase tracking-wider text-[10px]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-bounce"></span>Proses
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic text-sm bg-gray-50/40 rounded-b-xl">
                                    <div class="text-3xl mb-2">🛍️</div>Kamu belum memiliki riwayat transaksi belanja.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($riwayat, 'links'))
                <div class="mt-5 shadow-sm p-2 bg-gray-50 rounded-xl border border-gray-100">
                    {{ $riwayat->links() }}
                </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>