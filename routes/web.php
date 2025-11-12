<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostinganController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Models\User;
use App\Models\Profile;
use App\Models\Postingan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🔹 HALAMAN LOGIN (untuk guest saja)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

    Route::post('/login/custom', function (Request $request) {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // 🔑 Cek role saat login
            if ($request->role === 'admin' && $user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($request->role === 'user' && $user->role === 'user') {
                return redirect()->route('pengguna.index');
            } else {
                Auth::logout();
                return back()->withErrors(['role' => 'Role tidak sesuai dengan akun kamu!']);
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    })->name('login.custom');
});

// 🔹 SEMUA ROUTE UNTUK USER YANG SUDAH LOGIN
Route::middleware('auth')->group(function () {

    // ✅ LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | 🔧 ADMIN ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->group(function () {
        // ✅ Dashboard Admin
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // ✅ Tambah Akun (dari modal dashboard lama)
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');

        // ✅ CRUD Akun Lengkap (Create/Edit/Delete User) via UserController
        Route::get('/users', [UserController::class, 'index'])->name('users.index');       // daftar akun
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create'); // form tambah akun
        Route::post('/users/create', [UserController::class, 'store'])->name('users.save');   // simpan akun baru
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');  // form edit akun
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');   // update akun
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy'); // hapus akun
    });

    /*
    |--------------------------------------------------------------------------
    | 👤 USER ROUTES
    |--------------------------------------------------------------------------
    */

    // ✅ Halaman utama user (pengguna biasa)
    Route::get('/', [PenggunaController::class, 'index'])->name('pengguna.index');

    // ✅ CRUD Pengguna
    Route::resource('pengguna', PenggunaController::class);

    // ✅ CRUD Profil
    Route::resource('profiles', ProfileController::class);

    // ✅ CRUD Postingan
    Route::resource('posts', PostinganController::class);
});
