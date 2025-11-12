<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Carbon\Carbon; // Pastikan Carbon di-import

class ProfileController extends Controller
{
    /**
     * Menampilkan semua profile
     */
    public function index()
    {
        // Memuat relasi pengguna dan postingan sekaligus
        $profiles = Profile::with(['pengguna', 'postingan'])->get();

        // Tambahkan atribut umur untuk setiap profile
        $profiles->map(function ($profile) {
            if ($profile->tanggal_lahir) {
                $profile->umur = Carbon::parse($profile->tanggal_lahir)->age;
            } else {
                $profile->umur = null;
            }
            return $profile;
        });

        return view('profiles.index', compact('profiles'));
    }

    /**
     * Menampilkan form tambah profile
     */
    public function create()
    {
        $penggunas = Pengguna::all();
        return view('profiles.create', compact('penggunas'));
    }

    /**
     * Simpan data profile baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'pengguna_id'    => 'required|exists:pengguna,id',
            'bio'            => 'required|string|max:255',
            'alamat'         => 'nullable|string|max:255',
            'no_hp'          => 'nullable|string|max:20',
            'tanggal_lahir'  => 'nullable|date',
            'umur' => 'nullable',
        ]);

        Profile::create([
            'pengguna_id'   => $request->pengguna_id,
            'bio'           => $request->bio,
            'alamat'        => $request->alamat,
            'no_hp'         => $request->no_hp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'umur' => $request->umur
        ]);

        return redirect()->route('profiles.index')->with('success', 'Profile berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail profile
     */
    public function show(Profile $profile)
    {
        $profile->load(['pengguna', 'postingan']);
        // Hitung umur
        return view('profiles.show', compact('profile'));
    }

    /**
     * Menampilkan form edit profile
     */
    public function edit(Profile $profile)
    {
        $penggunas = Pengguna::all();
        return view('profiles.edit', compact('profile', 'penggunas'));
    }

    /**
     * Update data profile
     */
    public function update(Request $request, Profile $profile)
    {
        $request->validate([
            'pengguna_id'    => 'required|exists:pengguna,id',
            'bio'            => 'required|string|max:255',
            'alamat'         => 'nullable|string|max:255',
            'no_hp'          => 'nullable|string|max:20',
            'tanggal_lahir'  => 'nullable|date',
            'umur' => 'nullable',
        ]);

        $profile->update([
            'pengguna_id'   => $request->pengguna_id,
            'bio'           => $request->bio,
            'alamat'        => $request->alamat,
            'no_hp'         => $request->no_hp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'umur' => $request->umur
        ]);

        return redirect()->route('profiles.index')->with('success', 'Profile berhasil diperbarui!');
    }

    /**
     * Hapus profile
     */
    public function destroy(Profile $profile)
    {
        $profile->delete();
        return redirect()->route('profiles.index')->with('success', 'Profile berhasil dihapus!');
    }
}
