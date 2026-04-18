<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index(Request $r)
    {
        $data = Barang::when($r->search, function ($q) use ($r) {
                $q->where('nama_barang', 'like', '%' . $r->search . '%');
            })
            ->latest()
            ->paginate(5);

        return view('barang.index', compact('data'));
    }

    public function store(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'image' => 'nullable|image|max:2048'
        ]);

        $gambar = $req->file('image')
            ? $req->file('image')->store('barang', 'public')
            : null;

        Barang::create([
    'user_id' => auth()->id(),
    'nama_barang' => $req->nama,
    'stok' => $req->stok,
    'harga' => $req->harga,
    'image' => $gambar,
]);

        return back()->with('success', 'Barang berhasil ditambahkan!');
    }
    public function update(Request $req, $id)
{
    $req->validate([
        'nama' => 'required',
        'stok' => 'required',
        'harga' => 'required',
        'image' => 'nullable|image'
    ]);

    $barang = Barang::findOrFail($id);

    if ($req->hasFile('image')) {

        // hapus gambar lama
        if ($barang->image) {
            \Storage::disk('public')->delete($barang->image);
        }

        // simpan gambar baru
        $path = $req->file('image')->store('barang', 'public');
        $barang->image = $path;
    }

    $barang->nama_barang = $req->nama;
    $barang->stok = $req->stok;
    $barang->harga = $req->harga;

    $barang->save();

    return back()->with('success', 'Barang berhasil diupdate!');
}

    public function destroy($id)
{
    $barang = Barang::findOrFail($id);

    if ($barang->image) {
        \Storage::disk('public')->delete($barang->image);
    }

    $barang->delete();

    return back()->with('success', 'Barang berhasil dihapus!');
}
}