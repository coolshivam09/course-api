<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   

public function run()
{
    DB::table('blogs')->insert([
        [
            'title' => 'Laravel vs Node.js',
            'description' => 'Comparison between Laravel and Node for backend development.',
            'image' => 'blog-image/image-1.jpg',
        ],
        [
            'title' => 'Top 10 React Tips',
            'description' => 'Boost your React performance with these tips.',
            'image' => 'blog-image/image-2.jpg',
        ],
        [
            'title' => 'Cyber Security Basics',
            'description' => 'Learn how to protect your systems from attacks.',
            'image' => 'blog-image/image-3.jpg',
        ],
        [
            'title' => 'AWS Beginner Guide',
            'description' => 'Start your cloud journey with AWS.',
            'image' => 'blog-image/image-4.jpg',
        ],
        [
            'title' => 'UI/UX Trends 2025',
            'description' => 'Latest trends in design.',
            'image' => 'blog-image/image-5.jpg',
        ],
        [
            'title' => 'Machine Learning Intro',
            'description' => 'Basics of ML explained simply.',
            'image' => 'blog-image/image-6.jpg',
        ],
        [
            'title' => 'SEO Guide',
            'description' => 'Improve website ranking with SEO.',
            'image' => 'blog-image/image-7.jpg',
        ],
        [
            'title' => 'Docker Basics',
            'description' => 'Learn containerization.',
            'image' => 'blog-image/image-8.jpg',
        ],
        [
            'title' => 'API Development',
            'description' => 'Build REST APIs using Laravel.',
            'image' => 'blog-image/image-9.jpg',
        ],
        [
            'title' => 'Frontend Roadmap',
            'description' => 'Step-by-step frontend learning path.',
            'image' => 'blog-image/image-10.jpg',
        ],
    ]);
}
}
