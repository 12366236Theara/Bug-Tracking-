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
    public function index()
    {
        $issues = Issue::with(['project', 'assignee', 'status', 'priority'])->get();
        return view('issues', compact('issues')); // ✅ fix view path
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
        $issue->update($request->all());

        return redirect()->route('issues.index')->with('success', 'Issue updated successfully.');
    }

    public function destroy($id)
    {
        $issue = Issue::findOrFail($id);
        $issue->delete();

        return redirect()->route('issues.index')->with('success', 'Issue deleted successfully.');
    }
}