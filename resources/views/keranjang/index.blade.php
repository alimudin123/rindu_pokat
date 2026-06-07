<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Keranjang Belanja Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div id="keranjang-kosong" class="hidden text-center py-10">
                    <div class="text-6xl mb-4">🛒</div>
                    <p class="text-gray-500 text-lg italic">Keranjang kamu masih kosong.</p>
                    <a href="{{ url('/') }}" class="mt-4 inline-block bg-green-600 text-white px-6 py-2 rounded-full hover:bg-green-700 transition font-semibold">
                        Pesan Alpukat Kocok Sekarang
                    </a>
                </div>

                <div id="wrapper-keranjang" class="space-y-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Menu</th>
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-center">Harga</th>
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-center">Jumlah</th>
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-center">Subtotal</th>
                                    <th class="px-6 py-4 text-sm font-semibold text-gray-600 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-keranjang" class="divide-y divide-gray-200">
                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col items-end pt-6 border-t border-gray-100 w-full">

                        <div class="text-right mb-4">
                            <div class="text-sm text-gray-400 font-semibold uppercase tracking-wider">Total Pembayaran:</div>
                            <div id="total-akhir" class="text-4xl font-bold text-green-600">Rp 0</div>
                        </div>

                        <div class="w-full max-w-md mb-6 text-right">
                            <p class="text-xs text-gray-500 italic">
                                *Metode Pembayaran: <span class="font-bold text-gray-700">QRIS / Transfer Bank</span>. Barcode pembayaran akan otomatis muncul setelah Anda menekan tombol Checkout Pesanan di bawah ini.
                            </p>
                            <input type="radio" name="metode_pembayaran" value="qris" checked class="hidden">
                        </div>

                        <div class="flex gap-3 justify-end">
                            <button onclick="kosongkanKeranjang()" class="px-5 py-2.5 border border-red-200 text-red-500 rounded-lg hover:bg-red-50 hover:border-red-300 transition text-sm font-semibold">
                                Kosongkan
                            </button>
                            <button onclick="prosesCheckout()" class="px-8 py-2.5 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 shadow-md hover:shadow-lg transition text-sm">
                                Checkout Pesanan
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div id="modalQrisPembayaran" class="fixed inset-0 bg-gray-900 bg-opacity-60 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center transform transition-all">

            <div class="mb-3 text-green-600 bg-green-50 w-12 h-12 rounded-full flex items-center justify-center mx-auto text-2xl font-bold">
                ✓
            </div>

            <h3 class="text-lg font-bold text-gray-900 mb-1">Pesanan Berhasil Dibuat!</h3>
            <p class="text-xs text-gray-500 mb-4">Silakan pindai barcode QRIS di bawah ini untuk menyelesaikan pembayaran sebesar <span id="modal-qris-total" class="font-bold text-green-600 text-sm"></span></p>

            <div class="bg-white p-3 rounded-xl border border-gray-200 inline-block shadow-inner mb-3">
                <img src="{{ asset('images/qris.jpg') }}" alt="Barcode Pembayaran QRIS Rindu Pokat" class="w-44 h-44 mx-auto object-contain rounded">
            </div>

            <div class="bg-amber-50 text-amber-800 text-[11px] p-3 rounded-lg font-medium text-left mb-4 border border-amber-200 leading-relaxed">
                ⚠️ <b>Penting:</b> Setelah melakukan transfer, harap ambil tangkapan layar (screenshot) bukti pembayaran untuk divalidasi oleh kasir Rindu Pokat.
            </div>

            <button id="btn-selesai-bayar" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-4 rounded-lg shadow transition text-sm">
                Saya Sudah Transfer / Bayar
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            renderKeranjang();
        });

        function renderKeranjang() {
            let keranjang = JSON.parse(localStorage.getItem('pokat_cart')) || [];
            const tbody = document.getElementById('tabel-keranjang');
            const wrapper = document.getElementById('wrapper-keranjang');
            const emptyState = document.getElementById('keranjang-kosong');
            const totalElement = document.getElementById('total-akhir');

            if (keranjang.length === 0) {
                wrapper.classList.add('hidden');
                emptyState.classList.remove('hidden');
                return;
            }

            wrapper.classList.remove('hidden');
            emptyState.classList.add('hidden');
            tbody.innerHTML = '';
            let total = 0;

            keranjang.forEach((item, index) => {
                total += item.subtotal;

                let toppingHtml = '';
                if (item.toppings && item.toppings.length > 0) {
                    let badges = item.toppings.map(t =>
                        `<span class="inline-block bg-orange-100 text-orange-700 text-[11px] font-medium px-2 py-0.5 rounded-full mr-1 mt-1 border border-orange-200">+ Topping ${t.nama}</span>`
                    ).join('');

                    toppingHtml = `<div class="flex flex-wrap mt-1">${badges}</div>`;
                }

                tbody.innerHTML += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <span class="font-semibold text-gray-800 block">${item.nama}</span>
                            ${toppingHtml}
                        </td>
                        <td class="px-6 py-4 text-center text-gray-600">Rp ${item.harga.toLocaleString('id-ID')}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center gap-2">
                                <button onclick="updateQty(${index}, -1)" class="w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 transition font-bold">-</button>
                                <span class="font-bold">${item.qty}</span>
                                <button onclick="updateQty(${index}, 1)" class="w-8 h-8 rounded-full bg-gray-200 hover:bg-gray-300 transition font-bold">+</button>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-green-600">Rp ${item.subtotal.toLocaleString('id-ID')}</td>
                        <td class="px-6 py-4 text-center">
                            <button onclick="hapusItem(${index})" class="text-red-500 hover:text-red-700 font-medium hover:underline">Hapus</button>
                        </td>
                    </tr>
                `;
            });

            totalElement.innerText = `Rp ${total.toLocaleString('id-ID')}`;
        }

        function updateQty(index, change) {
            let keranjang = JSON.parse(localStorage.getItem('pokat_cart'));
            keranjang[index].qty += change;

            if (keranjang[index].qty < 1) return hapusItem(index);

            keranjang[index].subtotal = keranjang[index].qty * keranjang[index].harga;
            localStorage.setItem('pokat_cart', JSON.stringify(keranjang));
            renderKeranjang();
        }

        function hapusItem(index) {
            let keranjang = JSON.parse(localStorage.getItem('pokat_cart'));
            keranjang.splice(index, 1);
            localStorage.setItem('pokat_cart', JSON.stringify(keranjang));
            renderKeranjang();
        }

        function kosongkanKeranjang() {
            if (confirm('Yakin ingin mengosongkan keranjang belanja?')) {
                localStorage.removeItem('pokat_cart');
                renderKeranjang();
            }
        }

        function prosesCheckout() {
            let keranjang = JSON.parse(localStorage.getItem('pokat_cart'));
            if (!keranjang || keranjang.length === 0) {
                alert('Keranjang belanja kosong!');
                return;
            }

            let total = keranjang.reduce((sum, item) => sum + item.subtotal, 0);
            const metodePembayaran = document.querySelector('input[name="metode_pembayaran"]:checked').value;

            fetch("{{ route('keranjang.checkout') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        items: keranjang,
                        total_harga: total,
                        metode_pembayaran: metodePembayaran
                    })
                })
                .then(async res => {
                    // Mencegah error 500 senyap: Tangkap respons teks jika terjadi error internal
                    if (!res.ok) {
                        const errorData = await res.json().catch(() => null);
                        throw new Error(errorData ? errorData.message : 'Server mengalami gangguan (Status: ' + res.status + ')');
                    }
                    return res.json();
                })
                .then(data => {
                    if (data.success) {
                        localStorage.removeItem('pokat_cart');
                        document.getElementById('modal-qris-total').innerText = 'Rp ' + total.toLocaleString('id-ID');
                        document.getElementById('modalQrisPembayaran').classList.remove('hidden');
                        document.getElementById('btn-selesai-bayar').onclick = function() {
                            window.location.href = data.redirect;
                        };
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => {
                    console.error('Error detail:', err);
                    // Tampilkan pesan eror asli database ke layar browser
                    alert(err.message);
                });
        }
    </script>
</x-app-layout>