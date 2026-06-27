@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-check-square me-2"></i>My Tasks</h1>
</div>

{{-- Filters --}}
<form method="GET" action="{{ route('my-tasks.index') }}" class="row g-2 mb-4">
    <div class="col-md-4">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control" placeholder="Search my tasks..."
                   value="{{ request('search') }}">
        </div>
    </div>
    <div class="col-md-3">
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
    <div class="col-md-1 d-grid">
        <button type="submit" class="btn btn-primary">Go</button>
        <a href="{{ route('my-tasks.index') }}" class="btn btn-outline-secondary mt-2">Reset</a>
    </div>
</form>

{{-- Task Cards --}}
@if($tasks->isEmpty())
    <div class="alert alert-info">You have no tasks assigned to you.</div>
@else
    <div class="row g-3">
        @foreach($tasks as $task)
        @php
            $priorityName = optional($task->priority)->priority_name;
            $statusName   = optional($task->status)->status_name;
            $projectName  = optional($task->project)->project_name;
            $badgeClass   = $priorityName === 'Critical' ? 'danger' : ($priorityName === 'High' ? 'warning text-dark' : 'secondary');
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-{{ $badgeClass }}">
                            {{ $priorityName ?? 'No Priority' }}
                        </span>
                        <span class="badge bg-info text-dark">{{ $statusName ?? 'Unknown' }}</span>
                    </div>
                    <h6 class="card-title">
                        <a href="{{ route('my-tasks.show', $task->issue_id) }}" class="text-decoration-none">
                            {{ $task->issue_title }}
                        </a>
                    </h6>
                    <p class="card-text small text-muted">{{ $projectName ?? 'No Project' }}</p>
                    @if($task->due_date)
                        <p class="card-text small {{ \Carbon\Carbon::parse($task->due_date)->isPast() ? 'text-danger fw-bold' : 'text-muted' }}">
                            <i class="bi bi-calendar-event me-1"></i>Due: {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}
                        </p>
                    @endif
                </div>
                <div class="card-footer bg-transparent">
                    <form action="{{ route('my-tasks.updateStatus', $task->issue_id) }}" method="POST" class="d-flex gap-2">
                        @csrf @method('PUT')
                        <select name="status_id" class="form-select form-select-sm">
                            @foreach($statuses as $s)
                                <option value="{{ $s->status_id }}" {{ $task->status_id == $s->status_id ? 'selected' : '' }}>
                                    {{ $s->status_name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
