<!DOCTYPE html>
<html>

<head>
    <title>Warungku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    body {
        background-color: #f8f9fa;
    }

    .sidebar {
        width: 220px;
        height: 100vh;
        background: #0b3d91;
        color: white;
        position: fixed;
    }

    .sidebar a {
        color: white;
        text-decoration: none;
        display: block;
        padding: 12px;
        border-radius: 8px;
    }

    .sidebar a:hover {
        background: #0d6efd;
    }

    .content {
        margin-left: 230px;
        padding: 20px;
    }

    .card-dashboard {
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .topbar {
        background: white;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 20px;
    }
    </style>
</head>

<body>

    <div class="sidebar p-3">
        <h4 class="mb-4">Warungku</h4>

        <a href="/dashboard">Dashboard</a>
        <a href="/barang">Barang</a>

        @if(auth()->user()->isAdmin())
        <a href="/kategori">Kategori</a>
        <a href="/supplier">Supplier</a>
        <a href="/penjualan">Penjualan</a>
        @endif

        <form method="POST" action="/logout" class="mt-4">
            @csrf
            <button class="btn btn-danger w-100">Logout</button>
        </form>
    </div>

    <div class="content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <h5>Welcome, {{ auth()->user()->name }}</h5>

            <a href="/profile/edit" class="btn btn-primary">Edit Profile</a>
        </div>

        @yield('content')

    </div>

</body>

</html>