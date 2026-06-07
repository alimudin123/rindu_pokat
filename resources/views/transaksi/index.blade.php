<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kasir Rindu Pokat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-6">

                <div class="w-full lg:w-2/3 space-y-6">

                    @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm mb-4">
                        {{ session('success') }}
                    </div>
                    @endif

                    <div class="bg-white p-6 rounded-lg shadow-sm border">
                        <h3 class="text-lg font-bold mb-4 flex items-center">🥑 Menu Utama</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($produks->whereIn('kategori_id', [1, 2]) as $p)
                            <div class="border rounded-xl overflow-hidden hover:border-green-500 transition group bg-white flex flex-col justify-between">
                                
                                <div class="w-full h-36 bg-gray-100 relative overflow-hidden border-b flex items-center justify-center">
                                    @if($p->foto)
                                        <img src="{{ asset('storage/' . str_replace('\\', '/', $p->foto)) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <div class="text-center text-gray-400">
                                            <span class="text-3xl block">🥑</span>
                                            <span class="text-[10px] italic">No Photo</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-4 text-center flex-1 flex flex-col justify-between">
                                    <div>
                                        <h4 class="font-bold text-gray-800 line-clamp-1">{{ $p->nama }}</h4>
                                        <p class="text-[10px] text-gray-400 uppercase tracking-wider mt-0.5">{{ $p->kategori->nama_kategori ?? 'Menu' }}</p>
                                    </div>
                                    
                                    <div class="mt-2">
                                        <p class="text-green-600 font-extrabold text-base">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                                        <button class="mt-3 w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition font-medium text-sm btn-tambah"
                                            data-id="{{ $p->id }}" data-nama="{{ $p->nama }}" data-harga="{{ $p->harga }}">
                                            + Tambah
                                        </button>
                                    </div>
                                </div>

                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-sm border">
                        <h3 class="text-lg font-bold mb-4 flex items-center">✨ Extra Topping</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($produks->where('kategori_id', 3) as $t)
                            <div class="border rounded-xl overflow-hidden hover:border-orange-400 transition group bg-white flex flex-col justify-between">
                                
                                <div class="w-full h-24 bg-orange-50/50 relative overflow-hidden border-b flex items-center justify-center">
                                    @if($t->foto)
                                        <img src="{{ asset('storage/' . str_replace('\\', '/', $t->foto)) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <div class="text-center text-orange-300">
                                            <span class="text-2xl block">✨</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-3 text-center bg-orange-50/30 flex-1 flex flex-col justify-between">
                                    <div>
                                        <span class="block font-bold text-gray-700 text-sm line-clamp-1">{{ $t->nama }}</span>
                                        <span class="text-orange-600 font-extrabold text-xs block mt-0.5">Rp {{ number_format($t->harga, 0, ',', '.') }}</span>
                                    </div>
                                    <button type="button" class="mt-2 w-full bg-orange-500 text-white py-1 rounded-lg hover:bg-orange-600 text-xs font-bold transition btn-tambah"
                                        data-id="{{ $t->id }}" data-nama="{{ $t->nama }}" data-harga="{{ $t->harga }}">
                                        + Topping
                                    </button>
                                </div>

                            </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                <div class="w-full lg:w-1/3">
                    <div class="bg-white rounded-lg shadow-md border sticky top-6">
                        <div class="p-6 border-b">
                            <h3 class="text-xl font-bold flex items-center gap-2">🛒 Keranjang</h3>
                        </div>

                        <div class="p-6">
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <span>Nama Pembeli</span>
                                    <input type="text" form="form-transaksi" name="nama_pembeli"
                                        class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 px-4 py-2 mt-2"
                                        placeholder="Contoh: Budi">
                                </label>
                            </div>

                            <div class="max-height-[400px] overflow-y-auto mb-6">
                                <table class="w-full text-sm">
                                    <tbody id="isi-keranjang" class="divide-y divide-gray-100">
                                        <tr>
                                            <td colspan="3" class="py-10 text-center text-gray-400 italic">Keranjang kosong</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="border-t pt-4">
                                <div class="flex justify-between items-center mb-6">
                                    <span class="text-gray-600 font-medium">Total Bayar:</span>
                                    <span id="total-harga" class="text-2xl font-bold text-green-600">Rp 0</span>
                                </div>

                                <form id="form-transaksi" action="{{ route('transaksi.store') }}" method="POST">
                                    @csrf
                                    <div id="container-input-hidden"></div>
                                    <button type="submit" class="w-full bg-green-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-green-700 shadow-lg shadow-green-100 transition">
                                        PROSES TRANSAKSI
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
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
                <button onclick="selesaiDanPindahHalaman()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-2 px-4 rounded-lg text-xs uppercase tracking-wider transition">Tutup & Selesai</button>
            </div>
        </div>
    </div>

    <script>
        let redirectUrlSetelahCetak = "{{ route('riwayat.harian') }}";

        document.addEventListener('DOMContentLoaded', function() {
            let keranjang = [];
            const tbody = document.getElementById('isi-keranjang');
            const totalElt = document.getElementById('total-harga');
            const inputContainer = document.getElementById('container-input-hidden');

            function render() {
                if (keranjang.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="3" class="py-10 text-center text-gray-400 italic">Keranjang kosong</td></tr>';
                    totalElt.innerText = 'Rp 0';
                    inputContainer.innerHTML = '';
                    return;
                }

                tbody.innerHTML = '';
                inputContainer.innerHTML = '';
                let total = 0;

                keranjang.forEach((item) => {
                    total += item.subtotal;

                    tbody.innerHTML += `
                        <tr class="group border-b border-gray-50 hover:bg-gray-50/50 transition">
                            <td class="py-3 pr-2">
                                <span class="block font-semibold text-gray-800">${item.nama}</span>
                                <span class="text-xs text-gray-400">Rp ${item.harga.toLocaleString('id-ID')}</span>
                            </td>
                            <td class="py-3 text-center font-medium text-gray-600">x${item.qty}</td>
                            <td class="py-3 text-right font-extrabold text-gray-800">Rp ${item.subtotal.toLocaleString('id-ID')}</td>
                        </tr>
                    `;

                    let inputProduk = document.createElement('input');
                    inputProduk.type = 'hidden';
                    inputProduk.name = 'produk_id[]';
                    inputProduk.value = item.id;
                    inputContainer.appendChild(inputProduk);

                    let inputQty = document.createElement('input');
                    inputQty.type = 'hidden';
                    inputQty.name = 'qty[]';
                    inputQty.value = item.qty;
                    inputContainer.appendChild(inputQty);
                });

                totalElt.innerText = `Rp ${total.toLocaleString('id-ID')}`;
            }

            document.querySelectorAll('.btn-tambah').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const nama = this.dataset.nama;
                    const harga = parseInt(this.dataset.harga);

                    const idx = keranjang.findIndex(i => i.id === id);
                    if (idx !== -1) {
                        keranjang[idx].qty++;
                        keranjang[idx].subtotal = keranjang[idx].qty * harga;
                    } else {
                        keranjang.push({
                            id: id,
                            nama: nama,
                            harga: harga,
                            qty: 1,
                            subtotal: harga
                        });
                    }
                    render();
                });
            });

            const formTransaksi = document.getElementById('form-transaksi');

            formTransaksi.addEventListener('submit', function(e) {
                e.preventDefault();

                if (keranjang.length === 0) {
                    alert('Keranjang belanja masih kosong!');
                    return;
                }

                const formData = new FormData(formTransaksi);

                fetch(formTransaksi.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('HTTP status ' + response.status);
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            redirectUrlSetelahCetak = data.redirect_url;
                            document.getElementById('nota-kode').innerText = data.kode_transaksi;

                            const tgl = new Date();
                            document.getElementById('nota-waktu').innerText = tgl.toLocaleDateString('id-ID', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            }) + ' ' + tgl.toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit'
                            }) + ' WITA';

                            const namaInput = document.getElementsByName('nama_pembeli')[0].value;
                            document.getElementById('nota-kasir').innerText = namaInput ? namaInput : 'Pelanggan Umum';
                            document.getElementById('nota-total').innerText = totalElt.innerText;

                            const containerItems = document.getElementById('nota-items');
                            containerItems.innerHTML = '';

                            keranjang.forEach(item => {
                                containerItems.innerHTML += `
                                    <tr><td colspan="2" class="font-bold pt-1.5">${item.nama}</td></tr>
                                    <tr>
                                        <td class="text-gray-500">${item.qty} x Rp ${item.harga.toLocaleString('id-ID')}</td>
                                        <td class="text-right font-bold text-gray-800">Rp ${item.subtotal.toLocaleString('id-ID')}</td>
                                    </tr>
                                `;
                            });

                            document.getElementById('modalNota').classList.remove('hidden');

                        } else {
                            alert('Gagal memproses transaksi: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error Detail:', error);
                        alert('Terjadi kesalahan sistem saat memproses transaksi.');
                    });
            });
        });

        function cetakNotaKonten() {
            const kontenNota = document.getElementById('area-nota-cetak').innerHTML;
            const originalBody = document.body.innerHTML;

            document.body.innerHTML = `
                <style>
                    @page { size: 58mm auto; margin: 0; } 
                    body { font-family: 'Courier New', monospace; width: 54mm; margin: 0 auto; padding: 10px; background: white; color: black; }
                    .text-center { text-align: center; }
                    .text-right { text-align: right; }
                    .font-bold { font-weight: bold; }
                    .w-full { width: 100%; }
                </style>
                <div>${kontenNota}</div>
            `;

            window.print();
            document.body.innerHTML = originalBody;
            window.location.href = redirectUrlSetelahCetak;
        }

        function selesaiDanPindahHalaman() {
            window.location.href = redirectUrlSetelahCetak;
        }
    </script>
</x-app-layout>