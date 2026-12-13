<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('kategori')->oldest()->paginate(10);

        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = Kategori::all();

        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barangs', 'public');
        }

        Barang::create($data);

        return redirect()->route('barang.index')
            ->with('success', 'Barang "'.$data['kode_barang'].'" berhasil disimpan.');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();

        return view('barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate($this->rules($barang));

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $data['foto'] = $request->file('foto')->store('barangs', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $data['foto'] = null;
        }

        $barang->update($data);

        return redirect()->route('barang.index')
            ->with('success', 'Barang "'.$barang->kode_barang.'" berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $kodeBarang = $barang->kode_barang;

        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Barang "'.$kodeBarang.'" berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(?Barang $barang = null): array
    {
        return [
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_barang' => ['required', 'string', 'max:20', Rule::unique('barangs', 'kode_barang')->ignore($barang?->id)],
            'nama_barang' => 'required|string|min:3|max:150',
            'spesifikasi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'status' => 'required|in:Tersedia,Dipinjam,Maintenance',
        ];
    }
}
