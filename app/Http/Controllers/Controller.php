<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\IssueActivityLog;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected function logIssueActivity(Issue $issue, string $actionType, ?string $oldValue = null, ?string $newValue = null, ?int $userId = null): void
    {
        IssueActivityLog::create([
            'issue_id' => $issue->issue_id,
            'user_id' => $userId ?? Auth::id(),
            'action_type' => $actionType,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'action_time' => now(),
        ]);
    }
}
