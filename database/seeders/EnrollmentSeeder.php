<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Role;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $studentRole = Role::where('name', 'student')->first();

        if (!$studentRole) return;

        $students = User::where('role_id', $studentRole->id)->get();
        $courses = Course::all();

        foreach ($students as $student) {
            foreach ($courses->random(2) as $course) {
                $student->enrolledCourses()->syncWithoutDetaching([$course->id]);
            }
        }
    }
}
