<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
   public function run()
{
    DB::table('courses')->insert([
        [
            'category_id' => 1,
            'title' => 'Laravel Mastery',
            'description' => 'Learn Laravel from beginner to advanced with real projects',
            'price' => 999,
            'level' => 'beginner',
            'language' => 'Hindi',
            'image' => 'laravel.jpg',

            'rating' => 4.5,
            'total_lessons' => 25,
            'duration' => '10 hours',
            'thumbnail' => 'laravel.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'category_id' => 1,
            'title' => 'React JS Complete Guide',
            'description' => 'Build modern UI with React and hooks',
            'price' => 1299,
            'level' => 'intermediate',
            'language' => 'English',
            'rating' => 4.7,
            'image' => 'js.jpg',

            'total_lessons' => 30,
            'duration' => '12 hours',
            'thumbnail' => 'react.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'category_id' => 2,
            'title' => 'PHP for Beginners',
            'description' => 'Start your backend journey with PHP',
            'price' => 0,
            'level' => 'beginner',
            'language' => 'Hindi',
            'rating' => 4.3,
            'image' => 'php.jpg',
            'total_lessons' => 20,
            'duration' => '8 hours',
            'thumbnail' => 'php.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'category_id' => 2,
            'title' => 'Full Stack Web Development',
            'description' => 'Learn frontend + backend with real projects',
            'price' => 1999,
            'level' => 'advanced',
            'language' => 'English',
            'rating' => 4.8,
            'image' => 'fullstack.jpg',
            'total_lessons' => 40,
            'duration' => '20 hours',
            'thumbnail' => 'fullstack.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'category_id' => 3,
            'title' => 'JavaScript Basics',
            'description' => 'Master JS fundamentals',
            'price' => 499,
            'level' => 'beginner',
            'language' => 'Hindi',
            'image' => 'js.jpg',
            'rating' => 4.4,
            'total_lessons' => 18,
            'duration' => '6 hours',
            'thumbnail' => 'js.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
}
}