<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUDCB | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(90deg, #007bff, #00bcd4);
        }
        .navbar-brand, .nav-link, .dropdown-item {
            color: white !important;
            font-weight: 500;
        }
        .nav-link:hover, .dropdown-item:hover {
            color: #ffc107 !important;
        }
        .alert-custom {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 1050;
            min-width: 280px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        /* Tombol Tambah Akun di Navbar */
        .btn-tambah-akun {
            background-color: #ffc107;
            color: #000;
            border-radius: 20px;
            font-weight: 600;
            padding: 6px 16px;
            transition: all 0.3s ease;
        }
        .btn-tambah-akun:hover {
            background-color: #ffca2c;
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    {{-- ✅ Navbar hanya muncul jika bukan di halaman login DAN user adalah admin --}}
    @if (!request()->is('login') && auth()->check() && auth()->user()->role === 'admin')
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> CRUDCB Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    {{-- ✅ Tombol Tambah Akun --}}
                    <li class="nav-item me-2">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-tambah-akun">
                            <i class="bi bi-person-plus"></i> Tambah Akun
                        </a>
                    </li>

                    {{-- ✅ Tombol Daftar Akun --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}" class="nav-link">
                            <i class="bi bi-people"></i> Daftar Akun
                        </a>
                    </li>

                    {{-- ✅ Tombol Logout --}}
                    <li class="nav-item ms-2">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endif

    {{-- ✅ Flash Message (auto-hide) --}}
    @if (session('success'))
        <div id="alert-message" class="alert alert-success alert-custom text-center">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>

        <script>
            // Hilangkan otomatis dalam 3 detik dengan efek fade
            setTimeout(() => {
                const alertBox = document.getElementById('alert-message');
                if (alertBox) {
                    alertBox.style.transition = 'opacity 0.5s ease';
                    alertBox.style.opacity = '0';
                    setTimeout(() => alertBox.remove(), 500);
                }
            }, 3000);
        </script>
    @endif

    {{-- ✅ Konten Utama --}}
    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
