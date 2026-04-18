@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card p-4">
        <h4>Ganti Password</h4>

        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="/password/update" method="POST">
            @csrf

            <div class="mb-3">
                <label>Password Lama</label>
                <input type="password" name="old_password" class="form-control">
            </div>

            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="mb-3">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button class="btn btn-primary">Update Password</button>
            <a href="/dashboard" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection