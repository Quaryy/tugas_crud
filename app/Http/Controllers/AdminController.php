<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;
use App\Models\Postingan;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin.
     */
    public function index()
    {
        $totalUsers = User::count();
        $totalProfiles = Profile::count();
        $totalPosts = Postingan::count();

        return view('admin.dashboard', compact('totalUsers', 'totalProfiles', 'totalPosts'));
    }

    /**
     * Simpan akun baru dari modal Tambah Akun.
     */
    public function storeUser(Request $request)
    {
        // 🔒 Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user',
        ]);

        // 🧩 Simpan ke database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // ✅ Redirect kembali ke dashboard
        return redirect()->route('admin.dashboard')->with('success', 'Akun baru berhasil dibuat!');
    }
}
