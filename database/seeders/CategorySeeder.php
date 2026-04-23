<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // 🔥 Purana data clean
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ✅ Fresh categories
        $categories = [
            ['name' => 'Web Development'],
            ['name' => 'App Development'],
            ['name' => 'Cyber Security'],
            ['name' => 'Cloud Computing'],
            ['name' => 'Data Science'],
            ['name' => 'AI & ML'],
            ['name' => 'Digital Marketing'],
            ['name' => 'UI/UX Design'],
        ];

        // 🔥 Fast insert
        Category::insert($categories);

        echo "✅ Categories Seeded Successfully 🚀\n";
    }
}