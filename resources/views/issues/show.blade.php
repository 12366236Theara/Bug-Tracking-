@extends('layouts.app')

@section('title', 'Issue Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-bug me-2"></i>Issue Detail</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('issues.edit', $issue->issue_id) }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('issues.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title">{{ $issue->issue_title }}</h5>
                <hr>
                <h6>Description</h6>
                <p>{{ $issue->issue_description }}</p>
                @if($issue->steps_to_reproduce)
                    <h6>Steps to Reproduce</h6>
                    <p>{{ $issue->steps_to_reproduce }}</p>
                @endif
                @if($issue->expected_result)
                    <h6>Expected Result</h6>
                    <p>{{ $issue->expected_result }}</p>
                @endif
                @if($issue->actual_result)
                    <h6>Actual Result</h6>
                    <p>{{ $issue->actual_result }}</p>
                @endif
            </div>
        </div>

        {{-- Comment form --}}
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="mb-3">Add Comment</h6>
                <form action="{{ route('issue-comments.store', $issue->issue_id) }}" method="POST">
                    @csrf
                    <textarea name="comment_text" rows="3" class="form-control mb-2"
                              placeholder="Write a comment..."></textarea>
                    @error('comment_text')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <button type="submit" class="btn btn-sm btn-primary">Post Comment</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Details</h6>
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td class="text-muted">Project</td>
                        <td>{{ optional($issue->project)->project_name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td><span class="badge bg-info text-dark">{{ optional($issue->status)->status_name ?? '—' }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Priority</td>
                        <td><span class="badge bg-warning text-dark">{{ optional($issue->priority)->priority_name ?? '—' }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Assigned To</td>
                        <td>{{ optional($issue->assignee)->full_name ?? 'Unassigned' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Reported By</td>
                        <td>{{ optional($issue->reporter)->full_name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Due Date</td>
                        <td>{{ $issue->due_date ? \Carbon\Carbon::parse($issue->due_date)->format('d M Y') : '—' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Attachment upload --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">Attachments</h6>
                <form action="{{ route('issue-attachments.store', $issue->issue_id) }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="attachment" class="form-control form-control-sm mb-2">
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-upload me-1"></i>Upload
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
