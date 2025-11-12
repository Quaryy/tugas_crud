@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-warning text-dark">
            <h4>Edit Profile</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('profiles.update', $profile->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Pilih Pengguna --}}
                <div class="mb-3">
                    <label for="pengguna_id" class="form-label">Pengguna</label>
                    <select name="pengguna_id" id="pengguna_id" class="form-control text-dark" required>
                        <option value="" disabled>-- Pilih Pengguna --</option>
                        @forelse($penggunas as $pengguna)
                            <option value="{{ $pengguna->id }}" 
                                {{ $profile->pengguna_id == $pengguna->id ? 'selected' : '' }}>
                                {{ $pengguna->nama }}
                            </option>
                        @empty
                            <option value="" disabled>-- Tidak ada pengguna --</option>
                        @endforelse
                    </select>
                </div>

                {{-- Bio --}}
                <div class="mb-3">
                    <label for="bio" class="form-label">Bio</label>
                    <input type="text" name="bio" class="form-control" value="{{ $profile->bio }}" required>
                </div>

                {{-- Umur --}}
                <div class="mb-3">
                    <label for="umur" class="form-label">Umur</label>
                    <input type="number" name="umur" class="form-control" min="0" value="{{ $profile->umur }}">
                </div>

                {{-- Alamat --}}
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" name="alamat" class="form-control" value="{{ $profile->alamat }}">
                </div>

                {{-- No HP --}}
                <div class="mb-3">
                    <label for="no_hp" class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ $profile->no_hp }}">
                </div>

                {{-- Tombol aksi --}}
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('profiles.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
