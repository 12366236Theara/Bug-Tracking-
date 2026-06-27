<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Issue;
use App\Models\IssueStatus;
use App\Models\IssueActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        $currentUser = auth()->user();

        if ($currentUser) {
            $currentUser->load('role');
        }

        $isAdmin = false;
        if ($currentUser && $currentUser->role) {
            $isAdmin = $currentUser->role->role_name === 'Admin';
        }

        $roleLabel = $this->resolveRoleLabel($currentUser);

        $totalBugs = Issue::count();
        
        // Assuming statuses might match these names (case insensitive typically, or just use IDs if we know them)
        // A robust way is to join or use whereHas, but simple way if we assume names:
        $openBugs = Issue::whereHas('status', function($q) {
            $q->where('status_name', 'Open');
        })->count();

        $inProgressBugs = Issue::whereHas('status', function($q) {
            $q->where('status_name', 'In Progress');
        })->count();

        $resolvedBugs = Issue::whereHas('status', function($q) {
            $q->where('status_name', 'Resolved');
        })->count();

        $closedBugs = Issue::whereHas('status', function($q) {
            $q->where('status_name', 'Closed');
        })->count();

        // For Charts
        $statusCounts = [$openBugs, $inProgressBugs, $resolvedBugs, $closedBugs];
        
        $criticalBugs = Issue::whereHas('priority', function($q) {
            $q->where('priority_name', 'Critical');
        })->count();
        $highBugs = Issue::whereHas('priority', function($q) {
            $q->where('priority_name', 'High');
        })->count();
        $mediumBugs = Issue::whereHas('priority', function($q) {
            $q->where('priority_name', 'Medium');
        })->count();
        $lowBugs = Issue::whereHas('priority', function($q) {
            $q->where('priority_name', 'Low');
        })->count();

        $priorityCounts = [$criticalBugs, $highBugs, $mediumBugs, $lowBugs];

        // Recent Activity
        $recentActivities = IssueActivityLog::with(['user', 'issue'])
            ->orderBy('action_time', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'currentUser', 'isAdmin', 'roleLabel',
            'totalBugs', 'openBugs', 'inProgressBugs', 'resolvedBugs', 'closedBugs',
            'statusCounts', 'priorityCounts', 'recentActivities'
        ));
    }

    private function resolveRoleLabel($user): string
    {
        $roleName = optional(optional($user)->role)->role_name ?? 'User';

        if (str_contains(strtolower($roleName), 'admin')) {
            return 'Admin';
        }

        if (str_contains(strtolower($roleName), 'manager')) {
            return 'Manager';
        }

        if (str_contains(strtolower($roleName), 'developer')) {
            return 'Developer';
        }

        return 'Reporter';
    }
}