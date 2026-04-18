@extends('layouts.app')
@section('content')

<div class="card p-4">

    <h4>Barang</h4>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#create">+ Tambah</button>

    <form class="mb-3">
        <input name="search" class="form-control" placeholder="Cari...">
    </form>

    <table class="table table-hover">
        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $d)
        <tr>
            <td><img src="{{ $d->image ? asset('storage/'.$d->image) : 'https://via.placeholder.com/60' }}" width="60">
            </td>
            <td>{{ $d->nama_barang }}</td>
            <td>{{ $d->stok }}</td>
            <td>{{ $d->harga }}</td>

            <td>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                    data-bs-target="#edit{{ $d->id }}">Edit</button>

                <form id="del{{ $d->id }}" action="/barang/{{ $d->id }}" method="POST">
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
                    <form method="POST" action="/barang/{{ $d->id }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <input name="nama" value="{{ $d->nama_barang }}" class="form-control mb-2">
                        <input name="stok" value="{{ $d->stok }}" class="form-control mb-2">
                        <input name="harga" value="{{ $d->harga }}" class="form-control mb-2">

                        <input type="file" name="image" class="form-control mb-2">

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

            <form method="POST" action="/barang" enctype="multipart/form-data">
                @csrf

                <input name="nama" class="form-control mb-2" placeholder="Nama">
                <input name="stok" class="form-control mb-2" placeholder="Stok">
                <input name="harga" class="form-control mb-2" placeholder="Harga">

                <input type="file" name="image" class="form-control mb-2">

                <button class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
</div>
<script>
function hapus(id) {
    if (confirm('Yakin hapus?')) {
        document.getElementById(id).submit();
    }
}
</script>
@endsection