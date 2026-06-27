@extends('layouts.app')

@section('title', 'Admin – Send Notification | Bug Tracker')

@push('styles')
<style>
    /* ── Page tokens ───────────────────────────────────────────── */
    :root {
        --card-bg      : #ffffff;
        --card-border  : #e9ecef;
        --accent       : #6366f1;
        --accent-light : #eef2ff;
        --accent-hover : #4f46e5;
        --danger       : #ef4444;
        --danger-light : #fef2f2;
        --text-muted   : #6b7280;
        --radius       : 12px;
        --shadow       : 0 4px 24px rgba(99,102,241,.08);
    }

    /* ── Layout helpers ────────────────────────────────────────── */
    .page-header { margin-bottom: 2rem; }
    .page-header .badge-admin {
        display       : inline-flex;
        align-items   : center;
        gap           : .35rem;
        background    : var(--accent-light);
        color         : var(--accent);
        font-size     : .72rem;
        font-weight   : 600;
        padding       : .25rem .65rem;
        border-radius : 999px;
        margin-bottom : .5rem;
        letter-spacing: .04em;
        text-transform: uppercase;
    }
    .page-header h1 { font-size: 1.6rem; font-weight: 700; color: #111827; }
    .page-header p  { color: var(--text-muted); font-size: .9rem; }

    /* ── Card ──────────────────────────────────────────────────── */
    .n-card {
        background    : var(--card-bg);
        border        : 1px solid var(--card-border);
        border-radius : var(--radius);
        box-shadow    : var(--shadow);
        padding       : 1.75rem 2rem;
        margin-bottom : 1.75rem;
    }
    .n-card-title {
        font-size  : 1rem;
        font-weight: 700;
        color      : #111827;
        display    : flex;
        align-items: center;
        gap        : .5rem;
        margin-bottom: 1.25rem;
    }
    .n-card-title i { color: var(--accent); font-size: 1.1rem; }

    /* ── Form controls ─────────────────────────────────────────── */
    .form-label {
        font-size  : .82rem;
        font-weight: 600;
        color      : #374151;
        margin-bottom: .35rem;
    }
    .form-control, .form-select {
        border-radius: 8px;
        border       : 1.5px solid #d1d5db;
        font-size    : .88rem;
        padding      : .55rem .8rem;
        transition   : border-color .2s, box-shadow .2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--accent);
        box-shadow  : 0 0 0 3px rgba(99,102,241,.15);
        outline     : none;
    }
    textarea.form-control { resize: vertical; min-height: 110px; }

    /* ── Recipient toggle ──────────────────────────────────────── */
    .recipient-toggle {
        display    : flex;
        gap        : .75rem;
        margin-bottom: 1rem;
    }
    .recipient-toggle label {
        flex           : 1;
        display        : flex;
        align-items    : center;
        gap            : .5rem;
        border         : 1.5px solid #d1d5db;
        border-radius  : 8px;
        padding        : .6rem 1rem;
        cursor         : pointer;
        font-size      : .87rem;
        font-weight    : 600;
        transition     : border-color .2s, background .2s;
    }
    .recipient-toggle input[type="radio"] { accent-color: var(--accent); }
    .recipient-toggle label:has(input:checked) {
        border-color: var(--accent);
        background  : var(--accent-light);
        color       : var(--accent);
    }

    /* ── Submit button ─────────────────────────────────────────── */
    .btn-send {
        background   : var(--accent);
        color        : #fff;
        border       : none;
        border-radius: 8px;
        padding      : .6rem 1.5rem;
        font-size    : .88rem;
        font-weight  : 600;
        display      : inline-flex;
        align-items  : center;
        gap          : .4rem;
        transition   : background .2s, transform .15s, box-shadow .2s;
        cursor       : pointer;
    }
    .btn-send:hover {
        background : var(--accent-hover);
        transform  : translateY(-1px);
        box-shadow : 0 6px 16px rgba(99,102,241,.35);
        color      : #fff;
    }

    /* ── Table ─────────────────────────────────────────────────── */
    .n-table { width: 100%; border-collapse: collapse; font-size: .86rem; }
    .n-table thead th {
        background   : #f9fafb;
        font-weight  : 700;
        color        : #374151;
        font-size    : .78rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        padding      : .75rem 1rem;
        border-bottom: 1.5px solid var(--card-border);
        white-space  : nowrap;
    }
    .n-table tbody td {
        padding      : .85rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        color        : #374151;
    }
    .n-table tbody tr:last-child td { border-bottom: none; }
    .n-table tbody tr:hover td { background: #fafbff; }

    /* ── Type badge ────────────────────────────────────────────── */
    .type-badge {
        display      : inline-block;
        padding      : .2rem .7rem;
        border-radius: 999px;
        font-size    : .72rem;
        font-weight  : 600;
        text-transform: capitalize;
    }
    .type-badge.info       { background:#dbeafe; color:#1d4ed8; }
    .type-badge.warning    { background:#fef3c7; color:#92400e; }
    .type-badge.alert      { background:#fee2e2; color:#991b1b; }
    .type-badge.general    { background:#e0f2fe; color:#0369a1; }
    .type-badge.maintenance{ background:#f3e8ff; color:#7e22ce; }

    /* ── Delete button ─────────────────────────────────────────── */
    .btn-del {
        background   : var(--danger-light);
        color        : var(--danger);
        border       : none;
        border-radius: 6px;
        padding      : .3rem .65rem;
        font-size    : .78rem;
        font-weight  : 600;
        cursor       : pointer;
        transition   : background .2s;
        display      : inline-flex;
        align-items  : center;
        gap          : .3rem;
    }
    .btn-del:hover { background: #fee2e2; }

    /* ── Empty state ───────────────────────────────────────────── */
    .empty-state {
        text-align: center;
        padding   : 3rem 1rem;
        color     : var(--text-muted);
    }
    .empty-state i { font-size: 2.5rem; margin-bottom: .75rem; display: block; }

    /* ── Stats strip ───────────────────────────────────────────── */
    .stats-strip {
        display        : flex;
        gap            : 1rem;
        margin-bottom  : 1.75rem;
        flex-wrap      : wrap;
    }
    .stat-box {
        flex           : 1;
        min-width      : 130px;
        background     : var(--card-bg);
        border         : 1px solid var(--card-border);
        border-radius  : var(--radius);
        padding        : 1rem 1.25rem;
        box-shadow     : var(--shadow);
    }
    .stat-box .s-val { font-size: 1.6rem; font-weight: 800; color: var(--accent); }
    .stat-box .s-lbl { font-size: .78rem; color: var(--text-muted); margin-top: .1rem; }
</style>
@endpush

@section('content')

{{-- ── Page header ─────────────────────────────────────────────────── --}}
<div class="page-header">
    <div class="badge-admin">
        <i class="bi bi-shield-lock-fill"></i> Admin Panel
    </div>
    <h1><i class="bi bi-send-fill me-2 text-primary"></i>Send Notification</h1>
    <p>Compose and send notifications to individual users or broadcast to the entire team.</p>
</div>

{{-- ── Stats strip ──────────────────────────────────────────────────── --}}
<div class="stats-strip">
    <div class="stat-box">
        <div class="s-val">{{ $notications->count() }}</div>
        <div class="s-lbl">Total Sent</div>
    </div>
    <div class="stat-box">
        <div class="s-val">{{ $notications->where('is_read', 0)->count() }}</div>
        <div class="s-lbl">Unread</div>
    </div>
    <div class="stat-box">
        <div class="s-val">{{ $notications->where('is_read', 1)->count() }}</div>
        <div class="s-lbl">Read</div>
    </div>
    <div class="stat-box">
        <div class="s-val">{{ $notications->pluck('user_id')->unique()->count() }}</div>
        <div class="s-lbl">Users Notified</div>
    </div>
</div>

{{-- ── Create form ──────────────────────────────────────────────────── --}}
<div class="n-card">
    <div class="n-card-title">
        <i class="bi bi-pencil-square"></i> Compose Notification
    </div>

    <form action="{{ route('admin.notifications.store') }}" method="POST" id="notifForm">
        @csrf

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger py-2 mb-3" style="border-radius:8px; font-size:.85rem;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-3">

            {{-- Title --}}
            <div class="col-12 col-md-6">
                <label for="title" class="form-label">Notification Title <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control"
                       placeholder="e.g. Scheduled Maintenance Tonight"
                       value="{{ old('title') }}" required>
            </div>

            {{-- Type --}}
            <div class="col-12 col-md-6">
                <label for="notification_type" class="form-label">Type <span class="text-danger">*</span></label>
                <select id="notification_type" name="notification_type" class="form-select" required>
                    <option value="">— Select type —</option>
                    @foreach(['general','info','warning','alert','maintenance'] as $type)
                        <option value="{{ $type }}" {{ old('notification_type') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Message --}}
            <div class="col-12">
                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                <textarea id="message" name="message" class="form-control"
                          placeholder="Write the notification message here…" required>{{ old('message') }}</textarea>
            </div>

            {{-- Recipient toggle --}}
            <div class="col-12">
                <label class="form-label">Send To <span class="text-danger">*</span></label>
                <div class="recipient-toggle">
                    <label>
                        <input type="radio" name="recipient" value="specific"
                               {{ old('recipient', 'specific') === 'specific' ? 'checked' : '' }}
                               onchange="toggleUserSelect(this.value)">
                        <i class="bi bi-person-fill"></i> Specific User
                    </label>
                    <label>
                        <input type="radio" name="recipient" value="all"
                               {{ old('recipient') === 'all' ? 'checked' : '' }}
                               onchange="toggleUserSelect(this.value)">
                        <i class="bi bi-people-fill"></i> All Users
                    </label>
                </div>
            </div>

            {{-- User select (shown only for "specific") --}}
            <div class="col-12 col-md-6" id="userSelectWrap"
                 style="{{ old('recipient') === 'all' ? 'display:none' : '' }}">
                <label for="user_id" class="form-label">Select User <span class="text-danger">*</span></label>
                <select id="user_id" name="user_id" class="form-select">
                    <option value="">— Choose a user —</option>
                    @foreach($users as $user)
                        <option value="{{ $user->user_id }}"
                            {{ old('user_id') == $user->user_id ? 'selected' : '' }}>
                            {{ $user->full_name }}
                            @if($user->role) ({{ $user->role->role_name }}) @endif
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Submit --}}
            <div class="col-12 pt-1">
                <button type="submit" class="btn-send">
                    <i class="bi bi-send-fill"></i> Send Notification
                </button>
            </div>

        </div>
    </form>
</div>

{{-- ── Sent notifications table ─────────────────────────────────────── --}}
<div class="n-card">
    <div class="n-card-title">
        <i class="bi bi-clock-history"></i> Sent Notifications
        <span class="badge bg-secondary ms-auto" style="font-size:.75rem; font-weight:600;">
            {{ $notications->count() }}
        </span>
    </div>

    @if($notications->isEmpty())
        <div class="empty-state">
            <i class="bi bi-bell-slash text-secondary"></i>
            <p class="mb-0">No notifications sent yet.<br>
               <span style="font-size:.85rem;">Use the form above to send your first one.</span>
            </p>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table class="n-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Recipient</th>
                        <th>Status</th>
                        <th>Sent At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notications as $n)
                    <tr>
                        <td class="text-muted" style="width:40px;">{{ $loop->iteration }}</td>
                        <td style="font-weight:600; max-width:180px; word-break:break-word;">
                            {{ $n->title }}
                        </td>
                        <td style="max-width:250px; word-break:break-word; color:#6b7280;">
                            {{ Str::limit($n->message, 80) }}
                        </td>
                        <td>
                            <span class="type-badge {{ $n->notification_type ?? 'general' }}">
                                {{ $n->notification_type ?? 'general' }}
                            </span>
                        </td>
                        <td>
                            @if($n->user)
                                <span class="d-flex align-items-center gap-1">
                                    <i class="bi bi-person-fill text-muted"></i>
                                    {{ $n->user->full_name }}
                                </span>
                            @else
                                <span class="text-muted fst-italic">—</span>
                            @endif
                        </td>
                        <td>
                            @if($n->is_read)
                                <span class="type-badge info">Read</span>
                            @else
                                <span class="type-badge warning">Unread</span>
                            @endif
                        </td>
                        <td style="white-space:nowrap; color:#6b7280; font-size:.82rem;">
                            {{ $n->created_at ? \Carbon\Carbon::parse($n->created_at)->format('d M Y, H:i') : '—' }}
                        </td>
                        <td>
                            <form action="{{ route('admin.notifications.destroy', $n->notification_id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Delete this notification?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-del">
                                    <i class="bi bi-trash3-fill"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function toggleUserSelect(value) {
    const wrap = document.getElementById('userSelectWrap');
    const sel  = document.getElementById('user_id');
    if (value === 'all') {
        wrap.style.display = 'none';
        sel.removeAttribute('required');
    } else {
        wrap.style.display = '';
        sel.setAttribute('required', 'required');
    }
}
// Init on page load
(function () {
    const checked = document.querySelector('input[name="recipient"]:checked');
    if (checked) toggleUserSelect(checked.value);
})();
</script>
@endpush
