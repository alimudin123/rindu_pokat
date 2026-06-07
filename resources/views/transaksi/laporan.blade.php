<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Penjualan Rindu Pokat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- KOTAK STATISTIK UTAMA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-5 border-l-4 border-green-500">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Transaksi</h3>
                    <!-- FIX: Menggunakan count biasa karena data ditarik secara get() koleksi utuh -->
                    <!--  KODE BARU: DIJAMIN AMAN DAN ANTI EROR -->
                    <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $transaksis->count() }}</p>
                    <span class="text-[10px] text-gray-400 italic block mt-0.5">Nota Terbit Sesuai Filter</span>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-5 border-l-4 border-blue-500">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Omzet</h3>
                    <p class="text-2xl font-extrabold text-blue-600 mt-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
                    <span class="text-[10px] text-gray-400 italic block mt-0.5">Pemasukan Kotor Toko</span>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-5 border-l-4 border-red-500">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Pengeluaran</h3>
                    <p class="text-2xl font-extrabold text-red-600 mt-1">Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</p>
                    <span class="text-[10px] text-gray-400 italic block mt-0.5">Biaya Bahan Baku & Operasional</span>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-5 border-l-4 {{ ($labaBersih ?? 0) >= 0 ? 'border-emerald-500' : 'border-pink-600' }}">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Laba Bersih</h3>
                    <p class="text-2xl font-extrabold mt-1 {{ ($labaBersih ?? 0) >= 0 ? 'text-emerald-600' : 'text-pink-600' }}">
                        Rp {{ number_format($labaBersih ?? 0, 0, ',', '.') }}
                    </p>
                    <span class="text-[10px] text-gray-400 italic block mt-0.5">
                        {{ ($labaBersih ?? 0) >= 0 ? 'Keuntungan Bersih Toko' : 'Status Finansial Defisit/Rugi' }}
                    </span>
                </div>

            </div>

            <!-- FILTER RENTANG KALENDER -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 mb-6">
                <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-end gap-4">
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
                        🔍 Saring Laporan
                    </button>
                    @if(request('start_date') || request('end_date'))
                    <a href="{{ route('laporan.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold px-4 py-2 rounded-lg text-sm transition shadow-sm">
                        🔄 Reset
                    </a>
                    @endif
                </form>
            </div>

            <!-- TABEL LAPORAN TRANSAKSI -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100">
                <div class="overflow-x-auto rounded-lg border border-gray-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Tanggal & Waktu</th>
                                <th class="py-3 px-4">Kode Transaksi</th>
                                <th class="py-3 px-4">Nama Pembeli</th>
                                <th class="py-3 px-4">Detail Pesanan</th>
                                <th class="py-3 px-4">Total Bayar</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            <!-- FIX SINKRON: Mengelompokkan data $transaksis secara harian langsung menggunakan Eloquent Collection -->
                            @forelse($transaksis->groupBy(function($item) { return $item->created_at->format('Y-m-d'); }) as $tanggal => $kumpulanTransaksi)
                            <tr class="bg-gray-100/80 font-bold text-gray-700 border-y border-gray-200">
                                <td colspan="6" class="py-2.5 px-4 text-xs tracking-wider uppercase">
                                    📅 Hari / Tanggal: <span class="text-green-700">{{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</span>
                                    <span class="text-[10px] font-normal text-gray-400">({{ $kumpulanTransaksi->count() }} Transaksi)</span>
                                </td>
                            </tr>

                            @foreach($kumpulanTransaksi as $t)
                            <tr class="hover:bg-gray-50/70 transition border-b border-gray-100">
                                <td class="py-3 px-4 text-sm text-gray-600 font-medium pl-8">
                                    ⏱️ Jam {{ $t->created_at->format('H:i') }} WITA
                                </td>
                                <td class="py-3 px-4 font-mono text-blue-600 font-bold text-sm">{{ $t->kode_transaksi }}</td>
                                <td class="py-3 px-4 text-sm font-semibold text-gray-700">{{ $t->nama_pembeli }}</td>
                                <td class="py-3 px-4 text-sm">
                                    <ul class="space-y-1">
                                        @foreach($t->items as $item)
                                        <li class="text-xs text-gray-600">
                                            <span class="font-bold text-gray-800">{{ $item->produk->nama ?? 'Menu' }}</span>
                                            <span class="font-medium text-gray-400">({{ $item->jumlah }}x)</span>
                                            @if($item->catatan)
                                            <span class="block text-[10px] text-orange-600 font-semibold pl-2">+ {{ $item->catatan }}</span>
                                            @endif
                                        </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="py-3 px-4 font-extrabold text-green-700 text-sm">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-center">
                                    <button onclick="bukaModalStruk({{ json_encode($t) }}, {{ json_encode($t->items) }})"
                                        class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-xs hover:bg-indigo-700 shadow-sm transition font-bold uppercase tracking-wider">
                                        Lihat Struk
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                            @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-gray-400 italic text-sm">Belum ada transaksi terekam di rentang tanggal ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- MODAL STRUK NOTA -->
    <div id="modalNota" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-sm w-full p-6 overflow-hidden border border-gray-100">
            <div id="area-nota-cetak" class="bg-white p-4 border border-gray-200 rounded-lg font-mono text-xs text-black" style="width: 100%; max-height: 400px; overflow-y: auto;">
                <div class="text-center mb-2">
                    <span class="text-sm font-extrabold block uppercase tracking-wide">RINDU POKAT</span>
                    <span class="text-[10px] block text-gray-500 font-medium">Nikmatnya Alpukat Kocok</span>
                    <span class="text-[9px] block text-gray-400">Banjarmasin, South Kalimantan</span>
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
                <div class="border-t border-solid border-black my-2"></div>
                <div class="text-center text-[10px] text-gray-500 mt-3 italic font-sans">
                    Matur Nuwun / Terima Kasih<br>Selamat Menikmati!
                </div>
            </div>
            <div class="mt-5 flex gap-3">
                <button onclick="cetakNotaKonten()" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm text-xs uppercase tracking-wider transition">🖨️ Print Struk</button>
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

                let toppingRow = '';
                if (item.catatan) {
                    toppingRow = `<tr><td colspan="2" class="text-[10px] text-gray-500 pl-2 italic pb-1">+ ${item.catatan}</td></tr>`;
                }
                containerItems.innerHTML += `
                    <tr><td colspan="2" class="font-bold pt-1.5">${namaMenu}</td></tr>
                    <tr>
                        <td class="text-gray-500">${qty} x Rp ${harga.toLocaleString('id-ID')}</td>
                        <td class="text-right font-bold text-gray-800">Rp ${sub.toLocaleString('id-ID')}</td>
                    </tr>
                    ${toppingRow}
                `;
            });
            document.getElementById('modalNota').classList.remove('hidden');
        }

        function tutupModalStruk() {
            document.getElementById('modalNota').classList.add('hidden');
        }

        // Perbaikan kueri cetak agar CSS styling thermal terbaca sempurna
        function cetakNotaKonten() {
            const kontenNota = document.getElementById('area-nota-cetak').innerHTML;
            const originalBody = document.body.innerHTML;
            document.body.innerHTML = `<style>@page { size: 58mm auto; margin: 0; } body { font-family: 'Courier New', monospace; width: 54mm; margin: 0 auto; padding: 10px; background: white; color: black; } .text-center { text-align: center; } .text-right { text-align: right; } .font-bold { font-weight: bold; } .w-full { width: 100%; }</style><div>${kontenNota}</div>`;
            window.print();
            document.body.innerHTML = originalBody;
            window.location.reload();
        }
    </script>
</x-app-layout>