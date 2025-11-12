<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Postingan extends Model
{
    use HasFactory;

    protected $table = 'postingan';

    protected $fillable = [
        'profile_id',
        'judul',
        'isi',
        'foto',
    ];

    // Relasi ke profile
    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    // Relasi ke user melalui profile → pengguna → user
    public function user()
    {
        // gunakan eager loaded relations jika ada
        return $this->profile?->pengguna?->user ?? null;
    }
}
