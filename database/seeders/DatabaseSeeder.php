<?php

namespace Database\Seeders;

use App\Models\{ User, Post, Comment, Category};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // PermissionSeeder::class,
            // RoleSeeder::class,
            DefaultUserSeeder::class,
 
            // UsersTableSeeder::class,
            // CategoriesTableSeeder::class,
        ]);     
        // User::factory(10)->create();
        //Category::factory(5)->create();
        // Post::factory(50)->create();
        //Comment::factory(50)->create();
    
            // \App\Models\User::factory()->create([
            //     'name' => 'Test User',
            //     'email' => '

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
