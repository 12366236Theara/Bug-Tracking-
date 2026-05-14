<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run()
    {
        DB::table('roles')->insertOrIgnore([
            ['role_id' => 1, 'role_name' => 'Admin'],
            ['role_id' => 2, 'role_name' => 'Project Manager'],
            ['role_id' => 3, 'role_name' => 'Developer'],
            ['role_id' => 4, 'role_name' => 'Tester'],
            ['role_id' => 5, 'role_name' => 'Viewer'],
        ]);
    }
}
