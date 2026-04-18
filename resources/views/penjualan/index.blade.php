@extends('layouts.app')
@section('content')

<div class="card p-4">

    <h4 class="text-primary fw-bold mb-3">Data Penjualan</h4>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#create">
        + Tambah Penjualan
    </button>
    <table class="table table-hover">
        <tr>
            <th>No</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Total</th>
        </tr>

        @foreach($data as $i => $d)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $d->barang->nama ?? '-' }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>Rp {{ number_format($d->total) }}</td>
        </tr>
        @endforeach

    </table>

    {{ $data->links() }}

</div>

@endsection
<div class="modal fade" id="create">
    <div class="modal-dialog">
        <div class="modal-content p-3">

            <form method="POST" action="/penjualan">
                @csrf

                <label>Barang</label>
                <select name="barang_id" class="form-control mb-2">
                    @foreach($barangs as $b)
                    <option value="{{ $b->id }}">{{ $b->nama }}</option>
                    @endforeach
                </select>
                <select name="tipe" class="form-control mb-2">
                    <option value="masuk">Masuk</option>
                    <option value="keluar">Keluar</option>
                </select>
                <input name="jumlah" class="form-control mb-2" placeholder="Jumlah">

                <button class="btn btn-primary">Simpan</button>

            </form>

        </div>
    </div>
</div>