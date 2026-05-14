@extends('layouts.app')

@section('title', 'Project Members')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0">
        <i class="bi bi-people me-2"></i>Members — {{ $project->project_name }}
    </h1>
    <div class="d-flex gap-2">
        <a href="{{ route('project-members.create', $project->project_id) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i>Add Member
        </a>
        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Projects
        </a>
    </div>
</div>

@if($members->isEmpty())
    <div class="alert alert-info">No members in this project yet.</div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role in Project</th>
                        <th>Joined Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $i => $member)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ optional($member->user)->full_name ?? '—' }}</td>
                        <td><code>{{ optional($member->user)->username ?? '—' }}</code></td>
                        <td><span class="badge bg-info text-dark">{{ $member->member_role }}</span></td>
                        <td>{{ $member->joined_date ?? '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $member->status === 'Active' ? 'success' : 'secondary' }}">
                                {{ $member->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('project-members.edit', [$project->project_id, $member->project_member_id]) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('project-members.destroy', [$project->project_id, $member->project_member_id]) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Remove this member?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-person-dash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
