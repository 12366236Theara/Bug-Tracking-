@extends('layouts.app')

@section('title', 'Create Issue')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-bug me-2"></i>Report New Bug</h1>
    <a href="{{ route('issues.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Issues
    </a>
</div>

<form action="{{ route('issues.store') }}" method="POST">
    @csrf

    {{-- Basic Information --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Basic Information</h5>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" name="issue_title"
                           class="form-control @error('issue_title') is-invalid @enderror"
                           value="{{ old('issue_title') }}" placeholder="Brief description of the issue">
                    @error('issue_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                    <textarea name="issue_description" rows="4"
                              class="form-control @error('issue_description') is-invalid @enderror"
                              placeholder="Detailed description of the issue">{{ old('issue_description') }}</textarea>
                    @error('issue_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Project <span class="text-danger">*</span></label>
                    <select name="project_id" class="form-select @error('project_id') is-invalid @enderror">
                        <option value="">— Select Project —</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->project_id }}" {{ old('project_id') == $project->project_id ? 'selected' : '' }}>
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
                            <option value="{{ $user->user_id }}" {{ old('assigned_to') == $user->user_id ? 'selected' : '' }}>
                                {{ $user->full_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Priority</label>
                    <select name="priority_id" class="form-select">
                        <option value="">— Select Priority —</option>
                        @foreach($priorities as $priority)
                            <option value="{{ $priority->priority_id }}" {{ old('priority_id') == $priority->priority_id ? 'selected' : '' }}>
                                {{ $priority->priority_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Severity</label>
                    <select name="severity_id" class="form-select">
                        <option value="">— Select Severity —</option>
                        @foreach($severities as $severity)
                            <option value="{{ $severity->severity_id }}" {{ old('severity_id') == $severity->severity_id ? 'selected' : '' }}>
                                {{ $severity->severity_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select name="status_id" class="form-select @error('status_id') is-invalid @enderror">
                        <option value="">— Select Status —</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status->status_id }}" {{ old('status_id') == $status->status_id ? 'selected' : '' }}>
                                {{ $status->status_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('status_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
                </div>
            </div>
        </div>
    </div>

    {{-- Reproduction Details --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Reproduction Details</h5>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Steps to Reproduce</label>
                    <textarea name="steps_to_reproduce" rows="4" class="form-control"
                              placeholder="1. Go to login page&#10;2. Enter credentials&#10;3. Click submit&#10;4. Observe the error">{{ old('steps_to_reproduce') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Expected Result</label>
                    <textarea name="expected_result" rows="3" class="form-control"
                              placeholder="What should happen">{{ old('expected_result') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Actual Result</label>
                    <textarea name="actual_result" rows="3" class="form-control"
                              placeholder="What actually happens (the bug)">{{ old('actual_result') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-3">
        <a href="{{ route('issues.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Submit Bug Report</button>
    </div>
</form>
@endsection
