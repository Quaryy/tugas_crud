<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    use HasFactory;

    protected $table = 'pengguna';
    protected $fillable = ['nama', 'email', 'alamat'];

    // Relasi 1:N ke posts
    public function posts()
    {
        return $this->hasMany(Post::class, 'pengguna_id');
    }

    // Relasi 1:1 ke profile
    public function profile()
    {
        return $this->hasOne(Profile::class, 'pengguna_id');
    }
}
