<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrioritySeeder extends Seeder
{
    public function run()
    {
        DB::table('priorities')->insertOrIgnore([
            ['priority_id' => 1, 'priority_name' => 'Critical', 'description' => 'Must be fixed immediately — blocks the entire system'],
            ['priority_id' => 2, 'priority_name' => 'High',     'description' => 'Significant impact, needs to be resolved soon'],
            ['priority_id' => 3, 'priority_name' => 'Medium',   'description' => 'Moderate impact, fix in the normal cycle'],
            ['priority_id' => 4, 'priority_name' => 'Low',      'description' => 'Minor impact, can be deferred'],
        ]);
    }
}
