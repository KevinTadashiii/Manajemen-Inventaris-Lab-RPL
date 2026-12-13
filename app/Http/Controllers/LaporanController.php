<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function cetakPdf()
    {
        $peminjamans = Peminjaman::with(['user', 'barang'])->latest()->get();

        return Pdf::loadView('laporan.pdf', compact('peminjamans'))
            ->download('laporan-peminjaman-'.now()->format('Ymd').'.pdf');
    }
}
