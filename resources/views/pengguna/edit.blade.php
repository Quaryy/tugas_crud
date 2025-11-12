@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Data Pengguna</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('pengguna.update', $pengguna->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama</label>
                    <input 
                        type="text" 
                        name="nama" 
                        value="{{ old('nama', $pengguna->nama) }}" 
                        class="form-control @error('nama') is-invalid @enderror" 
                        placeholder="Masukkan nama..." 
                        required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        value="{{ old('email', $pengguna->email) }}" 
                        class="form-control @error('email') is-invalid @enderror" 
                        placeholder="Masukkan email..." 
                        required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat --}}
                <!-- <div class="mb-3">
                    <label class="form-label fw-bold">Alamat</label>
                    <textarea 
                        name="alamat" 
                        class="form-control" 
                        rows="3" 
                        placeholder="Masukkan alamat...">{{ old('alamat', $pengguna->alamat) }}</textarea>
                </div> -->

                {{-- Tombol aksi --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-warning text-white">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
