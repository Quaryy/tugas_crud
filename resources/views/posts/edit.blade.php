@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Postingan</h3>

    <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $post->judul) }}">
        </div>

        <div class="mb-3">
            <label for="profile_id" class="form-label">Penulis</label>
            <select name="profile_id" class="form-select">
                @foreach($profiles as $profile)
                    <option value="{{ $profile->id }}" {{ $post->profile_id == $profile->id ? 'selected' : '' }}>
                        {{ $profile->pengguna->nama ?? '-' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="isi" class="form-label">Isi</label>
            <textarea name="isi" class="form-control">{{ old('isi', $post->isi) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" name="foto" class="form-control">
            @if($post->foto)
                <img src="{{ asset('uploads/' . $post->foto) }}" alt="" width="100" class="mt-2">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
