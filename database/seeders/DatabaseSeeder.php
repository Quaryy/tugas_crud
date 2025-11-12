<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pengguna;
use App\Models\Profile;
use App\Models\Postingan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // === ADMIN ===
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@crudcb.com',
            'password' => Hash::make('password123'),
            'role' => 'admin', // role admin
        ]);

        // $adminProfile = Profile::create([
        //     'user_id' => $admin->id,
        //     'bio' => 'Ini bio admin.',
        //     'umur' => 30,
        //     'no_hp' => '081234567890',
        //     'alamat' => 'Jl. Raya Admin No.1',
        // ]);

        // Postingan::create([
        //     'profile_id' => $adminProfile->id,
        //     'judul' => 'Postingan Admin 1',
        //     'isi' => 'Ini isi dari postingan pertama admin.',
        //     'foto' => null,
        // ]);

        // Postingan::create([
        //     'profile_id' => $adminProfile->id,
        //     'judul' => 'Postingan Admin 2',
        //     'isi' => 'Ini isi dari postingan kedua admin.',
        //     'foto' => null,
        // ]);

        // === USER BIASA ===
        $user = User::create([
            'name' => 'User',
            'email' => 'user@crudcb.com',
            'password' => Hash::make('user12345'),
            'role' => 'user', // role user
        ]);

        // $userProfile = Profile::create([
        //     'user_id' => $user->id,
        //     'bio' => 'Ini bio pengguna biasa.',
        //     'umur' => 20,
        //     'no_hp' => '089876543210',
        //     'alamat' => 'Jl. Pengguna No.2',
        // ]);

        // Postingan::create([
        //     'profile_id' => $userProfile->id,
        //     'judul' => 'Postingan User 1',
        //     'isi' => 'Ini postingan pertama dari user biasa.',
        //     'foto' => null,
        // ]);

        // Postingan::create([
        //     'profile_id' => $userProfile->id,
        //     'judul' => 'Postingan User 2',
        //     'isi' => 'Ini postingan kedua dari user biasa.',
        //     'foto' => null,
        // ]);
    }
}
