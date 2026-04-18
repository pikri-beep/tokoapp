@extends('layouts.app')
@section('content')

<div class="card p-4">

    <h4>Kategori</h4>

    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#create">+ Tambah</button>

    <table class="table table-hover">
        <tr>
            <th>Barang</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $d)
        <tr>
            <td>{{ $d->barang->nama_barang }}</td>
            <td><span class="badge bg-primary">{{ $d->nama_kategori }}</span></td>

            <td>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                    data-bs-target="#edit{{ $d->id }}">Edit</button>

                <form id="del{{ $d->id }}" action="/kategori/{{ $d->id }}" method="POST">
                    @csrf @method('DELETE')
                    <button onclick="hapus('del{{ $d->id }}')" type="button"
                        class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>

        {{-- MODAL EDIT --}}
        <div class="modal fade" id="edit{{ $d->id }}">
            <div class="modal-dialog">
                <div class="modal-content p-3">

                    <form method="POST" action="/kategori/{{ $d->id }}">
                        @csrf @method('PUT')

                        <select name="barang_id" class="form-control mb-2">
                            @foreach($barangs as $b)
                            <option value="{{ $b->id }}" {{ $d->barang_id == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_barang }}
                            </option>
                            @endforeach
                        </select>

                        <select name="nama_kategori" class="form-control mb-2">
                            <option {{ $d->nama_kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                            <option {{ $d->nama_kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                            <option {{ $d->nama_kategori == 'Obat-obatan' ? 'selected' : '' }}>Obat-obatan</option>
                            <option {{ $d->nama_kategori == 'Alat Rumah Tangga' ? 'selected' : '' }}>Alat Rumah Tangga
                            </option>
                            <option {{ $d->nama_kategori == 'Sembako' ? 'selected' : '' }}>Sembako</option>
                        </select>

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

            <form method="POST" action="/kategori">
                @csrf

                <select name="barang_id" class="form-control mb-2">
                    @foreach($barangs as $b)
                    <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                    @endforeach
                </select>

                <select name="nama_kategori" class="form-control mb-2">
                    <option>Makanan</option>
                    <option>Minuman</option>
                    <option>Obat-obatan</option>
                    <option>Alat Rumah Tangga</option>
                    <option>Sembako</option>
                </select>

                <button class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
</div>

@endsection