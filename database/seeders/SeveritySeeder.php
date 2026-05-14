<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeveritySeeder extends Seeder
{
    public function run()
    {
        DB::table('severities')->insertOrIgnore([
            ['severity_id' => 1, 'severity_name' => 'Blocker',  'description' => 'Completely blocks testing or development'],
            ['severity_id' => 2, 'severity_name' => 'Critical',  'description' => 'Core feature broken with no workaround'],
            ['severity_id' => 3, 'severity_name' => 'Major',     'description' => 'Important feature broken, workaround exists'],
            ['severity_id' => 4, 'severity_name' => 'Minor',     'description' => 'Small issue with minimal user impact'],
            ['severity_id' => 5, 'severity_name' => 'Trivial',   'description' => 'Cosmetic issue, no functional impact'],
        ]);
    }
}
