<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $barangs = Barang::with('kategori')
            ->when($request->filled('q'), fn ($query) => $query->where('nama_barang', 'like', '%'.$request->q.'%'))
            ->when($request->filled('kategori'), fn ($query) => $query->where('kategori_id', $request->kategori))
            ->oldest()
            ->paginate(9)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('katalog.index', compact('barangs', 'kategoris'));
    }
}
