<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    use HasFactory;

    protected $table = 'pengguna';
    protected $fillable = ['nama', 'email'];

    // Relasi satu-ke-satu ke Profile
    public function profile()
    {
        return $this->hasOne(Profile::class, 'pengguna_id');
    }
}
