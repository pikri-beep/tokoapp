<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Barang;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct()
    {
        if(!auth()->user()->isAdmin()) abort(403);
    }

    public function index(){
        $data = Supplier::with('barang')->paginate(5);
        $barangs = Barang::all();
        return view('supplier.index', compact('data','barangs'));
    }

    public function store(Request $req){
        Supplier::create([
            'barang_id'=>$req->barang_id,
            'nama_supplier'=>$req->nama_supplier
        ]);
        return back();
    }

    public function destroy($id){
        Supplier::destroy($id);
        return back();
    }
}