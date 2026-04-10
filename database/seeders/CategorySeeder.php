<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   

public function run()
{
    DB::table('categories')->insert([
        ['name' => 'Web Development'],
        ['name' => 'App Development'],
        ['name' => 'Cyber Security'],
        ['name' => 'Cloud Computing'],
        ['name' => 'Data Science'],
        ['name' => 'AI & ML'],
        ['name' => 'Digital Marketing'],
        ['name' => 'UI/UX Design'],
    ]);
}
}
