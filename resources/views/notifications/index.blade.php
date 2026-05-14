@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-bell me-2"></i>Notifications
        @if($unreadCount > 0)
            <span class="badge bg-danger ms-2">{{ $unreadCount }}</span>
        @endif
    </h1>
    @if($notifications->where('is_read', 0)->count() > 0)
        <form action="{{ route('notifications.markAllRead') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-check-all me-1"></i>Mark All as Read
            </button>
        </form>
    @endif
</div>

@if($notifications->isEmpty())
    <div class="alert alert-info">No notifications yet.</div>
@else
    <div class="list-group shadow-sm">
        @foreach($notifications as $notification)
        <div class="list-group-item list-group-item-action {{ $notification->is_read ? '' : 'list-group-item-light border-start border-primary border-3' }}">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    @if(!$notification->is_read)
                        <span class="badge bg-primary me-2">New</span>
                    @endif
                    <strong>{{ $notification->title }}</strong>
                    <p class="mb-1 text-muted small">{{ $notification->message }}</p>
                    <small class="text-muted">
                        <i class="bi bi-clock me-1"></i>{{ $notification->created_at }}
                        @if($notification->issue)
                            &bull; Issue: <a href="{{ route('issues.show', $notification->issue_id) }}">{{ $notification->issue->issue_title }}</a>
                        @endif
                    </small>
                </div>
                <div class="d-flex gap-2 ms-3">
                    @if(!$notification->is_read)
                        <form action="{{ route('notifications.markAsRead', $notification->notification_id) }}" method="POST">
                            @csrf @method('PUT')
                            <button type="submit" class="btn btn-sm btn-outline-success" title="Mark as Read">
                                <i class="bi bi-check"></i>
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('notifications.destroy', $notification->notification_id) }}" method="POST"
                          onsubmit="return confirm('Delete this notification?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
