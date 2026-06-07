<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Menu Rindu Pokat') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('produk.arsip') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm font-medium transition flex items-center gap-1">
                    📁 Lihat Arsip
                </a>
                <a href="{{ route('topping.create') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                    + Topping
                </a>
                <a href="{{ route('produk.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                    + Produk Baru
                </a>
            </div>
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

                <h4 class="text-lg font-bold text-green-700 mb-4 flex items-center">
                    🥑 Daftar Minuman & Makanan
                </h4>
                <div class="overflow-x-auto mb-10">
                    <table class="w-full text-left border-collapse border border-gray-200">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="px-4 py-3 text-sm">No</th>
                                <th class="px-4 py-3 text-sm">Foto</th>
                                <th class="px-4 py-3 text-sm">Nama Menu</th>
                                <th class="px-4 py-3 text-sm">Kategori</th>
                                <th class="px-4 py-3 text-sm">Varian & Harga</th>
                                <th class="px-4 py-3 text-sm">Status (Global)</th>
                                <th class="px-4 py-3 text-sm text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($menuUtama as $p)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-center font-semibold text-gray-600">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3">
                                    @if($p->foto)
                                    <img src="{{ asset('storage/' . str_replace('\\', '/', $p->foto)) }}" width="60" class="rounded shadow-sm border">
                                    @else
                                    <span class="text-xs text-gray-400 italic">No Photo</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm font-bold text-gray-800">
                                    {{ $p->nama }}
                                    <p class="text-[10px] text-gray-500 font-normal">{{ Str::limit($p->deskripsi, 40) }}</p>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs uppercase">
                                        {{ $p->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if($p->variants && count($p->variants) > 0)
                                    <div class="flex flex-col gap-2">
                                        @foreach($p->variants as $size => $detail)
                                        <div class="flex items-center justify-between bg-gray-50 border border-gray-100 rounded-lg px-2 py-1 shadow-sm">
                                            <span class="flex items-center gap-1">
                                                <span class="w-5 h-5 flex items-center justify-center bg-indigo-600 text-white rounded-full text-[9px] font-bold">
                                                    {{ $size }}
                                                </span>
                                                <span class="text-[11px] font-medium text-gray-600 uppercase">Size {{ $size }}</span>
                                            </span>
                                            <div class="text-right">
                                                <span class="block text-[11px] font-bold text-green-700">Rp {{ number_format($detail['harga'], 0, ',', '.') }}</span>
                                                <span class="block text-[9px] text-gray-400">Stok: {{ $detail['stok'] }}</span>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-green-50 border border-green-200">
                                        <span class="text-sm font-bold text-green-700">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                                    </div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <button onclick="toggleStatus({{ $p->id }}, this)"
                                        class="relative inline-flex items-center h-6 rounded-full w-11 transition-colors focus:outline-none {{ $p->stok > 0 ? 'bg-green-500' : 'bg-red-500' }}">
                                        <span class="sr-only">Toggle Status</span>
                                        <span class="inline-block w-4 h-4 transform bg-white rounded-full transition-transform {{ $p->stok > 0 ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                    </button>
                                    <span class="ml-2 text-[10px] font-bold {{ $p->stok > 0 ? 'text-green-600' : 'text-gray-400' }}">
                                        {{ $p->stok > 0 ? 'TERSEDIA' : 'DIARSIPKAN (OFF)' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('produk.edit', $p->id) }}" class="text-orange-500 hover:text-orange-700 font-bold">Edit</a>

                                        <form action="{{ route('produk.destroy', $p->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 font-bold" onclick="return confirm('Pindahkan menu ini ke ruang arsip terpisah?')">
                                                Arsipkan
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h4 class="text-lg font-bold text-orange-600 mb-4 flex items-center">
                    ✨ List Topping Tambahan
                </h4>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse border border-orange-200 shadow-sm rounded-lg overflow-hidden">
                        <thead class="bg-orange-100 text-orange-800">
                            <tr>
                                <th class="px-4 py-3 text-sm">No</th>
                                <th class="px-4 py-3 text-sm">Nama Topping</th>
                                <th class="px-4 py-3 text-sm">Harga Extra</th>
                                <th class="px-4 py-3 text-sm">Status</th>
                                <th class="px-4 py-3 text-sm text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-100">
                            @foreach($listTopping as $t)
                            <tr class="hover:bg-orange-50">
                                <td class="px-4 py-3 text-sm text-center font-semibold text-gray-600">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 text-sm font-semibold">{{ $t->nama }}</td>
                                <td class="px-4 py-3 text-sm text-green-700 font-bold">Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <button onclick="toggleStatus({{ $t->id }}, this)"
                                        class="relative inline-flex items-center h-6 rounded-full w-11 transition-colors focus:outline-none {{ $t->stok > 0 ? 'bg-green-500' : 'bg-red-500' }}">
                                        <span class="sr-only">Toggle Status</span>
                                        <span class="inline-block w-4 h-4 transform bg-white rounded-full transition-transform {{ $t->stok > 0 ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-sm text-center">
                                    <div class="flex justify-center gap-3">
                                        <a href="{{ route('produk.edit', $t->id) }}" class="text-orange-500 hover:underline">Edit</a>

                                        <form action="{{ route('produk.destroy', $t->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Pindahkan topping ini ke ruang arsip?')">
                                                Arsipkan
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script>
        function toggleStatus(id, btn) {
            fetch(`/produk/${id}/toggle-status`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const dot = btn.querySelector('span:nth-child(2)');
                        const text = btn.nextElementSibling;

                        if (data.new_stok > 0) {
                            btn.classList.replace('bg-red-500', 'bg-green-500');
                            dot.classList.replace('translate-x-1', 'translate-x-6');
                            if (text) {
                                text.innerText = 'TERSEDIA';
                                text.className = 'ml-2 text-[10px] font-bold text-green-600';
                            }
                        } else {
                            btn.classList.replace('bg-green-500', 'bg-red-500');
                            dot.classList.replace('translate-x-6', 'translate-x-1');
                            if (text) {
                                text.innerText = 'DIARSIPKAN (OFF)';
                                text.className = 'ml-2 text-[10px] font-bold text-gray-400';
                            }
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    </script>
</x-app-layout>