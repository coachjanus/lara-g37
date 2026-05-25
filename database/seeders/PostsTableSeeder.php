<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Posts
        $posts = [
            [
                'title' => 'Building Premium Web Applications with Laravel 13 and Vite',
                'category_index' => 0, // Technology
                'cover_image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=800&auto=format&fit=crop&q=60',
                'excerpt' => 'An in-depth guide on utilizing Laravel 13 features alongside Vite, exploring advanced hot-reloading architectures, CSS bundling, and clean assets management.',
                'content' => "## The Evolution of Asset Compilation in Laravel\n\nLaravel has always provided a fantastic developer experience (DX). With Laravel 13, that experience is taken to the next level. Combined with Vite, compiling stylesheets and JavaScript modules is faster than ever. In this post, we'll walk through setting up a premium asset compilation pipeline using TailwindCSS v4 and Vite, and structure our application to maximize rendering speed.\n\n### Why Vite Matters\n\nUnlike Webpack, which bundles your entire application before serving it, Vite serves source code over native ES Modules. This means:\n\n*   **Instant server start:** Vite only needs to spin up the local server without pre-bundling.\n*   **Lightning fast HMR (Hot Module Replacement):** File updates are instantly reflected in the browser without reloading the page state.\n*   **Out-of-the-box support:** TypeScript, JSX, CSS modules, and post-CSS are parsed natively.\n\n```javascript\n// vite.config.js - Modern configuration\nimport { defineConfig } from 'vite';\nimport laravel from 'laravel-vite-plugin';\nimport tailwindcss from '@tailwindcss/vite';\n\nexport default defineConfig({\n    plugins: [\n        laravel({\n            input: ['resources/css/app.css', 'resources/js/app.js'],\n            refresh: true,\n        }),\n        tailwindcss(),\n    ],\n});\n```\n\n### Creating Premium Visual Aesthetics\n\nTo make a web application feel truly premium, we need to move past standard styling and focus on details. Incorporating glassmorphic elements (`backdrop-blur-md`), smooth transition properties (`transition-all duration-300 ease-in-out`), and modern typography (using Google Fonts like Outfit or Inter) elevates the visual experience. In the next sections, we will build out our layout blade templates using Tailwind v4 to achieve this signature look.",
                'likes_count' => 42,
                'views_count' => 285,
                'status' => 'published',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Mastering Glassmorphism and Micro-Animations in Tailwind CSS',
                'category_index' => 1, // Design System
                'cover_image' => 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?w=800&auto=format&fit=crop&q=60',
                'excerpt' => 'Learn how to implement high-end visual design trends like glassmorphic layouts, dynamic gradient borders, and organic hover animations using Tailwind CSS utility classes.',
                'content' => "## Design as a First-Class Citizen\n\nFirst impressions are everything in software design. Users form an opinion of your system within the first 50 milliseconds of landing. If your user interface looks like a basic, uninspired MVP, users will subconsciously doubt the quality of your underlying code. Today, we will discuss how to implement two crucial design techniques: **Glassmorphism** and **Micro-animations**.\n\n### The Glassmorphic Formula\n\nGlassmorphism simulates the visual aesthetics of frosted glass. It uses depth, layers, and blurring to separate content blocks. The CSS formula for beautiful glassmorphism is:\n\n1.  **A semi-transparent background** (e.g., `rgba(255, 255, 255, 0.05)` for dark mode).\n2.  **A background filter blur** (`backdrop-blur-xl` or `backdrop-filter: blur(20px)`).\n3.  **A subtle light border** (`border border-white/10`) to define the container edges.\n4.  **A drop shadow** (`shadow-2xl shadow-indigo-950/20`) to raise the element off the canvas.\n\n```html\n<div class=\"bg-slate-900/50 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl\">\n    <h3 class=\"text-xl font-bold text-white\">Premium Card</h3>\n    <p class=\"text-slate-300 mt-2\">Frosted glass aesthetic in action.</p>\n</div>\n```\n\n### Interactive Micro-Animations\n\nStatic UI elements are dead. A modern UI should feel alive and respond to user inputs. Adding micro-animations to elements like hover cards, icons, and buttons creates a tactile and satisfying experience.\n\n*   **Scale Up:** Use `hover:scale-[1.02] active:scale-[0.98]` to simulate button depression.\n*   **Gradients:** Animate a gradient background behind your text using `bg-gradient-to-r from-indigo-500 via-purple-500 to-rose-500 bg-[length:200%_auto] hover:bg-right`.",
                'likes_count' => 88,
                'views_count' => 412,
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Scaling Kubernetes Deployments for High Traffic Services',
                'category_index' => 2, // DevOps & Cloud
                'cover_image' => 'https://images.unsplash.com/photo-1618401471353-b98aedd07871?w=800&auto=format&fit=crop&q=60',
                'excerpt' => 'Demystifying Horizontal Pod Autoscaling (HPA), memory leak debugging under heavy load, and leveraging Prometheus for intelligent container resource allocation.',
                'content' => "## Infrastructure that Adapts to Your Users\n\nBuilding a beautiful, highly-performant web application is only half the battle. If your infrastructure collapses during a peak traffic event, the entire user experience is ruined. In this technical deep-dive, we'll examine how to configure horizontal container scaling within Kubernetes clusters and protect database limits under pressure.\n\n### The Horizontal Pod Autoscaler (HPA)\n\nThe HPA automatically adjusts the number of replicas in a deployment based on target metrics (such as CPU consumption, memory usage, or custom application requests/second).\n\nHere is a snippet showing a standard scaling declaration:\n\n```yaml\napiVersion: autoscaling/v2\nkind: HorizontalPodAutoscaler\nmetadata:\n  name: laravel-app-hpa\n  namespace: production\nspec:\n  scaleTargetRef:\n    apiVersion: apps/v1\n    kind: Deployment\n    name: laravel-app-deployment\n  minReplicas: 3\n  maxReplicas: 20\n  metrics:\n  - type: Resource\n    resource:\n      name: cpu\n      target:\n        type: Utilization\n        averageUtilization: 75\n```\n\n### Mitigating Connection Pooling Bottlenecks\n\nWhen scaling your frontend container replica count from 3 up to 20, you suddenly have dozens of concurrent database connection threads. If your database connection limit is set to 100, your system will throw `Too Many Connections` exceptions. \n\nTo solve this, implement a database proxy like **PgBouncer** or **ProxySQL**, and configure robust caching layers within Redis to intercept read queries before they hit the core relational engine.",
                'likes_count' => 19,
                'views_count' => 102,
                'status' => 'published',
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'The Rise of Local LLMs: Running DeepSeek R1 and Llama 3 on Local Hardware',
                'category_index' => 3, // Artificial Intelligence
                'cover_image' => 'https://images.unsplash.com/photo-1677442136019-21780efad99a?w=800&auto=format&fit=crop&q=60',
                'excerpt' => 'A practical guide to self-hosting state-of-the-art Large Language Models using Ollama and llama.cpp, measuring token throughput, and integrating them into Laravel APIs.',
                'content' => "## AI Sovereignty and Data Privacy\n\nLarge Language Models are transforming application intelligence, but calling external APIs like OpenAI or Anthropic introduces latency, recurring costs, and privacy concerns. What if you could host powerful models like Llama 3 or DeepSeek R1 locally on your own cloud hardware or development workstation? Today, we explore how to do exactly that.\n\n### Ollama: Docker for AI Models\n\nOllama has simplified local model execution. It wraps the complex compilation requirements of C++ backends into a simple daemon and CLI interface. \n\nTo run a model locally, all you need is:\n\n```bash\nollama run llama3:8b\n```\n\nOnce the model starts, Ollama opens a local HTTP endpoint on port `11434`. You can send prompt completion payloads directly from a Laravel controller using the built-in HTTP client:\n\n```php\nuse Illuminate\\Support\\Facades\\Http;\n\n\$response = Http::post('http://localhost:11434/api/generate', [\n    'model' => 'llama3:8b',\n    'prompt' => 'Explain containerization in 2 sentences.',\n    'stream' => false,\n]);\n\n\$result = \$response->json('response');\n```\n\n### Hardware Considerations\n\nWhen selecting a model size, memory bandwidth is the primary bottleneck:\n*   **8B Parameter Models:** Require at least 8GB of VRAM (unified Apple Silicon memory or Nvidia RTX GPUs).\n*   **70B Parameter Models:** Require 48GB+ of VRAM (e.g., dual Nvidia RTX 3090/4090 or Mac Studio with 64GB+ memory).\n\nSelf-hosting models empowers developers to run unlimited classification, embedding, and semantic extraction pipelines completely free of third-party API dependencies.",
                'likes_count' => 125,
                'views_count' => 612,
                'status' => 'published',
                'published_at' => now(),
            ],
            [
                'title' => 'How to Design an Interactive Dashboard Mockup',
                'category_index' => 1, // Design System
                'cover_image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&auto=format&fit=crop&q=60',
                'excerpt' => 'Drafting UI designs requires an iteration cycle that focuses on visual hierarchy, layout constraints, and typography. Let us walk through designing a premium analytics board.',
                'content' => "## Structuring Complex Analytical Displays\n\nCreating an analytical dashboard is not just about placing charts on a page; it is about guiding the user's attention to key metrics through structural visual hierarchy. Let's design a dashboard from scratch.\n\n### 1. The Layout Grid\n\nUse a flexible grid layout to group statistics. A standard dashboard layout consists of:\n*   **Top Metric Cards:** 3 or 4 columns showing primary counts (views, likes, posts).\n*   **Main Graph Area:** A 2-column wide container presenting time-series graphs.\n*   **Sidebar List:** A 1-column container displaying recent activities, comments, or tasks.\n\n```html\n<div class=\"grid grid-cols-1 md:grid-cols-4 gap-6\">\n    <!-- Top Cards here -->\n</div>\n```\n\n### 2. High Contrast and Accessibility\n\nWhen styling in dark mode, do not use absolute black (`#000000`) for card backgrounds as it causes severe eye fatigue. Instead, use soft, rich slate or zinc tones (`#0f172a` or `#18181b`) combined with highly vibrant primary accents (such as Indigo or Rose) to highlight interactive elements.\n\nBy following these layout rules, your administrative backends will look clean, accessible, and elegant.",
                'likes_count' => 31,
                'views_count' => 143,
                'status' => 'draft',
                'published_at' => null,
            ]
        ];


        // Create default admin user
        $admin = User::create([
            'name' => 'Alex Rivera',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        // $admin = User::get()->first();
        $getCategories = DB::table('categories')->get();
        // DB::table('categories')->truncate();

        foreach ($posts as $post) {
            $category = $getCategories[$post['category_index']];
            DB::insert('insert into posts (user_id, category_id, title, slug, excerpt, content, cover_image, likes_count, views_count, status, published_at, created_at, updated_at) values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', 
            [   $admin->id, 
                $category->id,
                $post['title'],
                Str::slug($post['title']), 
                $post['excerpt'],
                $post['content'],
                $post['cover_image'],
                $post['likes_count'],
                $post['views_count'],
                $post['status'],
                $post['published_at'],
                now(),
                now()
            ]);  
        }   
    }
}