<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of all posts.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts = Post::whereIn('status', ['published', 'draft']) // Sementara tampilkan draft juga untuk testing
            ->orderBy('published_at', 'desc')
            ->paginate(6);
            
        $categories = Category::all();
        
        return view('frontend.blog.index', compact('posts', 'categories'));
    }

    /**
     * Display the specified post.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        
        // Get related posts
        $relatedPosts = Post::where('status', 'published')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();
            
        return view('frontend.blog.show', compact('post', 'relatedPosts'));
    }
    
    /**
     * Display posts by category.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        $posts = Post::where('status', 'published')
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->paginate(6);
            
        $categories = Category::all();
        
        return view('frontend.blog.category', compact('posts', 'categories', 'category'));
    }
}