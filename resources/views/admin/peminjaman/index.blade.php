<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Peminjaman</h2>
            <a href="{{ route('laporan.pdf') }}" class="px-4 py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700">Cetak Laporan PDF</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Kode</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Peminjam</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Barang</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($peminjamans as $peminjaman)
                                <tr class="align-top">
                                    <td class="px-6 py-4 text-sm font-mono text-slate-900">{{ $peminjaman->kode_transaksi }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-900">
                                        {{ $peminjaman->user->name ?? '-' }}
                                        <div class="text-xs text-slate-500">{{ $peminjaman->user->nis_nip ?? '' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-900">{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-900">{{ $peminjaman->jumlah }}</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        {{ $peminjaman->tanggal_pinjam }} &rarr; {{ $peminjaman->tanggal_kembali_rencana }}
                                        @if($peminjaman->tanggal_kembali_aktual)
                                            <div class="text-xs text-emerald-700">Kembali: {{ $peminjaman->tanggal_kembali_aktual }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4"><x-status-badge :status="$peminjaman->status_transaksi" /></td>
                                    <td class="px-6 py-4 min-w-64">
                                        @if($peminjaman->status_transaksi === 'Pending')
                                            <form action="{{ route('admin.peminjaman.approve', $peminjaman) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700">Setujui</button>
                                            </form>

                                            <details class="mt-2">
                                                <summary class="cursor-pointer text-sm text-rose-700">Tolak...</summary>
                                                <form action="{{ route('admin.peminjaman.reject', $peminjaman) }}" method="POST" class="mt-2 space-y-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <textarea name="catatan_laboran" rows="2" required placeholder="Alasan penolakan" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm"></textarea>
                                                    <button type="submit" class="px-3 py-1.5 bg-rose-600 text-white text-sm font-medium rounded-lg hover:bg-rose-700">Kirim Penolakan</button>
                                                </form>
                                            </details>
                                        @elseif($peminjaman->status_transaksi === 'Disetujui')
                                            <details>
                                                <summary class="cursor-pointer px-3 py-1.5 inline-block bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700">Kembalikan...</summary>
                                                <form action="{{ route('admin.peminjaman.return', $peminjaman) }}" method="POST" class="mt-2 space-y-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="kondisi" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                                                        <option value="Baik" {{ $peminjaman->barang->kondisi === 'Baik' ? 'selected' : '' }}>Baik</option>
                                                        <option value="Rusak Ringan" {{ $peminjaman->barang->kondisi === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                                        <option value="Rusak Berat" {{ $peminjaman->barang->kondisi === 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                                                    </select>
                                                    <textarea name="catatan_laboran" rows="2" placeholder="Catatan kondisi alat (opsional)" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm"></textarea>
                                                    <button type="submit" class="px-3 py-1.5 bg-sky-600 text-white text-sm font-medium rounded-lg hover:bg-sky-700">Proses Pengembalian</button>
                                                </form>
                                            </details>
                                        @else
                                            <span class="text-sm text-slate-500">{{ $peminjaman->catatan_laboran ?: '-' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-slate-500">Belum ada pengajuan peminjaman.</td>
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
