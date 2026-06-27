<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\IssueStatus;
use App\Models\Priority;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyTasksController extends Controller
{
    /**
     * Show all issues assigned to the currently logged-in user.
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Issue::with(['project', 'assignee', 'status', 'priority'])
                      ->where('assigned_to', $userId);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($query) use ($search) {
                $query->where('issue_title', 'like', "%{$search}%")
                      ->orWhere('issue_description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        if ($request->filled('priority_id')) {
            $query->where('priority_id', $request->priority_id);
        }

        $tasks      = $query->orderBy('due_date', 'asc')->get();
        $projects   = Project::all();
        $statuses   = IssueStatus::all();
        $priorities = Priority::all();

        return view('my-tasks', compact('tasks', 'projects', 'statuses', 'priorities'));
    }

    /**
     * Show a single task detail.
     */
    public function show($id)
    {
        $userId = Auth::id();
        $task   = Issue::with(['project', 'assignee', 'reporter', 'status', 'priority'])
                       ->where('assigned_to', $userId)
                       ->findOrFail($id);

        return view('my-tasks.show', compact('task'));
    }

    /**
     * Update the status of a task (quick status update from my-tasks view).
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_id' => 'required|exists:issue_statuses,status_id',
        ]);

        $userId = Auth::id();
        $task   = Issue::where('assigned_to', $userId)->findOrFail($id);

        $oldStatusName = optional($task->status)->status_name;
        $task->status_id = $request->status_id;

        // Auto-set timestamps based on status
        $statusObj  = IssueStatus::find($request->status_id);
        $statusName = $statusObj ? $statusObj->status_name : null;
        if ($statusName === 'Resolved') {
            $task->resolved_at = now();
        } elseif ($statusName === 'Closed') {
            $task->closed_at = now();
        }

        $task->save();
        $task->refresh();

        $this->logIssueActivity(
            $task,
            'Updated task status',
            $oldStatusName,
            optional($task->status)->status_name
        );

        return redirect()->route('my-tasks.index')->with('success', 'Task status updated.');
    }
}
