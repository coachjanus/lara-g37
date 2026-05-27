<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function index()
    {
        $posts = DB::table('posts') -> paginate(6);
        $categories = DB::table('categories') -> get();
            
        return view('blog.index', ['posts' => $posts, 'categories' => $categories,   'pageTitle' => 'Blog Posts']);
    }

    public function show($slug)
    {
        $post = DB::table('posts') -> where('slug', $slug) -> first();
        return view('blog.detaile', ['post' => $post, 'pageTitle' => $post->title]);
    }
}

