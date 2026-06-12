<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class PostForm extends Form
{
    public ?Post $post;

    #[Validate('required|string|max:255|unique:posts,title|min:5')]
    public $title;
    #[Validate('string|max:255|min:5')]
    public $excerpt;
    #[Validate('required|string')]
    public $content;
    #[Validate('required|exists:categories,id')]
    public $category_id = null;
    public $user_id = null;
    
    // #[Validate('image|max:1024')] // 1MB Max
    public $cover_image = null;
    public $status = 'draft';
    public $published_at = null;
    public int $likes_count = 0;
    public int $views_count = 0;

    public static function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:posts,title|min:5',
            'excerpt' => 'string|max:255|min:5',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            // 'slug' => 'required|string|max:255|unique:posts,slug',
            // 'cover_image' => 'nullable|url',
            // 'status' => 'in:draft,published,archived',
            // 'published_at' => 'nullable|date',
            // 'likes_count' => 'integer|min:0',
            // 'views_count' => 'integer|min:0',
        ];
    }   

    public static function messages(): array
    {
        return [
            'title.required' => 'The title is required.',
            'title.string' => 'The title must be a string.',
            'title.max' => 'The title may not be greater than 255 characters.',
            'title.unique' => 'The title has already been taken.',
            'title.min' => 'The title must be at least 5 characters.',
            'excerpt.string' => 'The excerpt must be a string.',
            'excerpt.max' => 'The excerpt may not be greater than 255 characters.',
            'excerpt.min' => 'The excerpt must be at least 5 characters.',
            'content.required' => 'The content is required.',
            'content.string' => 'The content must be a string.',
            'category_id.required' => 'The category is required.',
            'category_id.exists' => 'The selected category is invalid.',
        ];
    }   

    public static function attributes(): array
    {
        return [
            'title' => 'post title',
            'excerpt' => 'post excerpt',
            'content' => 'post content',
            'category_id' => 'post category',
        ];
    }   

    public function setPost(Post $post)
    {
        $this->post = $post;
        $this->fill($post->only([
            'id', 'title', 'excerpt', 'content', 'category_id', 'user_id', 'cover_image', 'status', 'published_at',
            'likes_count', 'views_count'    
        ]));
    }
    
    public function update()
    {
        $this->validate();
 
        $this->post->update(
            $this->only(['title', 'content', 'excerpt', 'category_id', 'cover_image', 'status', 'published_at',
        'user_id', 'likes_count', 'views_count'])
        );
    }

    

    public function store()
    {
        $this->validate();
        
        Post::create(
        $this->only(['title', 'content', 'excerpt', 'category_id', 'cover_image', 'status', 'published_at',
        'user_id', 'likes_count', 'views_count'])
        );
    }
}
