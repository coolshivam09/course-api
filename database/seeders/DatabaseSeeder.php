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
        |------------------------------------------------------------------
        | 1️⃣ Seed Roles
        |------------------------------------------------------------------
        */
        $this->call(RoleSeeder::class);

        /*
        |------------------------------------------------------------------
        | 2️⃣ Fetch Roles (SAFE)
        |------------------------------------------------------------------
        */
        $adminRole = Role::where('name', 'admin')->firstOrFail();
        $instructorRole = Role::where('name', 'instructor')->firstOrFail();
        $studentRole = Role::where('name', 'student')->firstOrFail();

        /*
        |------------------------------------------------------------------
        | 3️⃣ Create Admin
        |------------------------------------------------------------------
        */
        User::updateOrCreate(
            ['email' => 'admin@cms.com'],
            [
                'name' => 'System Admin',
                'password' => '123456', // ✅ auto hashed (model cast)
                'role_id' => $adminRole->id,
            ]
        );

        /*
        |------------------------------------------------------------------
        | 4️⃣ Create Instructors
        |------------------------------------------------------------------
        */
        $instructors = [
            ['name' => 'John Instructor', 'email' => 'john@cms.com'],
            ['name' => 'Sara Instructor', 'email' => 'sara@cms.com'],
        ];

        foreach ($instructors as $inst) {
            User::updateOrCreate(
                ['email' => $inst['email']],
                [
                    'name' => $inst['name'],
                    'password' => '123456',
                    'role_id' => $instructorRole->id,
                ]
            );
        }

        /*
        |------------------------------------------------------------------
        | 5️⃣ Create Students
        |------------------------------------------------------------------
        */
        for ($i = 1; $i <= 5; $i++) {
            User::updateOrCreate(
                ['email' => "student$i@cms.com"],
                [
                    'name' => "Student $i",
                    'password' => '123456',
                    'role_id' => $studentRole->id,
                ]
            );
        }

        /*
        |------------------------------------------------------------------
        | 6️⃣ Seed Other Data
        |------------------------------------------------------------------
        */
        $this->call([
            CategorySeeder::class,
            CourseSeeder::class,
            BlogSeeder::class,
            TestimonialSeeder::class,
            
        ]);
    }
}