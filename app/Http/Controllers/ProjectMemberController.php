<?php

namespace App\Http\Controllers;

use App\Models\ProjectMember;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectMemberController extends Controller
{
    /**
     * List all members of a project.
     */
    public function index($projectId)
    {
        $project = Project::findOrFail($projectId);
        $members = ProjectMember::with('user')
                                ->where('project_id', $projectId)
                                ->get();

        return view('project-members.index', compact('project', 'members'));
    }

    /**
     * Show the form to add a new member to a project.
     */
    public function create($projectId)
    {
        $project = Project::findOrFail($projectId);

        // Only show users not already in the project
        $existingUserIds = ProjectMember::where('project_id', $projectId)->pluck('user_id');
        $users = User::whereNotIn('user_id', $existingUserIds)->where('status', 'Active')->get();

        return view('project-members.create', compact('project', 'users'));
    }

    /**
     * Add a member to a project.
     */
    public function store(Request $request, $projectId)
    {
        $request->validate([
            'user_id'     => 'required|exists:users,user_id',
            'member_role' => 'required|string|max:50',
            'joined_date' => 'nullable|date',
            'status'      => 'required|in:Active,Inactive',
        ]);

        // Prevent duplicate membership
        $exists = ProjectMember::where('project_id', $projectId)
                               ->where('user_id', $request->user_id)
                               ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'User is already a member of this project.');
        }

        ProjectMember::create([
            'project_id'  => $projectId,
            'user_id'     => $request->user_id,
            'member_role' => $request->member_role,
            'joined_date' => $request->joined_date ?? now()->toDateString(),
            'status'      => $request->status,
        ]);

        return redirect()->route('project-members.index', $projectId)
                         ->with('success', 'Member added successfully.');
    }

    /**
     * Show the form to edit a member's role/status.
     */
    public function edit($projectId, $memberId)
    {
        $project = Project::findOrFail($projectId);
        $member  = ProjectMember::with('user')->findOrFail($memberId);

        return view('project-members.edit', compact('project', 'member'));
    }

    /**
     * Update a project member's role or status.
     */
    public function update(Request $request, $projectId, $memberId)
    {
        $request->validate([
            'member_role' => 'required|string|max:50',
            'status'      => 'required|in:Active,Inactive',
        ]);

        $member = ProjectMember::where('project_id', $projectId)->findOrFail($memberId);
        $member->update([
            'member_role' => $request->member_role,
            'status'      => $request->status,
        ]);

        return redirect()->route('project-members.index', $projectId)
                         ->with('success', 'Member updated successfully.');
    }

    /**
     * Remove a member from a project.
     */
    public function destroy($projectId, $memberId)
    {
        $member = ProjectMember::where('project_id', $projectId)->findOrFail($memberId);
        $member->delete();

        return redirect()->route('project-members.index', $projectId)
                         ->with('success', 'Member removed from project.');
    }
}
