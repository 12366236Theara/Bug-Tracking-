@extends('layouts.app')

@section('title', 'User Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-person me-2"></i>User Profile</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('users.edit', $user->user_id) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="card shadow-sm" style="max-width:500px;">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr><th style="width:140px">Full Name</th><td>{{ $user->full_name }}</td></tr>
            <tr><th>Username</th><td><code>{{ $user->username }}</code></td></tr>
            <tr><th>Email</th><td>{{ $user->email }}</td></tr>
            <tr><th>Phone</th><td>{{ $user->phone ?? '—' }}</td></tr>
            <tr><th>Gender</th><td>{{ $user->gender ?? '—' }}</td></tr>
            <tr><th>Role</th><td><span class="badge bg-secondary">{{ optional($user->role)->role_name ?? '—' }}</span></td></tr>
            <tr><th>Status</th>
                <td>
                    <span class="badge bg-{{ $user->status === 'Active' ? 'success' : 'warning text-dark' }}">
                        {{ $user->status }}
                    </span>
                </td>
            </tr>
            <tr><th>Joined</th><td>{{ $user->created_at }}</td></tr>
        </table>
    </div>
</div>
@endsection
