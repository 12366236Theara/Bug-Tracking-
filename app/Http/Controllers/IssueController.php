<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Project;
use App\Models\IssueStatus;
use App\Models\Priority;
use App\Models\Severity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IssueController extends Controller
{
    public function index(Request $request)
    {
        $query = Issue::with(['project', 'assignee', 'status', 'priority']);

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

        $issues = $query->orderBy('issue_id', 'desc')->get();
        $projects   = Project::all();
        $statuses   = IssueStatus::all();
        $priorities = Priority::all();

        return view('issues', compact('issues', 'projects', 'statuses', 'priorities'));
    }

    public function create()
    {
        $projects   = Project::all();
        $statuses   = IssueStatus::all();
        $priorities = Priority::all();
        $severities = Severity::all();
        $users      = User::where('status', 'Active')->get();
        return view('issues.create', compact('projects', 'statuses', 'priorities', 'severities', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'issue_title'       => 'required|string|max:255',
            'issue_description' => 'required|string',
            'project_id'        => 'required|exists:projects,project_id',
            'assigned_to'       => 'nullable|exists:users,user_id',
            'priority_id'       => 'nullable|exists:priorities,priority_id',
            'severity_id'       => 'nullable|exists:severities,severity_id',
            'status_id'         => 'required|exists:issue_statuses,status_id',
            'due_date'          => 'nullable|date',
        ]);
        // ✅ Remove all the resolution_* fields — they don't exist in your model/table

        $issue = new Issue($request->all());
        $issue->reported_by = Auth::id();
        $issue->save();

        $this->logIssueActivity($issue, 'Created issue', null, $issue->issue_title);

        return redirect()->route('issues.index')->with('success', 'Issue created successfully.');
    }

    public function show($id)
    {
        $issue = Issue::with(['project', 'assignee', 'reporter', 'status', 'priority', 'attachments.user'])
                      ->findOrFail($id); // ✅ findOrFail instead of find (returns 404 if not found)
        return view('issues.show', compact('issue'));
    }

    public function edit($id)
    {
        $issue      = Issue::findOrFail($id);
        $projects   = Project::all();
        $statuses   = IssueStatus::all();
        $priorities = Priority::all();
        $severities = Severity::all();
        $users      = User::where('status', 'Active')->get();
        return view('issues.edit', compact('issue', 'projects', 'statuses', 'priorities', 'severities', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'issue_title'       => 'required|string|max:255',
            'issue_description' => 'required|string',
            'project_id'        => 'required|exists:projects,project_id',
            'status_id'         => 'required|exists:issue_statuses,status_id',
        ]);

        $issue = Issue::findOrFail($id);
        $oldStatusName = optional($issue->status)->status_name;
        $oldTitle = $issue->issue_title;

        $issue->update($request->all());
        $issue->refresh();

        if ($oldStatusName !== optional($issue->status)->status_name) {
            $this->logIssueActivity(
                $issue,
                'Updated issue status',
                $oldStatusName,
                optional($issue->status)->status_name
            );
        } else {
            $this->logIssueActivity(
                $issue,
                'Updated issue',
                $oldTitle,
                $issue->issue_title
            );
        }

        return redirect()->route('issues.index')->with('success', 'Issue updated successfully.');
    }

    public function destroy($id)
    {
        $issue = Issue::findOrFail($id);
        $this->logIssueActivity($issue, 'Deleted issue', $issue->issue_title, null);
        $issue->delete();

        return redirect()->route('issues.index')->with('success', 'Issue deleted successfully.');
    }
}