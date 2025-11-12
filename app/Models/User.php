<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi mass-assignment.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // ✅ Tambahkan role agar bisa disimpan dari form tambah akun
    ];

    /**
     * Kolom yang disembunyikan dari output JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tipe data yang akan di-cast otomatis.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke model Profile.
     * 1 User bisa punya 1 Profile
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * Relasi ke model Postingan melalui Profile.
     * 1 User -> 1 Profile -> banyak Postingan
     */
    public function postingan()
    {
        return $this->hasManyThrough(Postingan::class, Profile::class);
    }
}
