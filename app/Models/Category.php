<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    
    // --- TAMBAHKAN INI ---
    protected $fillable = [
        'name',
        'slug',
    ];
    // ---------------------

    // Jika Anda ingin mendefinisikan relasi dengan Post (opsional saat ini, tapi bagus untuk masa depan)
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}