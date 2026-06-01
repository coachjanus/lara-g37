<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = DB::table('categories')->pluck('id');
            $users = DB::table('users')->pluck('id');
            $title = $this->faker->catchPhrase();
            $imgID = $this->faker->numberBetween(1, 100);
            return [
            'title' => $title,
            'slug' =>   Str::slug($title),
            'excerpt' => $this->faker->paragraph(),
            'content' => $this->faker->text(),
            'status' => $this->faker->randomElement(['pending', 'published', 'new', 'draft']),
            'user_id' => $this->faker->randomElement($users),
            'category_id' => $this->faker->randomElement($categories),
            'likes_count' => $this->faker->numberBetween(0, 100),
            'views_count' => $this->faker->numberBetween(1, 1000),
            'cover_image' => "https://picsum.photos/id/{$imgID}/200/300",
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }   
}
