<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Transaksi') }} - {{ date('d M Y') }}
        </h2>
    </x-slot>

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm mb-4 font-semibold text-sm">
        {{ session('success') }}
    </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm rounded-xl p-6 mb-6 border-l-4 border-orange-500">
                <h3 class="text-gray-500 text-sm font-medium uppercase">Total Pemasukan Hari Ini</h3>
                <p class="text-3xl font-bold text-orange-600">Rp {{ number_format($totalHariIni ?? 0, 0, ',', '.') }}</p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 p-6">

                <div class="mb-5">
                    <h3 class="text-sm font-extrabold text-gray-800 uppercase tracking-wider">📊 Manajemen Riwayat Nota Kasir</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Otoritas Kasir/Admin untuk meninjau pesanan global khusus hari ini dan mencetak ulang struk penjualan.</p>
                </div>

                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left border-collapse table-fixed" style="min-width: 800px;">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                <th class="px-6 py-3.5" style="width: 18%;">Waktu</th>
                                <th class="px-6 py-3.5" style="width: 18%;">Kode Nota</th>
                                <th class="px-6 py-3.5" style="width: 15%;">Nama Pembeli</th>
                                <th class="px-6 py-3.5" style="width: 24%;">Pesanan Items</th>
                                <th class="px-6 py-3.5 text-center" style="width: 15%;">Total Bayar</th>
                                <th class="px-6 py-3.5 text-center" style="width: 10%;">Aksi Nota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse($riwayat as $t)
                            <tr class="hover:bg-gray-50/80 transition duration-150">
                                <td class="px-6 py-4 text-xs text-gray-600 font-medium">
                                    {{ $t->created_at->format('d M Y, H:i') }} WITA
                                <td class="px-6 py-4 text-sm font-mono font-bold text-indigo-600">
                                    RP-{{ $t->id }}
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-700 text-capitalize">
                                    {{ $t->nama_pembeli ? $t->nama_pembeli : 'Umum' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        @foreach($t->items as $item)
                                        <div class="text-xs text-gray-600">
                                            <span class="font-bold text-gray-800">{{ $item->produk->nama ?? 'Menu' }}</span>
                                            <span class="font-medium text-gray-400">({{ $item->jumlah }}x)</span>
                                            @if($item->catatan)
                                            <span class="block text-[10px] text-orange-600 font-semibold pl-2">+ {{ $item->catatan }}</span>
                                            @endif
                                        </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center font-extrabold text-green-700 text-sm">
                                    Rp {{ number_format($t->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button onclick="bukaModalStruk({{ json_encode($t) }}, {{ json_encode($t->items) }})"
                                        class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-xs hover:bg-indigo-700 shadow-sm transition font-bold uppercase tracking-wider">
                                        Lihat Struk
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-400 italic text-sm">Belum ada transaksi terekam hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <div id="modalNota" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-sm w-full p-6 overflow-hidden border border-gray-100">
            <div id="area-nota-cetak" class="bg-white p-4 border border-gray-200 rounded-lg font-mono text-xs text-black" style="width: 100%; max-height: 400px; overflow-y: auto;">
                <div class="text-center mb-2">
                    <span class="text-sm font-extrabold block uppercase tracking-wide">RINDU POKAT</span>
                    <span class="text-[10px] block text-gray-500 font-medium">Nikmatnya Alpukat Kocok</span>
                </div>
                <div class="border-t border-dashed border-black my-2"></div>
                <div class="space-y-0.5 text-[11px]">
                    <div>Nota : <span id="nota-kode" class="font-bold"></span></div>
                    <div>Waktu : <span id="nota-waktu"></span></div>
                    <div>Cust : <span id="nota-kasir"></span></div>
                </div>
                <div class="border-t border-dashed border-black my-2"></div>
                <table class="w-full text-left text-[11px] border-collapse">
                    <tbody id="nota-items"></tbody>
                </table>
                <div class="border-t border-dashed border-black my-2"></div>
                <div class="flex justify-between font-extrabold text-sm tracking-wide">
                    <span>TOTAL</span>
                    <span id="nota-total" class="text-green-700"></span>
                </div>
            </div>
            <div class="mt-5 flex gap-3">
                <button onclick="cetakNotaKonten()" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm text-xs uppercase tracking-wider transition">🖨️ Print</button>
                <button onclick="tutupModalStruk()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-2 px-4 rounded-lg text-xs uppercase tracking-wider transition">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function bukaModalStruk(transaksi, items) {
            document.getElementById('nota-kode').innerText = transaksi.kode_transaksi ? transaksi.kode_transaksi : 'RP-' + transaksi.id;
            const tgl = new Date(transaksi.created_at);
            document.getElementById('nota-waktu').innerText = tgl.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            }) + ' ' + tgl.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            }) + ' WITA';
            document.getElementById('nota-kasir').innerText = transaksi.nama_pembeli ? transaksi.nama_pembeli : 'Pelanggan Umum';
            document.getElementById('nota-total').innerText = 'Rp ' + parseInt(transaksi.total_harga).toLocaleString('id-ID');

            const containerItems = document.getElementById('nota-items');
            containerItems.innerHTML = '';
            items.forEach(item => {
                let namaMenu = item.produk ? item.produk.nama : 'Menu Rindu Pokat';
                let qty = item.jumlah;
                let harga = item.produk ? parseInt(item.produk.harga) : 0;
                let sub = parseInt(item.subtotal) || (qty * harga);
                containerItems.innerHTML += `
                    <tr><td colspan="2" class="font-bold pt-1.5">${namaMenu}</td></tr>
                    <tr>
                        <td class="text-gray-500">${qty} x Rp ${harga.toLocaleString('id-ID')}</td>
                        <td class="text-right font-bold text-gray-800">Rp ${sub.toLocaleString('id-ID')}</td>
                    </tr>
                `;
            });
            document.getElementById('modalNota').classList.remove('hidden');
        }

        function tutupModalStruk() {
            document.getElementById('modalNota').classList.add('hidden');
        }

        function cetakNotaKonten() {
            const kontenNota = document.getElementById('area-nota-cetak').innerHTML;
            const originalBody = document.body.innerHTML;
            document.body.innerHTML = `<style>@page { size: 58mm auto; margin: 0; } body { font-family: 'Courier New', monospace; width: 54mm; margin: 0 auto; padding: 10px; background: white; color: black; }</style><div>${kontenNota}</div>`;
            window.print();
            document.body.innerHTML = originalBody;
            window.location.reload();
        }
    </script>
</x-app-layout>