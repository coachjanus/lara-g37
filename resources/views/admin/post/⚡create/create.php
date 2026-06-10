<?php

use Livewire\Component;
use App\Models\{Post, Category};
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\{Layout, Title};

new #[Layout('layouts::admin')] #[Title('Blog Post Create')]  class extends Component
{
    public $categories = [];

    public $title;
    public $excerpt = '';
    public $content;
    public $category_id = null;
    public $user_id = null;
    
    public $slug = '';
    public $cover_image = null;
    public $status = 'draft';
    public $published_at = null;
    public int $likes_count = 0;
    public int $views_count = 0;


    public function mount()
    {
        $this->categories = Category::pluck('name', 'id')->toArray();
    }

    public function save()
    {
        // $this->validate([
        //     'title' => 'required|string|max:255',
        //     'content' => 'required|string',
        //     'category_id' => 'required|exists:categories,id',
        //     'excerpt' => 'nullable|string|max:255',
        // ]);

        $this->slug = Str::slug($this->title);
        $this->user_id = Auth::id();
        $this->cover_image = "https://picsum.photos/id/1/200/300";

        // Post::create([
        //     'title' => $this->title,
        //     'content' => $this->content,
        //     'category_id' => $this->category_id,
        //     'excerpt' => $this->excerpt,
        //     'slug' => $this->slug,
        //     'cover_image' => $this->cover_image,
        //     'status' => $this->status,
        //     'published_at' => $this->published_at,
        //     'user_id' => $this->user_id,
        //     'likes_count' => $this->likes_count,
        //     'views_count' => $this->views_count,
        // ]);


        Post::create(
        $this->only(['title', 'slug', 'content', 'excerpt', 'category_id', 'cover_image', 'status', 'published_at',
        'user_id', 'likes_count', 'views_count'])
        );


        session()->flash('status', 'Post successfully created.');
        return $this->redirect('/admin/posts');

    }   
    
};