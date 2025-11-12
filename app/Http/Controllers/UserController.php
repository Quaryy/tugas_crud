<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ✅ DASHBOARD ADMIN
    public function dashboard()
    {
        $users = User::all();
        $totalUsers = User::count();

        return view('admin.dashboard', compact('users', 'totalUsers'));
    }

    // ✅ HALAMAN LIST SEMUA USER
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // ✅ HALAMAN CREATE USER
    public function create()
    {
        return view('admin.users.create');
    }

    // ✅ SIMPAN DATA USER BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil dibuat!');
    }

    // ✅ HALAMAN EDIT USER
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // ✅ UPDATE DATA USER
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user',
            'password' => 'nullable|min:6',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil diperbarui!');
    }

    // ✅ HAPUS USER + AUTO-HIDE NOTIF
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        // Pesan sukses akan otomatis hilang dalam 3 detik di view
        return back()->with('success', 'Akun berhasil dihapus!');
    }
}
