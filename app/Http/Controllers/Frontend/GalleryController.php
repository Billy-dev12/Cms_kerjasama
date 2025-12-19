<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the gallery page.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $galleries = Gallery::with('images')
            ->whereHas('images')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('frontend.gallery', compact('galleries'));
    }
}