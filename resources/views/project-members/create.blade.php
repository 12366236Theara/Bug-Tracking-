@extends('layouts.app')

@section('title', 'Add Member')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-person-plus me-2"></i>Add Member — {{ $project->project_name }}</h1>
    <a href="{{ route('project-members.index', $project->project_id) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card shadow-sm" style="max-width:500px;">
    <div class="card-body">
        @if($users->isEmpty())
            <div class="alert alert-warning">All active users are already members of this project.</div>
        @else
        <form action="{{ route('project-members.store', $project->project_id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">User <span class="text-danger">*</span></label>
                <select name="user_id" class="form-select @error('user_id') is-invalid @enderror">
                    <option value="">— Select User —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->user_id }}" {{ old('user_id') == $user->user_id ? 'selected' : '' }}>
                            {{ $user->full_name }} ({{ $user->username }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Role in Project <span class="text-danger">*</span></label>
                <select name="member_role" class="form-select @error('member_role') is-invalid @enderror">
                    <option value="">— Select Role —</option>
                    <option value="Developer" {{ old('member_role') === 'Developer' ? 'selected' : '' }}>Developer</option>
                    <option value="Tester" {{ old('member_role') === 'Tester' ? 'selected' : '' }}>Tester</option>
                    <option value="Project Manager" {{ old('member_role') === 'Project Manager' ? 'selected' : '' }}>Project Manager</option>
                    <option value="Designer" {{ old('member_role') === 'Designer' ? 'selected' : '' }}>Designer</option>
                    <option value="Viewer" {{ old('member_role') === 'Viewer' ? 'selected' : '' }}>Viewer</option>
                </select>
                @error('member_role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Joined Date</label>
                <input type="date" name="joined_date" class="form-control"
                       value="{{ old('joined_date', date('Y-m-d')) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select">
                    <option value="Active" selected>Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Add Member</button>
        </form>
        @endif
    </div>
</div>
@endsection
