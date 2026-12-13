<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'laboran') {
            return view('dashboard', [
                'totalBarang' => Barang::count(),
                'totalKategori' => Kategori::count(),
                'stokRendah' => Barang::where('stok', '<=', 3)->count(),
                'pendingCount' => Peminjaman::where('status_transaksi', 'Pending')->count(),
                'recentBarangs' => Barang::with('kategori')->latest()->take(5)->get(),
            ]);
        }

        return view('dashboard', [
            'peminjamans' => $user->peminjamans()->with('barang')->latest()->take(5)->get(),
        ]);
    }
}
