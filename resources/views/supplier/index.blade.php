@extends('layouts.app')
@section('content')

<div class="card p-4">

    <h4>Supplier</h4>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#create">+ Tambah</button>

    <table class="table table-hover">
        <tr>
            <th>Gambar</th>
            <th>Barang</th>
            <th>Supplier</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $d)
        <tr>
            <td>
                <img src="{{ $d->gambar ? asset('storage/'.$d->gambar) : 'https://via.placeholder.com/60' }}"
                    width="60">
            </td>
            <td>{{ $d->barang->nama_barang }}</td>
            <td>{{ $d->nama_supplier }}</td>

            <td>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                    data-bs-target="#edit{{ $d->id }}">Edit</button>

                <form id="del{{ $d->id }}" action="/supplier/{{ $d->id }}" method="POST">
                    @csrf @method('DELETE')
                    <button onclick="hapus('del{{ $d->id }}')" type="button"
                        class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>

        {{-- EDIT --}}
        <div class="modal fade" id="edit{{ $d->id }}">
            <div class="modal-dialog">
                <div class="modal-content p-3">

                    <form method="POST" action="/supplier/{{ $d->id }}" enctype="multipart/form-data">
                        @csrf @method('PUT')

                        <select name="barang_id" class="form-control mb-2">
                            @foreach($barangs as $b)
                            <option value="{{ $b->id }}" {{ $d->barang_id == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_barang }}
                            </option>
                            @endforeach
                        </select>

                        <input name="nama_supplier" value="{{ $d->nama_supplier }}" class="form-control mb-2">

                        <input type="file" name="gambar" class="form-control mb-2">

                        <button class="btn btn-warning">Update</button>
                    </form>

                </div>
            </div>
        </div>

        @endforeach
    </table>

    {{ $data->links() }}

</div>

{{-- CREATE --}}
<div class="modal fade" id="create">
    <div class="modal-dialog">
        <div class="modal-content p-3">

            <form method="POST" action="/supplier" enctype="multipart/form-data">
                @csrf

                <select name="barang_id" class="form-control mb-2">
                    @foreach($barangs as $b)
                    <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                    @endforeach
                </select>

                <input name="nama_supplier" class="form-control mb-2" placeholder="Nama Supplier">

                <input type="file" name="gambar" class="form-control mb-2">

                <button class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
</div>

@endsection