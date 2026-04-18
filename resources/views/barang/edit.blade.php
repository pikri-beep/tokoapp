@extends('layouts.app')

@section('content')

<div class="card p-4">
    <h4>Edit Barang</h4>

    <form method="POST" action="/barang/{{ $data->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input name="nama" value="{{ $data->nama }}" class="form-control mb-2">
        <input name="stok" value="{{ $data->stok }}" class="form-control mb-2">
        <input name="harga" value="{{ $data->harga }}" class="form-control mb-2">

        @if($data->image)
        <img src="{{ asset('storage/'.$data->image) }}" width="80" class="mb-2">
        @endif

        <input type="file" name="image" class="form-control mb-2">

        <button class="btn btn-warning">Update</button>
    </form>
</div>

@endsection