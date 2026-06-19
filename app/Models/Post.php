<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Enums\PostStatus;
use Spatie\Sluggable\Attributes\Sluggable;
use Illuminate\Support\Facades\Storage;

#[Sluggable(from: 'title', to: 'slug')]
#[Fillable(['user_id', 'category_id', 'title', 'excerpt', 'content', 'cover_image', 'status', 'likes_count',
'views_count', 'published_at'])]
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $table = 'posts';

    protected function casts(): array {
        return [
            'published_at' => 'datetime',
            'likes_count' => 'integer',
            'views_count' => 'integer',
            'status' => PostStatus::class,
        ];
    }

    public function scopeSearch($query, $value)
    {
        $query->where('title','like',"%{$value}%");
    }



    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    /**
    * Estimated reading time in minutes.
    */
    public function getReadTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->content));
        $minutes = ceil($words / 200); // 200 words per minute
        return (int) max(1, $minutes);
    }

    public function tags():BelongsToMany {
        return $this->belongsToMany(Tag::class);
    }

    public function scopeWithTag($query, $tag) {
        $query->whereHas('tags', function($query) use ($tag) {
            $query->where('slug', $tag);
        });
    }

    public function scopePublished($query) {
        // $query->where('status', '=', PostStatus::ACTIVE);
        $query->where('status', 'published')
        ->orWhere('status', 'new');
    }

    public function scopePopular($query) {
        $query->withCount('likes')->orderBy('likes_count', 'desc');
    }

    public function getThumbnailUrl() {
        $isUrl = str_contains($this->cover_image, 'http');
        return ($isUrl) ? $this->cover_image : asset(Storage::url($this->cover_image));
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }
}
