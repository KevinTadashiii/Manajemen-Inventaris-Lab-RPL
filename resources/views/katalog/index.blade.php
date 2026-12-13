<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Katalog Perangkat</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('katalog.index') }}" class="bg-white shadow-sm rounded-xl p-4 flex flex-col sm:flex-row gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama perangkat..." class="w-full sm:flex-1 px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <select name="kategori" class="w-full sm:w-56 px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700">Cari</button>
            </form>

            @if($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-lg">
                    <ul class="list-disc list-inside text-sm text-rose-800">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($barangs as $barang)
                    <article class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                        @if($barang->foto)
                            <img src="{{ Storage::url($barang->foto) }}" alt="{{ $barang->nama_barang }}" class="h-40 w-full object-cover">
                        @else
                            <div class="h-40 w-full bg-slate-100 flex items-center justify-center text-sm text-slate-400">Tidak ada foto</div>
                        @endif

                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex-1">
                                <p class="text-xs font-medium text-slate-500">{{ $barang->kategori->nama_kategori ?? '-' }}</p>
                                <h3 class="mt-1 font-semibold text-slate-900">{{ $barang->nama_barang }}</h3>
                                <p class="mt-1 text-sm text-slate-600">{{ $barang->spesifikasi ?: 'Tanpa spesifikasi' }}</p>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-sm text-slate-600">Sisa stok</span>
                                <span class="font-semibold {{ $barang->stok === 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ $barang->stok }}</span>
                            </div>

                            <details class="mt-3 {{ $barang->stok === 0 ? 'opacity-50 pointer-events-none' : '' }}">
                                <summary class="cursor-pointer list-none text-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 {{ $barang->stok === 0 ? 'bg-slate-400 hover:bg-slate-400' : '' }}">
                                    {{ $barang->stok === 0 ? 'Stok Habis' : 'Ajukan Pinjam' }}
                                </summary>

                                <form action="{{ route('peminjaman.store') }}" method="POST" class="mt-4 space-y-3">
                                    @csrf
                                    <input type="hidden" name="barang_id" value="{{ $barang->id }}">

                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah</label>
                                        <input type="number" name="jumlah" min="1" max="{{ $barang->stok }}" value="1" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Pinjam</label>
                                        <input type="date" name="tanggal_pinjam" min="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Rencana Kembali</label>
                                        <input type="date" name="tanggal_kembali_rencana" min="{{ now()->toDateString() }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                    </div>
                                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">Kirim Pengajuan</button>
                                </form>
                            </details>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-xl border border-slate-200 p-12 text-center text-slate-500">
                        Tidak ada perangkat yang sesuai pencarian.
                    </div>
                @endforelse
            </div>

            @if($barangs->hasPages())
                <div>
                    {{ $barangs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
