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
                    <a href="{{ route('admin.dashboard') }}" 
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                </li>

                {{-- Akun --}}
                <li class="nav-item mx-2">
                    <a href="{{ route('admin.users.index') }}" 
                       class="btn btn-gradient fw-semibold text-white px-3 py-2 rounded-3">
                        <i class="bi bi-people-fill"></i> Akun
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

{{-- ✅ DASHBOARD CONTENT --}}
<div class="container mt-5 pt-5">

    {{-- Welcome --}}
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary mb-2">
            <i class="bi bi-speedometer2"></i> Dashboard Admin
        </h2>
        <p class="text-muted fs-5">Halo, <strong>{{ Auth::user()->name }}</strong> 👋</p>
        <p class="text-secondary">Selamat datang di panel admin. Di sini kamu bisa mengelola akun pengguna dan melihat statistik sistem.</p>
    </div>

    {{-- Statistik --}}
    <div class="row g-4 justify-content-center mb-5">
        {{-- Total Akun --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 py-4 text-center bg-light hover-shadow">
                <h5 class="fw-bold text-primary"><i class="bi bi-people"></i> Total Akun</h5>
                <h2 class="fw-bold text-dark">{{ $totalUsers }}</h2>
            </div>
        </div>

        {{-- Total Postingan --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 py-4 text-center bg-light hover-shadow">
                <h5 class="fw-bold text-success"><i class="bi bi-journal-text"></i> Total Postingan</h5>
                <h2 class="fw-bold text-dark">{{ $totalPosts }}</h2>
            </div>
        </div>

        {{-- Total Profile --}}
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 py-4 text-center bg-light hover-shadow">
                <h5 class="fw-bold text-info"><i class="bi bi-person-badge"></i> Total Profile</h5>
                <h2 class="fw-bold text-dark">{{ $totalProfiles }}</h2>
            </div>
        </div>
    </div>

    {{-- Pesan tambahan --}}
    <div class="card shadow-sm border-0 rounded-4 text-center py-4 bg-white">
        <h4 class="fw-bold text-primary mb-3">✨ Selamat Datang di Sistem Manajemen!</h4>
        <p class="text-muted">Gunakan panel ini untuk memantau data pengguna, postingan, dan profil dengan mudah.</p>
    </div>
</div>

{{-- ✅ Tambahan CSS --}}
<style>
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
    .hover-shadow:hover {
        transform: translateY(-4px);
        transition: 0.3s;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }
</style>
@endsection
