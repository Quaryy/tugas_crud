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
                       class="btn btn-gradient text-white fw-semibold px-3 py-2 rounded-3">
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

{{-- ✅ MAIN CONTENT --}}
<div class="container mt-5 pt-5">
    {{-- Judul Halaman --}}
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary"><i class="bi bi-people"></i> Daftar Akun</h2>
        <p class="text-muted">Kelola semua akun pengguna yang terdaftar di sistem.</p>
    </div>

    {{-- ✅ Tombol Tambah Akun --}}
    <div class="mb-3 text-end">
        <a href="{{ route('admin.users.create') }}" class="btn btn-gradient px-4 py-2 fw-semibold text-white rounded-3">
            <i class="bi bi-person-plus-fill"></i> Tambah Akun Baru
        </a>
    </div>

    {{-- ✅ TABEL DATA --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $i => $user)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'primary' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.users.edit', $user->id) }}" 
                                       class="btn btn-sm btn-warning me-1">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $user->id) }}" 
                                          method="POST" class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada akun terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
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
    .table thead th {
        white-space: nowrap;
    }
</style>
@endsection
