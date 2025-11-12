@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-primary text-white">
            <h4>Tambah Profile</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('profiles.store') }}" method="POST">
                @csrf

                {{-- Pilih Pengguna dari tabel penggunas --}}
                <div class="mb-3">
                    <label for="pengguna_id" class="form-label">Pengguna</label>
                    <select name="pengguna_id" id="pengguna_id" class="form-control text-dark" required>
                        <option value="" disabled selected>-- Pilih Pengguna --</option>
                        @forelse($penggunas as $pengguna)
                            <option value="{{ $pengguna->id }}">
                                {{ $pengguna->nama ?? 'Nama Tidak Ada' }}
                            </option>
                        @empty
                            <option value="" disabled>-- Belum ada pengguna --</option>
                        @endforelse
                    </select>
                </div>

                {{-- Bio --}}
                <div class="mb-3">
                    <label for="bio" class="form-label">Bio</label>
                    <input type="text" name="bio" class="form-control" required>
                </div>

                {{-- Umur --}}
                <div class="mb-3">
                    <label for="umur" class="form-label">Umur</label>
                    <input type="number" name="umur" class="form-control" min="0">
                </div>

                {{-- Alamat --}}
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" name="alamat" class="form-control">
                </div>

                {{-- No HP --}}
                <div class="mb-3">
                    <label for="no_hp" class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control">
                </div>

                {{-- Tombol aksi --}}
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('profiles.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
