<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\IssueStatus;
use App\Models\Priority;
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

        // Optional filter by status
        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        // Optional filter by priority
        if ($request->filled('priority_id')) {
            $query->where('priority_id', $request->priority_id);
        }

        $tasks      = $query->orderBy('due_date', 'asc')->get();
        $statuses   = IssueStatus::all();
        $priorities = Priority::all();

        return view('my-tasks', compact('tasks', 'statuses', 'priorities'));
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

        return redirect()->route('my-tasks.index')->with('success', 'Task status updated.');
    }
}
