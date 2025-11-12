@extends('layouts.app')

@section('content')
{{-- ✅ NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Admin Panel
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                {{-- Dashboard --}}
                <li class="nav-item mx-2">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                </li>

                {{-- Akun --}}
                <li class="nav-item mx-2">
                    <a href="{{ route('admin.users.index') }}" 
                       class="btn btn-gradient text-white fw-semibold px-3 py-2 rounded-3 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Akun
                    </a>
                </li>

                {{-- Logout --}}
                <li class="nav-item mx-2">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger fw-semibold px-3 py-2 rounded-3">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- ✅ MAIN CONTENT --}}
<div class="container mt-5 pt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-warning"><i class="bi bi-pencil-square"></i> Edit Akun</h2>
        <p class="text-muted">Perbarui informasi akun pengguna di bawah ini.</p>
    </div>

    <div class="d-flex justify-content-center">
        <div class="card glass-card shadow-lg border-0 p-4" style="width: 500px;">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-3"
                        value="{{ $user->name }}" placeholder="Masukkan nama pengguna" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-3"
                        value="{{ $user->email }}" placeholder="Masukkan alamat email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Role</label>
                    <select name="role" class="form-select form-select-lg rounded-3" required>
                        <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password (Opsional)</label>
                    <input type="password" name="password" class="form-control form-control-lg rounded-3"
                        placeholder="Kosongkan jika tidak diubah">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary px-4 py-2 rounded-3">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-gradient text-white fw-semibold px-4 py-2 rounded-3">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ✅ STYLE TAMBAHAN --}}
<style>
    body {
        background: linear-gradient(135deg, #f7faff, #e9f5ff);
        min-height: 100vh;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(8px);
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
    }

    .btn-gradient {
        background: linear-gradient(90deg, #ffb300, #ff8800);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        background: linear-gradient(90deg, #ff8800, #ffb300);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(255, 136, 0, 0.4);
    }

    .navbar .nav-link.active {
        color: #ffb300 !important;
        font-weight: bold;
    }
</style>
@endsection
