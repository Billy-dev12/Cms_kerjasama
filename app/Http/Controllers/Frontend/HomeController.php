<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Gallery;
use App\Models\Post;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get featured programs (fetch 5 as requested)
        $featuredPrograms = Program::take(5)->get();
        
        // Get gallery photos from 'galeri-alumni'
        $gallery = Gallery::where('slug', 'galeri-alumni')->with(['images' => function($query) {
            $query->orderBy('sort', 'asc');
        }])->first();

        $galleryPhotos = $gallery ? $gallery->images : collect([]);
        
        // Get recent posts
        $recentPosts = Post::where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();
        
        return view('frontend.home', compact('featuredPrograms', 'galleryPhotos', 'recentPosts'));
    }
}