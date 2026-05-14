@extends('layouts.app')

@section('title', 'Task Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-check-square me-2"></i>Task Detail</h1>
    <a href="{{ route('my-tasks.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to My Tasks
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="card-title">{{ $task->issue_title }}</h5>
        <hr>
        <div class="row g-3">
            <div class="col-md-6">
                <p><strong>Project:</strong> {{ optional($task->project)->project_name ?? '—' }}</p>
                <p><strong>Status:</strong>
                    <span class="badge bg-info text-dark">{{ optional($task->status)->status_name ?? '—' }}</span>
                </p>
                <p><strong>Priority:</strong>
                    <span class="badge bg-warning text-dark">{{ optional($task->priority)->priority_name ?? '—' }}</span>
                </p>
                <p><strong>Reported By:</strong> {{ optional($task->reporter)->full_name ?? '—' }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Due Date:</strong> {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d M Y') : '—' }}</p>
                <p><strong>Resolved At:</strong> {{ $task->resolved_at ?? '—' }}</p>
                <p><strong>Closed At:</strong> {{ $task->closed_at ?? '—' }}</p>
            </div>
        </div>
        <h6 class="mt-3">Description</h6>
        <p>{{ $task->issue_description }}</p>
        @if($task->steps_to_reproduce)
            <h6>Steps to Reproduce</h6>
            <p>{{ $task->steps_to_reproduce }}</p>
        @endif
        @if($task->expected_result)
            <h6>Expected Result</h6>
            <p>{{ $task->expected_result }}</p>
        @endif
        @if($task->actual_result)
            <h6>Actual Result</h6>
            <p>{{ $task->actual_result }}</p>
        @endif
    </div>
</div>
@endsection
