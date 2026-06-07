<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Menu Baru - Rindu Pokat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="nama" :value="__('Nama Menu')" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" placeholder="Contoh: Alpukat Kocok" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="deskripsi" :value="__('Deskripsi Produk')" />
                        <textarea id="deskripsi" name="deskripsi" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3" placeholder="Jelaskan detail produk..."></textarea>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="kategori_id" :value="__('Kategori Utama')" />
                        <!-- FIX DOSPEM: Mengubah atribut name menjadi kategori_id dan value option menjadi ID angka murni -->
                        <select name="kategori_id" id="kategori_select" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="1">Minuman</option>
                            <option value="2">Makanan</option>
                        </select>
                    </div>

                    <div class="mb-4" id="harga_tunggal_container">
                        <x-input-label for="harga" :value="__('Harga Menu (Rp)')" />
                        <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" placeholder="Contoh: 15000" />
                        <p class="text-xs text-gray-500 mt-1">*Isi harga untuk menu tanpa ukuran.</p>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 mb-6" id="varian_container">
                        <h4 class="font-bold text-gray-700 mb-4 uppercase text-sm tracking-wider">Manajemen Varian & Harga (Khusus Minuman)</h4>
                        <div class="space-y-4">

                            <div class="flex items-center gap-4 p-3 bg-white rounded border border-gray-200 shadow-sm">
                                <input type="checkbox" name="variant_types[]" value="M" class="rounded text-green-600 focus:ring-green-500">
                                <span class="w-12 font-bold text-gray-700">M</span>
                                <div class="flex-1 flex gap-2">
                                    <div class="relative flex-1">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 text-sm">Rp</span>
                                        <input type="number" name="variant_price[M]" class="w-full pl-10 rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" placeholder="Harga M">
                                    </div>
                                    <input type="hidden" name="variant_stock[M]" value="999">
                                </div>
                            </div>

                            <div class="flex items-center gap-4 p-3 bg-white rounded border border-gray-200 shadow-sm">
                                <input type="checkbox" name="variant_types[]" value="L" class="rounded text-green-600 focus:ring-green-500">
                                <span class="w-12 font-bold text-gray-700">L</span>
                                <div class="flex-1 flex gap-2">
                                    <div class="relative flex-1">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 text-sm">Rp</span>
                                        <input type="number" name="variant_price[L]" class="w-full pl-10 rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" placeholder="Harga L">
                                    </div>
                                    <input type="hidden" name="variant_stock[L]" value="999">
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="foto" :value="__('Foto Produk')" />
                        <input type="file" name="foto" id="foto" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" accept="image/*">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('produk.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                            {{ __('Batal') }}
                        </a>
                        <x-primary-button class="bg-green-600 hover:bg-green-700">
                            {{ __('Simpan Menu') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const kategoriSelect = document.getElementById('kategori_select');
            const varianContainer = document.getElementById('varian_container');
            const hargaTunggalContainer = document.getElementById('harga_tunggal_container');

            function toggleVarian() {
                // FIX DOSPEM: JavaScript disesuaikan untuk membaca nilai string ID angka "1" (Minuman)
                if (kategoriSelect.value === '1') {
                    varianContainer.style.display = 'block';
                    if (hargaTunggalContainer) hargaTunggalContainer.style.display = 'none';
                } else {
                    varianContainer.style.display = 'none';
                    if (hargaTunggalContainer) hargaTunggalContainer.style.display = 'block';
                }
            }

            // Jalankan penyesuaian awal saat halaman dimuat pertama kali
            toggleVarian();

            // Dengarkan perubahan setiap kali select kategori ditukar oleh Admin
            kategoriSelect.addEventListener('change', toggleVarian);
        });
    </script>
</x-app-layout>