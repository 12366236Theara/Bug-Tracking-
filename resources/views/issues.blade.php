@extends('layouts.app')
@section('title', 'Issues - Bug Tracker')

@section('content')
{{-- ✅ No <nav> or <main> here — layouts.app handles those --}}

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Issues / Bugs</h1>
        <p class="text-muted mb-0">Track and manage all reported issues</p>
    </div>
    <a href="{{ route('issues.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Report Bug
    </a>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('issues.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input name="search" type="text" class="form-control" placeholder="Search issues..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <select name="project_id" class="form-select">
                    <option value="">All Projects</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->project_id }}" {{ request('project_id') == $project->project_id ? 'selected' : '' }}>
                            {{ $project->project_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status_id" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status->status_id }}" {{ request('status_id') == $status->status_id ? 'selected' : '' }}>
                            {{ $status->status_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority_id" class="form-select">
                    <option value="">All Priorities</option>
                    @foreach($priorities as $priority)
                        <option value="{{ $priority->priority_id }}" {{ request('priority_id') == $priority->priority_id ? 'selected' : '' }}>
                            {{ $priority->priority_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('issues.index') }}" class="btn btn-outline-secondary mt-2">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Issues Table -->
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th><th>TITLE</th><th>PROJECT</th>
                    <th>PRIORITY</th><th>STATUS</th><th>ASSIGNED TO</th>
                    <th>DUE DATE</th><th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($issues as $issue)
                <tr>
                    <td><span class="badge bg-primary">#{{ $issue->issue_id }}</span></td>
                    <td><div style="max-width:250px;">{{ $issue->issue_title }}</div></td>
                    <td><small>{{ $issue->project->project_name ?? '-' }}</small></td>
                    <td>
                        <span class="badge badge-priority-{{ strtolower($issue->priority->priority_name ?? 'low') }}">
                            {{ $issue->priority->priority_name ?? '-' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-status-{{ strtolower(str_replace(' ', '-', $issue->status->status_name ?? 'open')) }}">
                            {{ $issue->status->status_name ?? '-' }}
                        </span>
                    </td>
                    <td><small>{{ $issue->assignee->full_name ?? 'Unassigned' }}</small></td>
                    <td><small>{{ $issue->due_date ? \Carbon\Carbon::parse($issue->due_date)->format('M d, Y') : '-' }}</small></td>
                    <td>
                        <a href="{{ route('issues.show', $issue->issue_id) }}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('issues.edit', $issue->issue_id) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('issues.destroy', $issue->issue_id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">No issues found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection