<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    // Tampilkan form create
    public function create()
    {
        return view('create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:100',
            'satuan'      => 'required|string|max:50',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
        ]);

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'satuan'      => $request->satuan,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
        ]);

        return redirect()->route('barang.create')->with('success', 'Barang berhasil disimpan!');
    }

    // INDEX: mendukung search (q) dan pagination
    public function index(Request $request)
    {
        $q = $request->query('q'); // ambil query string 'q' jika ada
        $perPage = 10; // ubah sesuai kebutuhan

        $barangs = Barang::when($q, function ($query, $q) {
            $query->where('nama_barang', 'like', "%{$q}%")
                ->orWhere('satuan', 'like', "%{$q}%")
                ->orWhere('id', $q);
        })
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->withQueryString(); // agar ?q tetap ada saat paging

        return view('index', compact('barangs'));
    }

    // EDIT: tampilkan form edit
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('edit', compact('barang'));
    }

    // UPDATE: proses edit
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:100',
            'satuan'      => 'required|string|max:50',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric'
        ]);

        $barang = Barang::findOrFail($id);

        $barang->update([
            'nama_barang' => $request->nama_barang,
            'satuan'      => $request->satuan,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
        ]);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diupdate!');
    }

    // DESTROY: hapus data
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus!');
    }
}
