@extends('layouts.app')

@section('content')
{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-uppercase" href="{{ route('pengguna.index') }}">
            <i class="bi bi-database-fill"></i> CRUDCB
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('pengguna*') ? 'active' : '' }}" href="{{ route('pengguna.index') }}">
                        <i class="bi bi-people-fill"></i> Pengguna
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('profiles*') ? 'active' : '' }}" href="{{ route('profiles.index') }}">
                        <i class="bi bi-person-badge-fill"></i> Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('posts*') ? 'active' : '' }}" href="{{ route('posts.index') }}">
                        <i class="bi bi-file-earmark-text-fill"></i> Postingan
                    </a>
                </li>
            </ul>

            {{-- Logout Button --}}
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                @auth
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- KONTEN UTAMA --}}
<div class="container">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="bi bi-people-fill"></i> Daftar Profil</h4>
            <!-- <a href="{{ route('profiles.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Profil
            </a> -->
        </div>

        <div class="card-body">
            {{-- Pesan sukses --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="flashMessage">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive mt-2">
                <table class="table table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Jumlah Postingan</th>
                            <th style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($profiles as $index => $profile)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $profile->pengguna->nama ?? '-' }}</td>
                                <td>{{ $profile->pengguna->email ?? '-' }}</td>
                                <td>{{ $profile->alamat ?? '-' }}</td>
                                <td>{{ $profile->no_hp ?? '-' }}</td>
                                <td class="text-center">{{ $profile->postingan->count() }}</td>
                                <td class="text-center">
                                    <a href="{{ route('profiles.show', $profile->id) }}" class="btn btn-info btn-sm me-1">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('profiles.edit', $profile->id) }}" class="btn btn-warning btn-sm me-1">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('profiles.destroy', $profile->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    <i class="bi bi-emoji-frown"></i> Belum ada data profil.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Auto hide flash message --}}
<script>
    setTimeout(() => {
        const alert = document.getElementById('flashMessage');
        if(alert){
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 500);
        }
    }, 4000);
</script>
@endsection
