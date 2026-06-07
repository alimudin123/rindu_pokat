<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Catatan Pengeluaran Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100">

                <form method="POST" action="{{ route('pengeluaran.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Keperluan / Pengeluaran</label>
                        <input type="text" name="nama_pengeluaran" required placeholder="Contoh: Beli Alpukat Mentega 10kg" class="w-full rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nominal Biaya (Rp)</label>
                        <input type="number" name="nominal" required placeholder="Contoh: 250000" class="w-full rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan" rows="3" placeholder="Tulis info tambahan jika diperlukan..." class="w-full rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>

                    <div class="pt-2 flex gap-3">
                        <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-lg text-sm uppercase tracking-wider transition shadow-sm">
                            💾 Simpan Catatan
                        </button>
                        <a href="{{ route('pengeluaran.index') }}" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-2.5 rounded-lg text-sm uppercase tracking-wider transition">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>