<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    DB::table('testimonials')->insert([
        [
            'name' => 'Rahul Sharma',
            'message' => 'Amazing platform! Learned Laravel easily.',
            'rating' => 5,
        ],
        [
            'name' => 'Ankit Verma',
            'message' => 'Best courses for beginners.',
            'rating' => 4,
        ],
        [
            'name' => 'Priya Singh',
            'message' => 'Loved the UI and content.',
            'rating' => 5,
        ],
        [
            'name' => 'Neha Gupta',
            'message' => 'Very helpful for career growth.',
            'rating' => 5,
        ],
        [
            'name' => 'Amit Kumar',
            'message' => 'Good structured courses.',
            'rating' => 4,
        ],
        [
            'name' => 'Rohit Yadav',
            'message' => 'Worth the money.',
            'rating' => 5,
        ],
        [
            'name' => 'Sneha Kapoor',
            'message' => 'Highly recommended!',
            'rating' => 5,
        ],
        [
            'name' => 'Vikas Jain',
            'message' => 'Easy to understand content.',
            'rating' => 4,
        ],
        [
            'name' => 'Karan Mehta',
            'message' => 'Great support team.',
            'rating' => 5,
        ],
        [
            'name' => 'Pooja Sharma',
            'message' => 'Best learning experience.',
            'rating' => 5,
        ],
    ]);
}
}
