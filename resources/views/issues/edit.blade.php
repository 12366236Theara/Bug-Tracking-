@extends('layouts.app')

@section('title', 'Edit Issue')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-pencil me-2"></i>Edit Issue</h1>
    <a href="{{ route('issues.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Issues
    </a>
</div>

<form action="{{ route('issues.update', $issue->issue_id) }}" method="POST">
    @csrf @method('PUT')

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Basic Information</h5>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" name="issue_title"
                           class="form-control @error('issue_title') is-invalid @enderror"
                           value="{{ old('issue_title', $issue->issue_title) }}">
                    @error('issue_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                    <textarea name="issue_description" rows="4"
                              class="form-control @error('issue_description') is-invalid @enderror">{{ old('issue_description', $issue->issue_description) }}</textarea>
                    @error('issue_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Project <span class="text-danger">*</span></label>
                    <select name="project_id" class="form-select @error('project_id') is-invalid @enderror">
                        @foreach($projects as $project)
                            <option value="{{ $project->project_id }}" {{ old('project_id', $issue->project_id) == $project->project_id ? 'selected' : '' }}>
                                {{ $project->project_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('project_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Assign To</label>
                    <select name="assigned_to" class="form-select">
                        <option value="">— Unassigned —</option>
                        @foreach($users as $user)
                            <option value="{{ $user->user_id }}" {{ old('assigned_to', $issue->assigned_to) == $user->user_id ? 'selected' : '' }}>
                                {{ $user->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Priority</label>
                    <select name="priority_id" class="form-select">
                        <option value="">— None —</option>
                        @foreach($priorities as $priority)
                            <option value="{{ $priority->priority_id }}" {{ old('priority_id', $issue->priority_id) == $priority->priority_id ? 'selected' : '' }}>
                                {{ $priority->priority_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Severity</label>
                    <select name="severity_id" class="form-select">
                        <option value="">— None —</option>
                        @foreach($severities as $severity)
                            <option value="{{ $severity->severity_id }}" {{ old('severity_id', $issue->severity_id) == $severity->severity_id ? 'selected' : '' }}>
                                {{ $severity->severity_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select name="status_id" class="form-select @error('status_id') is-invalid @enderror">
                        @foreach($statuses as $status)
                            <option value="{{ $status->status_id }}" {{ old('status_id', $issue->status_id) == $status->status_id ? 'selected' : '' }}>
                                {{ $status->status_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('status_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Due Date</label>
                    <input type="date" name="due_date" class="form-control"
                           value="{{ old('due_date', $issue->due_date) }}">
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Reproduction Details</h5>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Steps to Reproduce</label>
                    <textarea name="steps_to_reproduce" rows="4" class="form-control">{{ old('steps_to_reproduce', $issue->steps_to_reproduce) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Expected Result</label>
                    <textarea name="expected_result" rows="3" class="form-control">{{ old('expected_result', $issue->expected_result) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Actual Result</label>
                    <textarea name="actual_result" rows="3" class="form-control">{{ old('actual_result', $issue->actual_result) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-3">
        <a href="{{ route('issues.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update Issue</button>
    </div>
</form>
@endsection
