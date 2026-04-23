<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialSeeder extends Seeder
{
    public function run()
    {
        DB::table('testimonials')->insert([
            [
                'name' => 'Rahul Sharma',
                'message' => 'Amazing platform! Learned Laravel easily.',
                'rating' => 5,
                'image' => 'testimonial-image/image-1.jpg',
            ],
            [
                'name' => 'Ankit Verma',
                'message' => 'Best courses for beginners.',
                'rating' => 4,
                'image' => 'testimonial-image/image-2.jpg',
            ],
            [
                'name' => 'Priya Singh',
                'message' => 'Loved the UI and content.',
                'rating' => 5,
                'image' => 'testimonial-image/image-3.jpg',
            ],
            [
                'name' => 'Neha Gupta',
                'message' => 'Very helpful for career growth.',
                'rating' => 5,
                'image' => 'testimonial-image/image-4.jpg',
            ],
            [
                'name' => 'Amit Kumar',
                'message' => 'Good structured courses.',
                'rating' => 4,
                'image' => 'testimonial-image/image-5.jpg',
            ],
            [
                'name' => 'Rohit Yadav',
                'message' => 'Worth the money.',
                'rating' => 5,
                'image' => 'testimonial-image/image-6.jpg',
            ],
            [
                'name' => 'Sneha Kapoor',
                'message' => 'Highly recommended!',
                'rating' => 5,
                'image' => 'testimonial-image/image-7.jpg',
            ],
            [
                'name' => 'Vikas Jain',
                'message' => 'Easy to understand content.',
                'rating' => 4,
                'image' => 'testimonial-image/image-8.jpg',
            ],
            [
                'name' => 'Karan Mehta',
                'message' => 'Great support team.',
                'rating' => 5,
                'image' => 'testimonial-image/image-9.jpg',
            ],
            [
                'name' => 'Pooja Sharma',
                'message' => 'Best learning experience.',
                'rating' => 5,
                'image' => 'testimonial-image/image-10.jpg',
            ],
        ]);
    }
}