@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Data Pengguna</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('pengguna.store') }}" method="POST">
                @csrf

                {{-- Input Nama --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama</label>
                    <input 
                        type="text" 
                        name="nama" 
                        value="{{ old('nama') }}" 
                        class="form-control @error('nama') is-invalid @enderror" 
                        placeholder="Masukkan nama..." 
                        required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input Email --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        class="form-control @error('email') is-invalid @enderror" 
                        placeholder="Masukkan email..." 
                        required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Input Alamat --}}
                <!-- <div class="mb-3">
                    <label class="form-label fw-bold">Alamat</label>
                    <textarea 
                        name="alamat" 
                        class="form-control @error('alamat') is-invalid @enderror" 
                        rows="3" 
                        placeholder="Masukkan alamat...">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> -->

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
