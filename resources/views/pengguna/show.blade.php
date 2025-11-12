@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0"><i class="bi bi-person-lines-fill"></i> Detail Data Pengguna</h4>
        </div>

        <div class="card-body">
            <div class="mb-3">
                <label class="fw-bold text-secondary">
                    <i class="bi bi-person-fill"></i> Nama:
                </label>
                <p class="fs-5 mb-0">{{ $pengguna->nama }}</p>
            </div>

            <div class="mb-3">
                <label class="fw-bold text-secondary">
                    <i class="bi bi-envelope-fill"></i> Email:
                </label>
                <p class="fs-5 mb-0">{{ $pengguna->email }}</p>
            </div>

            <div class="mb-3">
                <label class="fw-bold text-secondary">
                    <i class="bi bi-geo-alt-fill"></i> Alamat:
                </label>
                {{-- Akses alamat dari relasi profile --}}
                <p class="fs-5 mb-0">{{ $pengguna->profile->alamat ?? '-' }}</p>
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>

                <a href="{{ route('pengguna.edit', $pengguna->id) }}" class="btn btn-warning text-white">
                    <i class="bi bi-pencil-square"></i> Edit Data
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
