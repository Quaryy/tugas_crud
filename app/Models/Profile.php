<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengguna_id',
        'bio',
        'umur',
        'no_hp',
        'alamat',
    ];

    // 🔹 Relasi ke model Pengguna
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    // 🔹 Relasi alias untuk User (agar kompatibel dengan with('user'))
    public function user()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    // 🔹 Relasi ke Postingan
    public function postingan()
    {
        return $this->hasMany(Postingan::class, 'profile_id');
    }
}
