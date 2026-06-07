<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Pengeluaran Toko') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-xl shadow-sm mb-6 font-semibold text-sm">
                {{ session('success') }}
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border-l-4 border-red-500">
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Pengeluaran Sesuai Filter</h3>
                    <p class="text-3xl font-extrabold text-red-600 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 flex items-center justify-md-end justify-start">
                    <a href="{{ route('pengeluaran.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-3 rounded-xl text-sm transition shadow-sm uppercase tracking-wider">
                        ➕ Tambah Pengeluaran
                    </a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 mb-6">
                <form method="GET" action="{{ route('pengeluaran.index') }}" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border-gray-200 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white font-bold px-4 py-2 rounded-lg text-sm transition shadow-sm">
                        🔍 Filter Saring
                    </button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100">
                <div class="overflow-x-auto rounded-lg border border-gray-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                                <th class="py-3.5 px-4">Tanggal</th>
                                <th class="py-3.5 px-4">Nama Keperluan / Pengeluaran</th>
                                <th class="py-3.5 px-4">Catatan Detail</th>
                                <th class="py-3.5 px-4 text-center">Nominal Biaya</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white text-sm">
                            @forelse($pengeluarans as $p)
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="py-3.5 px-4 text-gray-600 whitespace-nowrap">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                                <td class="py-3.5 px-4 font-semibold text-gray-800">{{ $p->nama_pengeluaran }}</td>
                                <td class="py-3.5 px-4 text-gray-400 text-xs">{{ $p->catatan ?? '-' }}</td>
                                <td class="py-3.5 px-4 text-center font-bold text-red-600">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <form action="{{ route('pengeluaran.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus catatan pengeluaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs bg-red-100 text-red-600 font-bold px-3 py-1.5 rounded-lg hover:bg-red-200 transition uppercase">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-gray-400 italic">Belum ada catatan pengeluaran di rentang tanggal ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $pengeluarans->appends(request()->query())->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>