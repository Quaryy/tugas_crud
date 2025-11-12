@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Postingan</h3>
    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="profile_id">Profile</label>
            <select name="profile_id" id="profile_id" class="form-control" required>
                <option value="" disabled selected>-- Pilih Profile --</option>
                @foreach($profiles as $profile)
                    <option value="{{ $profile->id }}">
                        {{ $profile->pengguna?->nama ?? 'Nama Tidak Ada' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="judul">Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="isi">Isi</label>
            <textarea name="isi" class="form-control" rows="5" required></textarea>
        </div>

        <div class="mb-3">
            <label for="foto">Foto (opsional)</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
