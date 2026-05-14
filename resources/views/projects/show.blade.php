@extends('layouts.app')

@section('title', 'Project Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-folder me-2"></i>Project Detail</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('project-members.index', $project->project_id) }}" class="btn btn-outline-info btn-sm">
            <i class="bi bi-people me-1"></i>Members
        </a>
        <a href="{{ route('projects.edit', $project->project_id) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="card shadow-sm" style="max-width:600px;">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr><th style="width:150px">Project Name</th><td>{{ $project->project_name }}</td></tr>
            <tr><th>Project Code</th><td><span class="badge bg-primary">{{ $project->project_code }}</span></td></tr>
            <tr><th>Description</th><td>{{ $project->description ?? '—' }}</td></tr>
            <tr><th>Status</th>
                <td>
                    <span class="badge bg-{{ $project->status === 'Active' ? 'success' : ($project->status === 'On Hold' ? 'warning text-dark' : 'secondary') }}">
                        {{ $project->status }}
                    </span>
                </td>
            </tr>
            <tr><th>Start Date</th><td>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d M Y') : '—' }}</td></tr>
            <tr><th>End Date</th><td>{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d M Y') : '—' }}</td></tr>
            <tr><th>Created By</th><td>{{ optional($project->creator)->full_name ?? '—' }}</td></tr>
            <tr><th>Created At</th><td>{{ $project->created_at }}</td></tr>
        </table>
    </div>
</div>
@endsection
