<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'featured_image',
        'description',
        'benefits',
        'flow',
    ];

    // Konversi field JSON menjadi array PHP
    protected $casts = [
        'benefits' => 'array',
        'flow' => 'array',
    ];
}