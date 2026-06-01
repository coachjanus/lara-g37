<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = \App\Models\Post::all();

        foreach ($posts as $post) {
            if ($post->status === 'published') {
                \App\Models\Comment::create([
                'post_id' => $post->id,
                'user_id' => null,
                'author_name' => 'Sarah Connor',
                'author_email' => 'sarah@example.com',
                'content' => 'This is a fantastic write-up! The section on glassmorphic aesthetics was
                particularly helpful. Looking forward to reading more.',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
                ]);
                \App\Models\Comment::create([
                    'post_id' => $post->id,
                    'user_id' => null,
                    'author_name' => 'John Doe',
                    'author_email' => 'john@example.com',
                    'content' => 'Great insights! I especially liked the part about the future of web design.',
                    'created_at' => now()->subDays(1),
                    'updated_at' => now()->subDays(1),
                ]);
            }
        }   
    }
}
