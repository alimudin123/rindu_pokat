<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gudang Arsip Menu Rindu Pokat') }}
            </h2>
            <a href="{{ route('produk.index') }}" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                ← Kembali ke Menu Utama
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
            <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm" role="alert">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h4 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                    📁 Daftar Menu jualan yang dinonaktifkan / Tidak Dijual Lagi
                </h4>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse border border-gray-200">
                        <thead class="bg-gray-700 text-white">
                            <tr>
                                <th class="px-4 py-3 text-sm">No</th>
                                <th class="px-4 py-3 text-sm">Nama Menu</th>
                                <th class="px-4 py-3 text-sm">Kategori</th>
                                <th class="px-4 py-3 text-sm text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($produksTerarsip as $p)
                            <tr class="hover:bg-gray-50 bg-gray-50/50">
                                <td class="px-4 py-3 text-sm text-center font-semibold text-gray-500">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 text-sm font-bold text-gray-600">
                                    {{ $p->nama }}
                                    <p class="text-[10px] text-gray-400 font-normal">{{ $p->deskripsi }}</p>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs uppercase">{{ $p->kategori }}</span>
                                </td>
                                <td class="px-4 py-3 text-sm text-center">
                                    <form action="{{ route('produk.restore', $p->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-bold transition shadow-sm" onclick="return confirm('Pulihkan menu ini agar dijual kembali?')">
                                            🔄 Pulihkan Menu
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-sm text-gray-400 italic">
                                    Ruang arsip kosong. Tidak ada produk tersembunyi.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>