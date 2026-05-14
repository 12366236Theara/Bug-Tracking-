<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IssueSeeder extends Seeder
{
    public function run()
    {
        // Get first project ID
        $project = DB::table('projects')->first();
        if (!$project) {
            $this->command->warn('No projects found. Skipping IssueSeeder.');
            return;
        }

        $projectId = $project->project_id;

        // Insert records individually so optional fields (resolved_at, closed_at) don't cause column mismatch
        $issues = [
            [
                'project_id'        => $projectId,
                'reported_by'       => 1,
                'assigned_to'       => 1,
                'priority_id'       => 1,
                'severity_id'       => 1,
                'status_id'         => 1,
                'issue_title'       => 'Login page crashes on mobile devices',
                'issue_description' => 'The login page throws a JavaScript error and crashes on iOS Safari.',
                'steps_to_reproduce'=> "1. Open on iOS Safari\n2. Go to /login\n3. Submit form",
                'expected_result'   => 'User redirected to dashboard',
                'actual_result'     => 'Page crashes with white screen',
                'due_date'          => now()->addDays(3)->toDateString(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'project_id'        => $projectId,
                'reported_by'       => 1,
                'assigned_to'       => 1,
                'priority_id'       => 2,
                'severity_id'       => 3,
                'status_id'         => 2,
                'issue_title'       => 'Dashboard charts not loading data',
                'issue_description' => 'Bar and pie charts on dashboard show no data even when issues exist.',
                'steps_to_reproduce'=> "1. Log in\n2. Go to /dashboard\n3. Observe charts",
                'expected_result'   => 'Charts display issue counts',
                'actual_result'     => 'Charts are empty/blank',
                'due_date'          => now()->addDays(7)->toDateString(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'project_id'        => $projectId,
                'reported_by'       => 2,
                'assigned_to'       => 1,
                'priority_id'       => 3,
                'severity_id'       => 4,
                'status_id'         => 1,
                'issue_title'       => 'Export to PDF button missing',
                'issue_description' => 'Export to PDF button is missing from the reports page.',
                'steps_to_reproduce'=> "1. Go to /reports\n2. Look for Export PDF button",
                'expected_result'   => 'Export PDF button visible',
                'actual_result'     => 'Button not present',
                'due_date'          => now()->addDays(14)->toDateString(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            [
                'project_id'        => $projectId,
                'reported_by'       => 2,
                'assigned_to'       => 1,
                'priority_id'       => 4,
                'severity_id'       => 5,
                'status_id'         => 3,
                'issue_title'       => 'Typo in footer copyright year',
                'issue_description' => 'Footer shows 2024 but should show 2026.',
                'steps_to_reproduce'=> "1. Scroll to bottom of any page\n2. Check copyright",
                'expected_result'   => '© 2026 Bug Tracker',
                'actual_result'     => '© 2024 Bug Tracker',
                'due_date'          => null,
                'resolved_at'       => now()->toDateTimeString(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ];

        foreach ($issues as $issue) {
            // Skip if a similar title already exists
            $exists = DB::table('issues')->where('issue_title', $issue['issue_title'])->exists();
            if (!$exists) {
                DB::table('issues')->insert($issue);
            }
        }
    }
}
