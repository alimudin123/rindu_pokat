<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Topping Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('topping.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <x-input-label for="nama" :value="__('Nama Topping')" />
                            <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" required placeholder="Contoh: Keju Parut, Cokelat Serut" />
                        </div>

                        <div>
                            <x-input-label for="harga" :value="__('Harga Extra (Rp)')" />
                            <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full" required placeholder="Contoh: 2000" />
                        </div>

                        <div>
                            <x-input-label for="is_tersedia" :value="__('Status Awal')" />
                            <select name="is_tersedia" id="is_tersedia" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="1">Tersedia (ON)</option>
                                <option value="0">Tidak Tersedia (OFF)</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end mt-4 gap-2">
                            <a href="{{ route('produk.index') }}" class="text-sm text-gray-600 underline">Batal</a>
                            <x-primary-button class="bg-orange-600 hover:bg-orange-700">
                                {{ __('Simpan Topping') }}
                            </x-primary-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>