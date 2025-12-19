<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    
    // --- TAMBAHKAN INI ---
    protected $fillable = [
        'category_id', 
        'author_id', 
        'title', 
        'slug', 
        'excerpt', 
        'content', 
        'featured_image', 
        'status', 
        'published_at'
    ];
    // ---------------------

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Relasi ke Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke Penulis (User Admin)
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}