<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ Auth::user()->role === 'laboran' ? 'Dashboard Laboran' : 'Dashboard Siswa' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(Auth::user()->role === 'laboran')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <p class="text-sm text-gray-500">Total Barang</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalBarang }}</p>
                    </div>
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <p class="text-sm text-gray-500">Total Kategori</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalKategori }}</p>
                    </div>
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <p class="text-sm text-gray-500">Stok Rendah (&le; 3)</p>
                        <p class="text-3xl font-bold text-amber-600">{{ $stokRendah }}</p>
                    </div>
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <p class="text-sm text-gray-500">Menunggu Persetujuan</p>
                        <p class="text-3xl font-bold text-sky-600">{{ $pendingCount }}</p>
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg">
                    <div class="flex items-center justify-between p-6 border-b border-gray-100">
                        <h3 class="font-semibold text-gray-900">Barang Terbaru</h3>
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.peminjaman.index') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">Kelola Peminjaman</a>
                            <a href="{{ route('barang.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200">Master Barang</a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kode</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Stok</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @forelse($recentBarangs as $barang)
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-mono text-slate-900">{{ $barang->kode_barang }}</td>
                                        <td class="px-6 py-4 text-sm text-slate-900">{{ $barang->nama_barang }}</td>
                                        <td class="px-6 py-4 text-sm text-slate-600">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                                        <td class="px-6 py-4 text-sm text-slate-900">{{ $barang->stok }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada data barang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900">Halo, {{ Auth::user()->name }}</h3>
                    <p class="text-gray-600 mt-1">Cari perangkat di katalog lalu ajukan peminjaman. Pantau statusnya di riwayat pinjam.</p>
                    <div class="mt-4 flex space-x-2">
                        <a href="{{ route('katalog.index') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">Buka Katalog</a>
                        <a href="{{ route('peminjaman.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-200">Riwayat Pinjam</a>
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg">
                    <h3 class="font-semibold text-gray-900 p-6 border-b border-gray-100">Peminjaman Terakhir</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kode</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Barang</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Jumlah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @forelse($peminjamans as $peminjaman)
                                    <tr>
                                        <td class="px-6 py-4 text-sm font-mono text-slate-900">{{ $peminjaman->kode_transaksi }}</td>
                                        <td class="px-6 py-4 text-sm text-slate-900">{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                                        <td class="px-6 py-4 text-sm text-slate-900">{{ $peminjaman->jumlah }}</td>
                                        <td class="px-6 py-4"><x-status-badge :status="$peminjaman->status_transaksi" /></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada peminjaman.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
