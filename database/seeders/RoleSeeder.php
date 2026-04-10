<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
{
    DB::table('roles')->insert([
        ['id' => 1, 'name' => 'admin'],
        ['id' => 2, 'name' => 'instructor'],
        ['id' => 3, 'name' => 'student'],
    ]);
}
}
