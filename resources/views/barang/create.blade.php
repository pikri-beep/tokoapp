@extends('layouts.app')

@section('content')

<div class="card p-4">
    <h4>Tambah Barang</h4>

    <form method="POST" action="/barang" enctype="multipart/form-data">
        @csrf

        <input name="nama" class="form-control mb-2" placeholder="Nama">
        <input name="stok" class="form-control mb-2" placeholder="Stok">
        <input name="harga" class="form-control mb-2" placeholder="Harga">

        <input type="file" name="image" class="form-control mb-2">

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            + Tambah
        </button>
    </form>
</div>

@endsection