<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Devices and gadgets',
            'color' => 'indigo', ],
            ['name' => 'Books', 'description' => 'Printed and digital books', 'color' => 'green'],
            ['name' => 'Clothing', 'description' => 'Apparel and accessories', 'color' => 'blue'],
            ['name' => 'Home & Kitchen', 'description' => 'Household items and kitchenware', 'color' => 'yellow'],
            ['name' => 'Sports & Outdoors', 'description' => 'Sporting goods and outdoor equipment', 'color' => 'red'],
            [ 'name' => 'Technology',
            'description' => 'Unveiling the latest trends in software engineering, system architecture, and tech innovations.',
            'color' => 'indigo', ],
            [ 'name' => 'Design System',
            'description' => 'Deep dives into UX/UI design, micro-interactions, responsive frameworks, and brand typography.',
            'color' => 'violet', ],
            [ 'name' => 'DevOps & Cloud',
            'description' => 'Navigating docker virtualization, server orchestration, continuous delivery pipelines, and cloud security.',
            'color' => 'rose', ],
            [ 'name' => 'Artificial Intelligence',
            'description' => 'Exploring neural networks, deep learning models, LLMs, and the upcoming paradigm shifts in AI.',
            'color' => 'amber', ],
            [ 'name' => 'Career Growth',
            'description' => 'Essential strategies, productivity hacks, and lessons learned for modern engineering careers.',
            'color' => 'emerald', ],

        ];

        foreach ($categories as $category) {
           DB::insert('insert into categories
            (name, slug, description, color, created_at, updated_at) values (?, ?, ?, ?, ?, ?)',
            [ $category['name'],
            Str::slug($category['name']),
            $category['description'],
            $category['color'],
            now(),
            now()
            ]);
        }
    }
}
