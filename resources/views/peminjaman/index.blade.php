<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Peminjaman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kode</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Pinjam</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Rencana Kembali</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Catatan Laboran</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($peminjamans as $peminjaman)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-mono text-slate-900">{{ $peminjaman->kode_transaksi }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-900">{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-900">{{ $peminjaman->jumlah }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $peminjaman->tanggal_pinjam }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $peminjaman->tanggal_kembali_rencana }}</td>
                                    <td class="px-6 py-4"><x-status-badge :status="$peminjaman->status_transaksi" /></td>
                                    <td class="px-6 py-4 text-sm text-slate-600">{{ $peminjaman->catatan_laboran ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-500">Belum ada riwayat peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($peminjamans->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200">
                        {{ $peminjamans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
