<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Produk: ') }} {{ $produk->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <x-input-label for="nama" :value="__('Nama Menu')" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" value="{{ $produk->nama }}" required />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="deskripsi" :value="__('Deskripsi Produk')" />
                        <textarea id="deskripsi" name="deskripsi" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3">{{ $produk->deskripsi }}</textarea>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="kategori" :value="__('Kategori Utama')" />
                        <select name="kategori" id="kategori_select" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="minuman" {{ $produk->kategori == 'minuman' ? 'selected' : '' }}>Minuman</option>
                            <option value="makanan" {{ $produk->kategori == 'makanan' ? 'selected' : '' }}>Makanan</option>
                        </select>
                    </div>

                    <div class="mb-4" id="wrapper-harga-tunggal">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Harga Menu (Rp)</label>
                        <input type="number" name="harga" value="{{ $produk->harga }}" class="w-full border-gray-300 focus:border-green-500 focus:ring-green-500 rounded-lg shadow-sm">
                        <p class="text-xs text-gray-400 mt-1">*Isi harga jika menu tidak memiliki varian ukuran.</p>
                    </div>

                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 mb-6" id="varian_container">
                        <h4 class="font-bold text-gray-700 mb-4 uppercase text-sm tracking-wider">Manajemen Varian & Harga</h4>

                        <div class="space-y-4">
                            @php
                            $variants = $produk->variants ?? [];
                            @endphp

                            <div class="flex items-center gap-4 p-3 bg-white rounded border border-gray-200 shadow-sm">
                                <input type="checkbox" name="variant_types[]" value="M"
                                    class="rounded text-green-600 focus:ring-green-500"
                                    {{ isset($variants['M']) ? 'checked' : '' }}>
                                <span class="w-12 font-bold text-gray-700">M</span>
                                <div class="flex-1 flex gap-2">
                                    <div class="relative flex-1">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 text-sm">Rp</span>
                                        <input type="number" name="variant_price[M]" value="{{ $variants['M']['harga'] ?? '' }}"
                                            class="w-full pl-10 rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" placeholder="Harga M">
                                    </div>
                                    <input type="number" name="variant_stock[M]" value="{{ $variants['M']['stok'] ?? '' }}"
                                        class="w-24 rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 input-stok-varian" placeholder="Stok">
                                </div>
                            </div>

                            <div class="flex items-center gap-4 p-3 bg-white rounded border border-gray-200 shadow-sm">
                                <input type="checkbox" name="variant_types[]" value="L"
                                    class="rounded text-green-600 focus:ring-green-500"
                                    {{ isset($variants['L']) ? 'checked' : '' }}>
                                <span class="w-12 font-bold text-gray-700">L</span>
                                <div class="flex-1 flex gap-2">
                                    <div class="relative flex-1">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500 text-sm">Rp</span>
                                        <input type="number" name="variant_price[L]" value="{{ $variants['L']['harga'] ?? '' }}"
                                            class="w-full pl-10 rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" placeholder="Harga L">
                                    </div>
                                    <input type="number" name="variant_stock[L]" value="{{ $variants['L']['stok'] ?? '' }}"
                                        class="w-24 rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 input-stok-varian" placeholder="Stok">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="foto" :value="__('Ganti Foto Produk')" />
                        <input type="file" name="foto" id="foto" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" accept="image/*">

                        @if($produk->foto)
                        <div class="mt-3">
                            <p class="text-xs text-gray-500 mb-1">Foto Saat Ini:</p>
                            <img src="{{ asset('storage/' . $produk->foto) }}" width="120" class="rounded border shadow-sm">
                        </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('produk.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                            {{ __('Batal') }}
                        </a>
                        <x-primary-button class="bg-blue-600 hover:bg-blue-700">
                            {{ __('Simpan Perubahan') }}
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
            const wrapperHargaTunggal = document.getElementById('wrapper-harga-tunggal');
            const inputsStokVarian = document.querySelectorAll('.input-stok-varian');

            function toggleVarian() {
                if (kategoriSelect.value === 'minuman') {
                    // MINUMAN: Munculkan kotak varian M/L, sembunyikan Harga Tunggal & Sembunyikan Input Stok
                    varianContainer.style.display = 'block';
                    if (wrapperHargaTunggal) wrapperHargaTunggal.style.display = 'none';

                    inputsStokVarian.forEach(input => {
                        input.style.display = 'none'; // Sembunyikan kotaknya dari mata admin
                        input.value = 999; // Set default di balik layar agar status "Tersedia"
                    });
                } else {
                    // MAKANAN: Sembunyikan kotak varian M/L, munculkan Harga Tunggal
                    varianContainer.style.display = 'none';
                    if (wrapperHargaTunggal) wrapperHargaTunggal.style.display = 'block';
                }
            }

            // Jalankan saat halaman pertama kali dibuka
            toggleVarian();

            // Jalankan setiap kali ada perubahan dropdown kategori
            kategoriSelect.addEventListener('change', toggleVarian);
        });
    </script>
</x-app-layout>