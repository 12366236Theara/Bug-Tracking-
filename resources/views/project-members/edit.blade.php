@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-pencil me-2"></i>Edit Member — {{ $project->project_name }}</h1>
    <a href="{{ route('project-members.index', $project->project_id) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card shadow-sm" style="max-width:500px;">
    <div class="card-body">
        <p class="text-muted mb-3">Editing: <strong>{{ optional($member->user)->full_name ?? '—' }}</strong></p>
        <form action="{{ route('project-members.update', [$project->project_id, $member->project_member_id]) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Role in Project <span class="text-danger">*</span></label>
                <select name="member_role" class="form-select @error('member_role') is-invalid @enderror">
                    @foreach(['Developer','Tester','Project Manager','Designer','Viewer'] as $role)
                        <option value="{{ $role }}" {{ old('member_role', $member->member_role) === $role ? 'selected' : '' }}>
                            {{ $role }}
                        </option>
                    @endforeach
                </select>
                @error('member_role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select">
                    <option value="Active" {{ old('status', $member->status) === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status', $member->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update</button>
            <a href="{{ route('project-members.index', $project->project_id) }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
