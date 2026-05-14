@extends('layouts.app')

@section('title', 'Edit Comment')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-chat-dots me-2"></i>Edit Comment</h1>
    <a href="{{ route('issues.show', $issue->issue_id) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back to Issue
    </a>
</div>

<div class="card shadow-sm" style="max-width:600px;">
    <div class="card-body">
        <p class="text-muted small mb-3">Issue: <strong>{{ $issue->issue_title }}</strong></p>
        <form action="{{ route('issue-comments.update', [$issue->issue_id, $comment->comment_id]) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Comment <span class="text-danger">*</span></label>
                <textarea name="comment_text" rows="5"
                    class="form-control @error('comment_text') is-invalid @enderror">{{ old('comment_text', $comment->comment_text) }}</textarea>
                @error('comment_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update Comment</button>
            <a href="{{ route('issues.show', $issue->issue_id) }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
