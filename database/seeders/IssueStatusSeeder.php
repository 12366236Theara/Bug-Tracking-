<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IssueStatusSeeder extends Seeder
{
    public function run()
    {
        DB::table('issue_statuses')->insertOrIgnore([
            ['status_id' => 1, 'status_name' => 'Open',        'description' => 'Newly reported, not yet assigned'],
            ['status_id' => 2, 'status_name' => 'In Progress',  'description' => 'Actively being worked on'],
            ['status_id' => 3, 'status_name' => 'Resolved',     'description' => 'Fix applied, awaiting verification'],
            ['status_id' => 4, 'status_name' => 'Closed',       'description' => 'Verified and closed'],
            ['status_id' => 5, 'status_name' => 'Reopened',     'description' => 'Previously closed but issue recurred'],
            ['status_id' => 6, 'status_name' => 'On Hold',      'description' => 'Paused, waiting for more info'],
        ]);
    }
}
