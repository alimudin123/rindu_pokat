<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pesanan Online Masuk - Rindu Pokat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 shadow-sm rounded-r-lg" role="alert">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100">
                <h4 class="text-md font-bold text-gray-700 mb-4 flex items-center gap-1.5">
                    📥 Antrean Pesanan Masuk (Butuh Konfirmasi)
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse($pesananOnline as $p)
                    <div class="border border-gray-200 bg-gray-50/50 rounded-xl p-4 flex flex-col justify-between shadow-sm hover:shadow transition">
                        <div>
                            <div class="flex justify-between items-center border-b border-gray-200 pb-2 mb-3">
                                <span class="font-mono text-xs font-bold text-blue-600">{{ $p->kode_transaksi }}</span>
                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded bg-orange-100 text-orange-700">
                                    {{ $p->status }}
                                </span>
                            </div>

                            <div class="text-xs space-y-1 mb-3">
                                <p class="text-gray-500">Pemesan: <span class="font-bold text-gray-800 text-sm block">{{ $p->nama_pembeli }}</span></p>
                                <p class="text-gray-400">Waktu Masuk: {{ $p->created_at->format('H:i') }} WITA</p>
                            </div>

                            <div class="bg-white rounded-lg p-3 border border-gray-100 text-xs mb-4 shadow-inner">
                                <p class="font-bold text-gray-500 uppercase tracking-wider text-[10px] mb-1.5">Pesanan Menu:</p>
                                <ul class="space-y-1">
                                    @foreach($p->items as $item)
                                    <li class="text-gray-700 flex justify-between">
                                        <span>• <strong class="text-gray-900">{{ $item->produk->nama ?? 'Menu' }}</strong> ({{ $item->jumlah }}x)</span>
                                        @if($item->catatan)
                                        <span class="block text-[10px] text-orange-600 font-semibold pl-2">+ {{ $item->catatan }}</span>
                                        @endif
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center pt-2 border-t border-gray-100 mb-3">
                                <span class="text-xs text-gray-400 font-medium">Total Tagihan:</span>
                                <span class="text-base font-extrabold text-green-700">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</span>
                            </div>

                            <form action="{{ route('transaksi.konfirmasi_online', $p->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg text-xs uppercase tracking-wider transition shadow-sm text-center">
                                    ✓ Terima & Selesaikan
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-10 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                        <p class="text-gray-400 italic text-sm">Belum ada pesanan online baru yang masuk saat ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>