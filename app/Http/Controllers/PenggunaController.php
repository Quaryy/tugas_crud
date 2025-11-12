<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;

class PenggunaController extends Controller
{
    /**
     * Tampilkan semua data pengguna (READ)
     */
    public function index()
    {
        // Ambil semua pengguna beserta relasi profile
        $data = Pengguna::with('profile')->get();

        return view('pengguna.index', compact('data'));
    }

    /**
     * Tampilkan form tambah data (CREATE FORM)
     */
    public function create()
    {
        return view('pengguna.create');
    }

    /**
     * Simpan data baru ke database (STORE)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email|unique:pengguna,email',
            'alamat' => 'nullable|string|max:255',
        ]);

        // Simpan data pengguna
        $pengguna = Pengguna::create($request->only(['nama', 'email']));

        // Buat profile default dengan foreign key pengguna_id
        $pengguna->profile()->create([
            'bio'    => 'Belum ada bio',
            'umur'   => null,
            'alamat' => $request->alamat ?? null,
            'no_hp'  => null
        ]);

        return redirect()->route('pengguna.index')
                         ->with('success', 'Data pengguna berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail data (SHOW)
     */
    public function show($id)
    {
        $pengguna = Pengguna::with('profile')->findOrFail($id);
        return view('pengguna.show', compact('pengguna'));
    }

    /**
     * Tampilkan form edit data (EDIT FORM)
     */
    public function edit($id)
    {
        $pengguna = Pengguna::with('profile')->findOrFail($id);
        return view('pengguna.edit', compact('pengguna'));
    }

    /**
     * Update data di database (UPDATE)
     */
    public function update(Request $request, $id)
    {
        $pengguna = Pengguna::with('profile')->findOrFail($id);

        $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email|unique:pengguna,email,' . $pengguna->id,
            'alamat' => 'nullable|string|max:255',
        ]);

        // Update data pengguna
        $pengguna->update($request->only(['nama', 'email']));

        // Update profile jika ada
        if ($pengguna->profile) {
            $pengguna->profile->update([
                'alamat' => $request->alamat ?? $pengguna->profile->alamat,
            ]);
        }

        return redirect()->route('pengguna.index')
                         ->with('success', 'Data pengguna berhasil diperbarui!');
    }

    /**
     * Hapus data pengguna beserta relasinya (DELETE)
     */
    public function destroy($id)
    {
        $pengguna = Pengguna::with('profile')->findOrFail($id);

        // Hapus profile secara otomatis karena relasi hasOne dengan onDelete cascade
        $pengguna->delete();

        return redirect()->route('pengguna.index')
                         ->with('success', 'Data pengguna beserta relasinya berhasil dihapus!');
    }
}
