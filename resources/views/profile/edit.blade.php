@extends('layouts.app')

@section('content')
<div class="container">

    <div class="card p-4">
        <h4>Edit Profile</h4>

        <form action="/profile/update" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="desc" class="form-control">{{ auth()->user()->desc }}</textarea>
            </div>

            <div class="mb-3">
                <label>Foto</label><br>
                <img src="{{ auth()->user()->photo ? asset('storage/'.auth()->user()->photo) : 'https://via.placeholder.com/80' }}"
                    width="80" class="mb-2 rounded"><br>
                <input type="file" name="photo" class="form-control">
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="/dashboard" class="btn btn-secondary">Kembali</a>

        </form>
    </div>

</div>
@endsection