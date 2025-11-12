@extends('layouts.app')

@section('content')
{{-- ✅ NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Admin Panel
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                {{-- Home --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="bi bi-house-door"></i> Home
                    </a>
                </li>

                <!-- {{-- Tambah Akun --}}
                <li class="nav-item">
                    <button class="btn btn-link nav-link text-warning" data-bs-toggle="modal" data-bs-target="#tambahUserModal">
                        <i class="bi bi-person-plus-fill"></i> Tambah Akun
                    </button>
                </li> -->

                {{-- Logout --}}
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link text-danger">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- ✅ DASHBOARD CONTENT --}}
@php
    use App\Models\User;
    use App\Models\Profile;
    use App\Models\Postingan;

    $totalUsers = User::count();
    $totalProfiles = Profile::count();
    $totalPosts = Postingan::count();
@endphp

{{-- ✅ ALERT SUKSES --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3 mx-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="container py-5 text-center">
    <div class="card shadow-lg border-0 rounded-4 p-5">
        <h2 class="fw-bold text-primary mb-3">
            <i class="bi bi-house-door"></i> Selamat Datang di Dashboard
        </h2>
        <p class="text-muted fs-5">
            Halo, <strong>{{ Auth::user()->name }}</strong> 👋<br>
            Ini adalah halaman utama dashboard Anda.
        </p>

        {{-- 📊 Statistik Ringkas --}}
        <div class="row mt-5">
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0 rounded-3 py-4 bg-light">
                    <h5 class="fw-bold text-primary mb-1"><i class="bi bi-people"></i> Pengguna</h5>
                    <h2 class="fw-bold text-dark">{{ $totalUsers }}</h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0 rounded-3 py-4 bg-light">
                    <h5 class="fw-bold text-success mb-1"><i class="bi bi-person-badge"></i> Profil</h5>
                    <h2 class="fw-bold text-dark">{{ $totalProfiles }}</h2>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0 rounded-3 py-4 bg-light">
                    <h5 class="fw-bold text-info mb-1"><i class="bi bi-journal-text"></i> Postingan</h5>
                    <h2 class="fw-bold text-dark">{{ $totalPosts }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ MODAL TAMBAH AKUN --}}
<div class="modal fade" id="tambahUserModal" tabindex="-1" aria-labelledby="tambahUserLabel" aria-hidden="true">
    <div class="modal-dialog">
        {{-- 🔧 FIX: route diganti ke admin.users.store --}}
        <form action="{{ route('admin.users.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="tambahUserLabel"><i class="bi bi-person-plus"></i> Tambah Akun Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                {{-- Role --}}
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
