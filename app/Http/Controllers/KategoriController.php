<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Barang;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function __construct()
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403);
        }
    }

    public function index()
    {
        $data = Kategori::with('barang')->paginate(5);
        $barangs = Barang::all();
        return view('kategori.index', compact('data', 'barangs'));
    }

    public function store(Request $req)
    {
        Kategori::create([
            'barang_id' => $req->barang_id,
            'nama_kategori' => $req->nama_kategori
        ]);

        return back();
    }
    public function update(Request $req, $id){
    Kategori::find($id)->update([
        'barang_id'=>$req->barang_id,
        'nama_kategori'=>$req->nama_kategori
    ]);

    return back();
}
    public function destroy($id)
    {
        Kategori::destroy($id);
        return back();
    }
}