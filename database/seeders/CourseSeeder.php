<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Category;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Course::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $categoryIds = Category::pluck('id')->toArray();

        if (empty($categoryIds)) {
            $this->command->error('No categories found!');
            return;
        }

        $levels = ['Beginner', 'Intermediate', 'Advanced'];

        $courses = [];

        for ($i = 1; $i <= 11; $i++) {
            $courses[] = [
                'title' => "Course $i - Mastery Program",
                'description' => "Complete course $i with practical learning.",
                'price' => rand(299, 1999),

                // ✅ FIXED (Laravel storage path)
                'image' => 'course-image/image-' . $i . '.jpg',

                'category_id' => $categoryIds[array_rand($categoryIds)],
                'level' => $levels[array_rand($levels)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        Course::insert($courses);

        $this->command->info('Courses seeded successfully!');
    }
}