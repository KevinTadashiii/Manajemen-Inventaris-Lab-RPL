<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Barang</h2>
            <a href="{{ route('barang.create') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">Tambah Barang</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Foto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kode Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Stok</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kondisi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($barangs as $barang)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    @if($barang->foto)
                                        <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama_barang }}" class="h-12 w-12 object-cover rounded-lg border border-slate-200">
                                    @else
                                        <div class="h-12 w-12 flex items-center justify-center rounded-lg bg-slate-100 text-slate-400 text-xs">-</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm font-mono text-slate-900">{{ $barang->kode_barang }}</td>
                                <td class="px-6 py-4 text-sm text-slate-900">{{ $barang->nama_barang }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                <td class="px-6 py-4 text-sm text-slate-900">
                                    @if($barang->stok <= 3)
                                        <span class="font-medium text-amber-600">{{ $barang->stok }}</span>
                                    @else
                                        {{ $barang->stok }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $barang->kondisi }}</td>
                                <td class="px-6 py-4">
                                    @if($barang->status === 'Tersedia')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">{{ $barang->status }}</span>
                                    @elseif($barang->status === 'Dipinjam')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">{{ $barang->status }}</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">{{ $barang->status }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('barang.edit', $barang) }}" class="px-3 py-1.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200 transition-colors">Edit</a>
                                        <form action="{{ route('barang.destroy', $barang) }}" method="POST" class="inline-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-rose-100 text-rose-700 text-sm font-medium rounded-lg hover:bg-rose-200 transition-colors">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-slate-500">Belum ada data barang.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($barangs->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $barangs->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
