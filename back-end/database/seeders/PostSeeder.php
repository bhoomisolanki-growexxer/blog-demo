<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@blog.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
        ]);

        // Create categories
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle'],
            ['name' => 'Travel', 'slug' => 'travel'],
            ['name' => 'Food', 'slug' => 'food'],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }

        // Create sample posts
        $posts = [
            [
                'title' => 'Getting Started with Laravel 8',
                'slug' => 'getting-started-with-laravel-8',
                'content' => 'Laravel 8 introduces many new features including Laravel Jetstream, model factories, and more. This comprehensive guide will help you get started with the latest version of Laravel.',
                'user_id' => $admin->id,
                'category_id' => Category::where('slug', 'technology')->first()->id,
                'status' => 'published',
                'published_at' => now(),
                'featured_image' => 'https://via.placeholder.com/800x400',
                'views' => 150,
                'likes' => 25,
                'comments_count' => 8,
            ],
            [
                'title' => 'Healthy Morning Routine',
                'slug' => 'healthy-morning-routine',
                'content' => 'Starting your day with a healthy routine can significantly improve your productivity and overall well-being. Here are some tips to create the perfect morning routine.',
                'user_id' => $admin->id,
                'category_id' => Category::where('slug', 'lifestyle')->first()->id,
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'featured_image' => 'https://via.placeholder.com/800x400',
                'views' => 89,
                'likes' => 15,
                'comments_count' => 5,
            ],
            [
                'title' => 'Top 10 Travel Destinations for 2024',
                'slug' => 'top-10-travel-destinations-2024',
                'content' => 'Discover the most amazing travel destinations for 2024. From tropical beaches to mountain adventures, these destinations offer unforgettable experiences.',
                'user_id' => $admin->id,
                'category_id' => Category::where('slug', 'travel')->first()->id,
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'featured_image' => 'https://via.placeholder.com/800x400',
                'views' => 234,
                'likes' => 42,
                'comments_count' => 12,
            ],
            [
                'title' => 'Delicious Homemade Pizza Recipe',
                'slug' => 'delicious-homemade-pizza-recipe',
                'content' => 'Learn how to make the perfect homemade pizza with this step-by-step recipe. From making the dough to choosing the best toppings, we cover everything you need to know.',
                'user_id' => $admin->id,
                'category_id' => Category::where('slug', 'food')->first()->id,
                'status' => 'published',
                'published_at' => now()->subDays(7),
                'featured_image' => 'https://via.placeholder.com/800x400',
                'views' => 167,
                'likes' => 33,
                'comments_count' => 9,
            ],
            [
                'title' => 'Draft Post - Coming Soon',
                'slug' => 'draft-post-coming-soon',
                'content' => 'This is a draft post that will be published soon. It contains important information about upcoming features.',
                'user_id' => $admin->id,
                'category_id' => Category::where('slug', 'technology')->first()->id,
                'status' => 'draft',
                'published_at' => null,
                'featured_image' => null,
                'views' => 0,
                'likes' => 0,
                'comments_count' => 0,
            ],
        ];

        foreach ($posts as $postData) {
            Post::firstOrCreate(
                ['slug' => $postData['slug']],
                $postData
            );
        }
    }
}