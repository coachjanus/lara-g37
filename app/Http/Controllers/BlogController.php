<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;

use App\Models\{Post, Category};

class BlogController extends Controller
{
    public function index()
    {
        // $posts = DB::table('posts') -> paginate(6);
        $categories = Category::all();
        // $posts = Post::latest() -> paginate(6);
        // dd($posts);
        // $posts = Post::where('status', 'published') -> latest() -> paginate(6);
        $posts = Post::with('user', 'category')->where('status', 'published') -> orderBy('published_at', 'desc') -> paginate(6);
            
        return view('blog.index', ['posts' => $posts, 'categories' => $categories,   'pageTitle' => 'Blog Posts']);
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug) -> first();
        return view('blog.detail', ['post' => $post, 'pageTitle' => $post->title]);
    }
}

