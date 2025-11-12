@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Detail Profile</h3>

    {{-- Info Profile --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">{{ $profile->pengguna->user->name ?? 'Nama Tidak Ada' }}</h5>
        </div>
        <div class="card-body">
            <p><strong>Bio:</strong> {{ $profile->bio ?? '-' }}</p>
            <p><strong>Umur:</strong> {{ $profile?->umur ?? '-' }}</p>
            <p><strong>No HP:</strong> {{ $profile->no_hp ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $profile->alamat ?? '-' }}</p>
        </div>
    </div>

    {{-- Daftar Postingan --}}
    <h4 class="mb-3">Postingan</h4>
    @if($profile->postingan->count() > 0)
        <div class="row g-3">
            @foreach($profile->postingan as $post)
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $post->judul }}</h5>
                            <p class="card-text">{{ Str::limit($post->isi, 150) }}</p>
                            @if($post->foto)
                                <img src="{{ asset('uploads/'.$post->foto) }}" alt="Foto Postingan" class="img-fluid rounded mb-2" style="max-height: 200px; object-fit: cover;">
                            @endif
                        </div>
                        <div class="card-footer text-muted small">
                            Dibuat: {{ $post->created_at->format('d M Y H:i') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Belum ada postingan.</p>
    @endif

    <a href="{{ route('profiles.index') }}" class="btn btn-secondary mt-4">Kembali</a>
</div>
@endsection
