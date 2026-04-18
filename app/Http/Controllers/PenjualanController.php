<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function __construct()
    {
        if(!auth()->user()->isAdmin()) abort(403);
    }

    public function index(){
    $data = Penjualan::paginate(5);
    $barangs = Barang::all();
    return view('penjualan.index', compact('data','barangs'));
}

    public function store(Request $req){
        $barang = Barang::find($req->barang_id);

        Penjualan::create([
            'barang_id'=>$req->barang_id,
            'jumlah'=>$req->jumlah,
            'total'=>$req->jumlah * $barang->harga,
            'tipe'=>'keluar'
        ]);

        $barang->decrement('stok',$req->jumlah);

        return back();
    }

    public function destroy($id){
        Penjualan::destroy($id);
        return back();
    }
}