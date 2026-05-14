@extends('layouts.app')

@section('title', 'Edit Project')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-pencil me-2"></i>Edit Project</h1>
    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Projects
    </a>
</div>

<div class="card shadow-sm" style="max-width:650px;">
    <div class="card-body">
        <form action="{{ route('projects.update', $project->project_id) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Project Name <span class="text-danger">*</span></label>
                    <input type="text" name="project_name"
                           class="form-control @error('project_name') is-invalid @enderror"
                           value="{{ old('project_name', $project->project_name) }}">
                    @error('project_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Project Code <span class="text-danger">*</span></label>
                    <input type="text" name="project_code"
                           class="form-control @error('project_code') is-invalid @enderror"
                           value="{{ old('project_code', $project->project_code) }}">
                    @error('project_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $project->description) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Start Date</label>
                    <input type="date" name="start_date" class="form-control"
                           value="{{ old('start_date', $project->start_date) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">End Date</label>
                    <input type="date" name="end_date" class="form-control"
                           value="{{ old('end_date', $project->end_date) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="Active" {{ old('status', $project->status) === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="On Hold" {{ old('status', $project->status) === 'On Hold' ? 'selected' : '' }}>On Hold</option>
                        <option value="Completed" {{ old('status', $project->status) === 'Completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update Project</button>
                <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
