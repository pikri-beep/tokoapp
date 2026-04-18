@extends('layouts.app')

@section('content')

<div class="row">

    {{-- PROFILE CARD --}}
    <div class="col-md-6">
        <div class="card card-dashboard p-3">

            <div class="d-flex align-items-center">
                <img src="{{ auth()->user()->photo ? asset('storage/'.auth()->user()->photo) : 'https://via.placeholder.com/80' }}"
                    width="80" height="80" class="rounded-circle me-3">

                <div>
                    <h5>{{ auth()->user()->name }}</h5>
                    <p class="text-muted">{{ auth()->user()->desc ?? 'Belum ada deskripsi' }}</p>
                </div>
            </div>

        </div>
    </div>

    {{-- SHORTCUT --}}
    <div class="col-md-6">
        <div class="card card-dashboard p-3">
            <h5 class="mb-3">Menu Cepat</h5>

            <div class="d-flex gap-2 flex-wrap">

                <a href="/barang" class="btn btn-primary">Barang</a>

                @if(auth()->user()->isAdmin())
                <a href="/kategori" class="btn btn-secondary">Kategori</a>
                <a href="/supplier" class="btn btn-secondary">Supplier</a>
                <a href="/penjualan" class="btn btn-secondary">Penjualan</a>
                @endif

            </div>

        </div>
    </div>

</div>

{{-- EDIT PROFILE --}}
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card card-dashboard p-3">

            <h5>Edit Profile</h5>

            <a href="/profile/edit" class="btn btn-outline-primary">Edit Username & Foto</a>
            <a href="/password/edit" class="btn btn-outline-dark">Ganti Password</a>

        </div>
    </div>
</div>

@endsection