<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'barang'])->latest()->paginate(15);

        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function approve(Peminjaman $peminjaman)
    {
        $berhasil = DB::transaction(function () use ($peminjaman) {
            $peminjaman = Peminjaman::lockForUpdate()->find($peminjaman->id);

            if ($peminjaman->status_transaksi !== 'Pending') {
                return false;
            }

            $barang = Barang::lockForUpdate()->find($peminjaman->barang_id);

            if ($barang->stok < $peminjaman->jumlah) {
                return false;
            }

            $barang->stok -= $peminjaman->jumlah;
            if ($barang->stok === 0) {
                $barang->status = 'Dipinjam';
            }
            $barang->save();

            $peminjaman->update(['status_transaksi' => 'Disetujui']);

            return true;
        });

        return $berhasil
            ? back()->with('success', 'Peminjaman '.$peminjaman->kode_transaksi.' disetujui.')
            : back()->with('error', 'Pengajuan tidak dapat disetujui. Periksa status transaksi dan sisa stok.');
    }

    public function reject(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'catatan_laboran' => 'required|string|max:1000',
        ]);

        $berhasil = DB::transaction(function () use ($peminjaman, $data) {
            $peminjaman = Peminjaman::lockForUpdate()->find($peminjaman->id);

            if ($peminjaman->status_transaksi !== 'Pending') {
                return false;
            }

            $peminjaman->update([
                'status_transaksi' => 'Ditolak',
                'catatan_laboran' => $data['catatan_laboran'],
            ]);

            return true;
        });

        return $berhasil
            ? back()->with('success', 'Peminjaman '.$peminjaman->kode_transaksi.' ditolak.')
            : back()->with('error', 'Transaksi ini sudah diproses.');
    }

    public function returnItem(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'catatan_laboran' => 'nullable|string|max:1000',
        ]);

        $berhasil = DB::transaction(function () use ($peminjaman, $data) {
            $peminjaman = Peminjaman::lockForUpdate()->find($peminjaman->id);

            if ($peminjaman->status_transaksi !== 'Disetujui') {
                return false;
            }

            $barang = Barang::lockForUpdate()->find($peminjaman->barang_id);

            $barang->stok += $peminjaman->jumlah;
            $barang->kondisi = $data['kondisi'];
            if ($barang->status === 'Dipinjam') {
                $barang->status = 'Tersedia';
            }
            $barang->save();

            $peminjaman->update([
                'status_transaksi' => 'Dikembalikan',
                'tanggal_kembali_aktual' => now()->toDateString(),
                'catatan_laboran' => $data['catatan_laboran'] ?? $peminjaman->catatan_laboran,
            ]);

            return true;
        });

        return $berhasil
            ? back()->with('success', 'Peminjaman '.$peminjaman->kode_transaksi.' dikembalikan.')
            : back()->with('error', 'Hanya peminjaman yang disetujui yang dapat dikembalikan.');
    }
}
