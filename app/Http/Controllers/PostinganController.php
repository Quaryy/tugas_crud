<?php

namespace App\Http\Controllers;

use App\Models\Postingan;
use App\Models\Profile;
use Illuminate\Http\Request;

class PostinganController extends Controller
{
    // Menampilkan semua postingan
    public function index()
    {
        // eager loading: profile → pengguna
        $posts = Postingan::with('profile.pengguna')->get();
        return view('posts.index', compact('posts'));
    }

    // Menampilkan form create postingan
    public function create()
    {
        // ambil semua profile beserta pengguna
        $profiles = Profile::with('pengguna')->get();
        return view('posts.create', compact('profiles'));
    }

    // Menyimpan postingan baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'judul'      => 'required|string|max:255',
            'isi'        => 'required|string',
            'foto'       => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // simpan foto jika ada
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['foto'] = $filename;
        }

        Postingan::create($data);

        return redirect()->route('posts.index')->with('success', 'Postingan berhasil dibuat!');
    }

    // Menampilkan detail postingan
    public function show(Postingan $post)
    {
        $post->load('profile.pengguna'); // eager load relasi
        return view('posts.show', compact('post'));
    }

    // Menampilkan form edit postingan
    public function edit(Postingan $post)
    {
        $profiles = Profile::with('pengguna')->get();
        return view('posts.edit', compact('post', 'profiles'));
    }

    // Update postingan
    public function update(Request $request, Postingan $post)
    {
        $data = $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'judul'      => 'required|string|max:255',
            'isi'        => 'required|string',
            'foto'       => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // update foto jika ada
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $data['foto'] = $filename;
        }

        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'Postingan berhasil diperbarui!');
    }

    // Hapus postingan
    public function destroy(Postingan $post)
    {
        // hapus foto dari folder jika ada
        if ($post->foto && file_exists(public_path('uploads/'.$post->foto))) {
            unlink(public_path('uploads/'.$post->foto));
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Postingan berhasil dihapus!');
    }
}
