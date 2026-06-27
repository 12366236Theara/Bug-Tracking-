@extends('layouts.app')

@section('title', 'Dashboard - Bug Tracker')

@section('content')
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1">Dashboard</h1>
            <p class="text-muted">Welcome back, {{ $currentUser->full_name ?? 'there' }}. You are viewing the {{ $roleLabel }} workspace.</p>
        </div>
        @if($isAdmin)
            <span class="badge bg-primary-subtle text-primary px-3 py-2">Admin control center</span>
        @else
            <span class="badge bg-info-subtle text-info px-3 py-2">Issue tracking workspace</span>
        @endif
    </div>
</div>

@if($isAdmin)
<div class="alert alert-primary border-0 shadow-sm mb-4">
    <h5 class="fw-semibold mb-2">Admin control center</h5>
    <p class="mb-0">Manage users, oversee projects, monitor issues, and send notifications from one place.</p>
</div>
@endif

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg">
        <div class="card card-stat border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="bi bi-bug fs-4 text-primary"></i>
                    </div>
                </div>
                <h3 class="h2 fw-bold mb-0">{{ $totalBugs }}</h3>
                <p class="text-muted small mb-0">Total Bugs</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg">
        <div class="card card-stat border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="bi bi-exclamation-circle fs-4 text-info"></i>
                    </div>
                </div>
                <h3 class="h2 fw-bold mb-0">{{ $openBugs }}</h3>
                <p class="text-muted small mb-0">Open Bugs</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg">
        <div class="card card-stat border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="bi bi-clock fs-4 text-warning"></i>
                    </div>
                </div>
                <h3 class="h2 fw-bold mb-0">{{ $inProgressBugs }}</h3>
                <p class="text-muted small mb-0">In Progress</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg">
        <div class="card card-stat border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="bi bi-check-circle fs-4 text-success"></i>
                    </div>
                </div>
                <h3 class="h2 fw-bold mb-0">{{ $resolvedBugs }}</h3>
                <p class="text-muted small mb-0">Resolved</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg">
        <div class="card card-stat border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="bg-secondary bg-opacity-10 p-3 rounded">
                        <i class="bi bi-x-circle fs-4 text-secondary"></i>
                    </div>
                </div>
                <h3 class="h2 fw-bold mb-0">{{ $closedBugs }}</h3>
                <p class="text-muted small mb-0">Closed</p>
            </div>
        </div>
    </div>
</div>

@if($isAdmin)
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-people-fill text-primary fs-5"></i>
                    <h6 class="mb-0 fw-semibold">Manage users</h6>
                </div>
                <p class="text-muted small mb-0">Create, edit, activate, deactivate, and assign roles to users.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-folder2-open text-success fs-5"></i>
                    <h6 class="mb-0 fw-semibold">Manage projects</h6>
                </div>
                <p class="text-muted small mb-0">Organize projects, add members, and keep delivery on track.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-bell-fill text-warning fs-5"></i>
                    <h6 class="mb-0 fw-semibold">Send notifications</h6>
                </div>
                <p class="text-muted small mb-0">Keep the team informed with role-based updates and alerts.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-graph-up-arrow text-danger fs-5"></i>
                    <h6 class="mb-0 fw-semibold">View reports</h6>
                </div>
                <p class="text-muted small mb-0">Track activity logs and review issue trends across the system.</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">
                Bug Status Distribution
            </h5>

            <div style="height:300px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>
    <div class="col-lg-6">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">
                Bugs by Priority
            </h5>

            <div style="height:300px;">
                <canvas id="priorityChart"></canvas>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Recent Activity -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0 fw-semibold">Recent Activity</h5>
    </div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @forelse($recentActivities as $activity)
            <div class="list-group-item">
                <div class="d-flex gap-2 mb-2">
                    @php
                        $statusClass = 'open';
                        if(str_contains(strtolower($activity->action_type), 'update') || str_contains(strtolower($activity->action_type), 'progress')) $statusClass = 'progress';
                        if(str_contains(strtolower($activity->action_type), 'resolv')) $statusClass = 'resolved';
                        if(str_contains(strtolower($activity->action_type), 'clos')) $statusClass = 'closed';
                    @endphp
                    <span class="badge badge-status-{{ $statusClass }}">{{ strtolower($activity->action_type) }}</span>
                    <span class="small text-muted">{{ $activity->issue->issue_title ?? 'Issue #' . $activity->issue_id }}</span>
                </div>
                <h6 class="mb-1">
                    @if($activity->old_value && $activity->new_value)
                        Changed from "{{ $activity->old_value }}" to "{{ $activity->new_value }}"
                    @else
                        {{ $activity->action_type }}
                    @endif
                </h6>
                <p class="small text-muted mb-0">by <strong>{{ $activity->user->full_name ?? 'System' }}</strong> • {{ \Carbon\Carbon::parse($activity->action_time)->diffForHumans() }}</p>
            </div>
            @empty
            <div class="list-group-item text-center text-muted">
                No recent activity found.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Status Pie Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'pie',
        data: {
            labels: ['Open', 'In Progress', 'Resolved', 'Closed'],
            datasets: [{
                data: {!! json_encode($statusCounts) !!},
                backgroundColor: ['#3b82f6', '#f97316', '#10b981', '#6b7280']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Priority Bar Chart
    const priorityCtx = document.getElementById('priorityChart').getContext('2d');
    new Chart(priorityCtx, {
        type: 'bar',
        data: {
            labels: ['Critical', 'High', 'Medium', 'Low'],
            datasets: [{
                label: 'Bugs',
                data: {!! json_encode($priorityCounts) !!},
                backgroundColor: ['#ef4444', '#f97316', '#f59e0b', '#10b981']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endpush
