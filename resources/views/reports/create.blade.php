@extends('layouts.app')

@section('title', 'Generate Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0"><i class="bi bi-bar-chart me-2"></i>Generate Report</h1>
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<div class="card shadow-sm" style="max-width:600px;">
    <div class="card-body">
        <form action="{{ route('reports.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Report Type <span class="text-danger">*</span></label>
                <select name="report_type" class="form-select @error('report_type') is-invalid @enderror">
                    <option value="">— Select Type —</option>
                    <option value="Bug Summary" {{ old('report_type') === 'Bug Summary' ? 'selected' : '' }}>Bug Summary</option>
                    <option value="Project Status" {{ old('report_type') === 'Project Status' ? 'selected' : '' }}>Project Status</option>
                    <option value="User Activity" {{ old('report_type') === 'User Activity' ? 'selected' : '' }}>User Activity</option>
                    <option value="Priority Breakdown" {{ old('report_type') === 'Priority Breakdown' ? 'selected' : '' }}>Priority Breakdown</option>
                </select>
                @error('report_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Report Date <span class="text-danger">*</span></label>
                <input type="date" name="report_date" class="form-control @error('report_date') is-invalid @enderror"
                       value="{{ old('report_date', date('Y-m-d')) }}">
                @error('report_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">File Path (optional)</label>
                <input type="text" name="file_path" class="form-control" value="{{ old('file_path') }}"
                       placeholder="e.g. reports/bug-summary-2026.pdf">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Generate
            </button>
        </form>
    </div>
</div>
@endsection
