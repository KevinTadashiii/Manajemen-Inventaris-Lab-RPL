<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SiswaPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjamans = $request->user()->peminjamans()->with('barang')->latest()->paginate(10);

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $barang = Barang::findOrFail($data['barang_id']);

        if ($data['jumlah'] > $barang->stok) {
            throw ValidationException::withMessages([
                'jumlah' => 'Jumlah melebihi stok tersedia ('.$barang->stok.' unit).',
            ]);
        }

        $urutan = Peminjaman::whereDate('created_at', today())->count() + 1;

        // shortcut: daily sequence can collide under truly concurrent submissions; unique index rejects the loser.
        Peminjaman::create([
            'kode_transaksi' => 'TRX-'.now()->format('Ymd').'-'.str_pad($urutan, 3, '0', STR_PAD_LEFT),
            'user_id' => $request->user()->id,
            'barang_id' => $barang->id,
            'jumlah' => $data['jumlah'],
            'tanggal_pinjam' => $data['tanggal_pinjam'],
            'tanggal_kembali_rencana' => $data['tanggal_kembali_rencana'],
            'status_transaksi' => 'Pending',
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan laboran.');
    }
}
