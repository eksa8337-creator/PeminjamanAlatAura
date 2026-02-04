<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Peminjaman Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6fa;
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: #050E3C;
            box-shadow: 2px 0 16px rgba(5,14,60,0.10);
        }
        .sidebar .nav-link {
            color: #fff;
            font-weight: 500;
            border-radius: 12px;
            margin-bottom: 10px;
            transition: background 0.2s, color 0.2s;
            padding: 12px 20px;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: #fff;
            color: #050E3C;
        }
        .sidebar .nav-link.logout {
            color: #ff6b81;
        }
        .sidebar .nav-link.logout:hover {
            background: #ff6b81;
            color: #fff;
        }
        .content-area {
            padding: 2rem;
            background: #fff;
            border-radius: 24px;
            margin-top: 2rem;
            box-shadow: 0 2px 32px 0 rgba(5,14,60,0.10);
        }
        .navbar {
            background: #050E3C !important;
            box-shadow: 0 2px 16px 0 rgba(5,14,60,0.10);
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
            color: #fff !important;
        }
        .card, .table {
            border-radius: 18px !important;
            box-shadow: 0 2px 16px 0 rgba(5,14,60,0.08);
        }
        .btn-primary {
            background: #050E3C;
            border: none;
            color: #fff;
            font-weight: 500;
            border-radius: 10px;
        }
        .btn-primary:hover {
            background: #1a225a;
            color: #fff;
        }
        .btn-success {
            background: #1abc9c;
            border: none;
            color: #fff;
            font-weight: 500;
            border-radius: 10px;
        }
        .btn-success:hover {
            background: #16a085;
            color: #fff;
        }
        .btn-warning {
            background: #f7b731;
            border: none;
            color: #fff;
            font-weight: 500;
            border-radius: 10px;
        }
        .btn-warning:hover {
            background: #e2a600;
            color: #fff;
        }
        .btn-danger {
            background: #eb3b5a;
            border: none;
            color: #fff;
            font-weight: 500;
            border-radius: 10px;
        }
        .btn-danger:hover {
            background: #c0392b;
            color: #fff;
        }
        @media (max-width: 768px) {
            .sidebar { min-height: auto; }
            .content-area { margin-top: 1rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Peminjaman Alat</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">{{ Auth::user()->name }}</span>
            </div>
        </div>
    </nav>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar py-4">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard.index') }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('dashboard/alat*') ? 'active' : '' }}" href="{{ route('dashboard.alat.index') }}">
                                Data Alat
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('dashboard/peminjaman*') ? 'active' : '' }}" href="{{ route('dashboard.peminjaman.index') }}">
                                Peminjaman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('dashboard/pengembalian*') ? 'active' : '' }}" href="{{ route('dashboard.pengembalian.index') }}">
                                Pengembalian
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('dashboard/laporan*') ? 'active' : '' }}" href="{{ route('dashboard.laporan') }}">
                                Laporan
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link logout w-100 text-start">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>
            <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4 content-area">
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
