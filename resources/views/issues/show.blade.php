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
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold mb-0">Attachments</h6>
                    <span class="badge bg-light text-dark">{{ $issue->attachments->count() }}</span>
                </div>

                @if(session('success'))
                    <div class="alert alert-success py-2 px-3 small mb-3">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger py-2 px-3 small mb-3">{{ session('error') }}</div>
                @endif

                <form action="{{ route('issue-attachments.store', $issue->issue_id) }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="attachment" class="form-control form-control-sm mb-2" accept="image/*,.pdf,.doc,.docx,.txt" required>
                    @error('attachment')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-upload me-1"></i>Upload
                    </button>
                </form>

                @if($issue->attachments->isNotEmpty())
                    <div class="mt-3">
                        <div class="list-group list-group-flush">
                            @foreach($issue->attachments as $attachment)
                                <div class="list-group-item px-0 py-2">
                                    @if($attachment->isImage() && $attachment->getPublicUrl())
                                        <a href="{{ $attachment->getPublicUrl() }}" target="_blank" class="d-block mb-2">
                                            <img src="{{ $attachment->getPublicUrl() }}" alt="{{ $attachment->file_name }}"
                                                 class="img-fluid rounded border" style="max-height: 120px; object-fit: cover;">
                                        </a>
                                    @else
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <i class="bi bi-file-earmark-text fs-4 text-muted"></i>
                                            <div>
                                                <div class="fw-semibold small">{{ $attachment->file_name }}</div>
                                                <div class="text-muted small">{{ $attachment->file_type }}</div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            {{ $attachment->uploaded_at ? \Carbon\Carbon::parse($attachment->uploaded_at)->format('d M Y') : '' }}
                                        </small>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('issue-attachments.download', [$issue->issue_id, $attachment->attachment_id]) }}"
                                               class="btn btn-outline-secondary btn-sm">
                                                <i class="bi bi-download"></i>
                                            </a>
                                            <form action="{{ route('issue-attachments.destroy', [$issue->issue_id, $attachment->attachment_id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm"
                                                        onclick="return confirm('Delete this attachment?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-muted small mt-3">No attachments yet.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
