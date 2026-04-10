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
            'image' => 'blog1.jpg',
        ],
        [
            'title' => 'Top 10 React Tips',
            'description' => 'Boost your React performance with these tips.',
            'image' => 'blog2.jpg',
        ],
        [
            'title' => 'Cyber Security Basics',
            'description' => 'Learn how to protect your systems from attacks.',
            'image' => 'blog3.jpg',
        ],
        [
            'title' => 'AWS Beginner Guide',
            'description' => 'Start your cloud journey with AWS.',
            'image' => 'blog4.jpg',
        ],
        [
            'title' => 'UI/UX Trends 2025',
            'description' => 'Latest trends in design.',
            'image' => 'blog5.jpg',
        ],
        [
            'title' => 'Machine Learning Intro',
            'description' => 'Basics of ML explained simply.',
            'image' => 'blog6.jpg',
        ],
        [
            'title' => 'SEO Guide',
            'description' => 'Improve website ranking with SEO.',
            'image' => 'blog7.jpg',
        ],
        [
            'title' => 'Docker Basics',
            'description' => 'Learn containerization.',
            'image' => 'blog8.jpg',
        ],
        [
            'title' => 'API Development',
            'description' => 'Build REST APIs using Laravel.',
            'image' => 'blog9.jpg',
        ],
        [
            'title' => 'Frontend Roadmap',
            'description' => 'Step-by-step frontend learning path.',
            'image' => 'blog10.jpg',
        ],
    ]);
}
}
