<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------
        | 1️⃣ Seed Roles FIRST
        |--------------------------------------------------
        */
        $this->call(RoleSeeder::class);

        /*
        |--------------------------------------------------
        | 2️⃣ Fetch Roles (SAFE)
        |--------------------------------------------------
        */
        $adminRole = Role::where('name', 'admin')->firstOrFail();
        $instructorRole = Role::where('name', 'instructor')->firstOrFail();
        $studentRole = Role::where('name', 'student')->firstOrFail();

        /*
        |--------------------------------------------------
        | 3️⃣ Create Users
        |--------------------------------------------------
        */

        // Admin
        User::updateOrCreate(
            ['email' => 'admin@cms.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('123456'),
                'role_id' => $adminRole->id,
            ]
        );

        // Instructors
        $instructors = [
            ['name' => 'John Instructor', 'email' => 'john@cms.com'],
            ['name' => 'Sara Instructor', 'email' => 'sara@cms.com'],
        ];

        foreach ($instructors as $inst) {
            User::updateOrCreate(
                ['email' => $inst['email']],
                [
                    'name' => $inst['name'],
                    'password' => Hash::make('123456'),
                    'role_id' => $instructorRole->id,
                ]
            );
        }

        // Students
        for ($i = 1; $i <= 5; $i++) {
            User::updateOrCreate(
                ['email' => "student$i@cms.com"],
                [
                    'name' => "Student $i",
                    'password' => Hash::make('123456'),
                    'role_id' => $studentRole->id,
                ]
            );
        }

        /*
        |--------------------------------------------------
        | 4️⃣ Seed बाकी data (ORDER IMPORTANT)
        |--------------------------------------------------
        */
        $this->call([
            CategorySeeder::class,
            CourseSeeder::class,
            BlogSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}