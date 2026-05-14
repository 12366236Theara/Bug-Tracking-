@extends('layouts.app')
@section('title', 'Issue Detail - Bug Tracker')

@section('content')

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <div class="container-fluid">
            <!-- Back Button -->
            <a href="issues.html" class="text-decoration-none text-muted mb-3 d-inline-block">
                <i class="bi bi-arrow-left me-2"></i>Back to Issues
            </a>

            <!-- Issue Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="mb-2">
                                <span class="badge bg-primary me-2">#234</span>
                                <span class="badge badge-status-open">Open</span>
                                <span class="badge badge-priority-critical ms-1">Critical</span>
                                <span class="badge bg-secondary ms-1">Blocker</span>
                            </div>
                            <h1 class="h4 mb-0">Login page not responding on mobile devices</h1>
                        </div>
                        <button class="btn btn-primary">Edit Issue</button>
                    </div>

                    <div class="row g-3 pt-3 border-top">
                        <div class="col-md-3">
                            <p class="text-muted small mb-1">Project</p>
                            <p class="mb-0 fw-medium">Web Portal</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-muted small mb-1">Assigned To</p>
                            <p class="mb-0 d-flex align-items-center gap-2">
                                <div class="avatar avatar-sm">JD</div>
                                <span class="fw-medium">John Doe</span>
                            </p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-muted small mb-1">Created Date</p>
                            <p class="mb-0 fw-medium">Apr 20, 2026</p>
                        </div>
                        <div class="col-md-3">
                            <p class="text-muted small mb-1">Due Date</p>
                            <p class="mb-0 fw-medium">May 1, 2026</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#details">Details</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#comments">Comments</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#activity">Activity</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#attachments">Attachments</button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Details Tab -->
                        <div class="tab-pane fade show active" id="details">
                            <div class="mb-4">
                                <h6 class="fw-semibold mb-2">Description</h6>
                                <p class="text-muted">Users are reporting that the login page becomes unresponsive when accessed from mobile devices, specifically on iOS Safari and Chrome for Android.</p>
                            </div>
                            <div class="mb-4">
                                <h6 class="fw-semibold mb-2">Steps to Reproduce</h6>
                                <ol class="text-muted">
                                    <li>Open the application on a mobile device</li>
                                    <li>Navigate to the login page</li>
                                    <li>Try to enter credentials in the input fields</li>
                                    <li>The page freezes and becomes unresponsive</li>
                                </ol>
                            </div>
                            <div class="mb-4">
                                <h6 class="fw-semibold mb-2">Expected Result</h6>
                                <p class="text-muted">Login page should be fully responsive and allow users to enter credentials smoothly on mobile devices.</p>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-2">Actual Result</h6>
                                <p class="text-muted">Login page freezes after attempting to interact with input fields. Users cannot complete login process.</p>
                            </div>
                        </div>

                        <!-- Comments Tab -->
                        <div class="tab-pane fade" id="comments">
                            <div class="mb-4">
                                <div class="d-flex gap-3 mb-3">
                                    <div class="avatar">BS</div>
                                    <div class="flex-grow-1">
                                        <div class="bg-light rounded p-3">
                                            <div class="d-flex justify-content-between mb-2">
                                                <strong>Bob Smith</strong>
                                                <small class="text-muted">Apr 21, 2026 10:30 AM</small>
                                            </div>
                                            <p class="mb-0">I've reproduced this issue on iPhone 14 Pro with iOS 17.2. The page freezes consistently after tapping the email input field.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="border-top pt-3">
                                <h6 class="fw-semibold mb-3">Add Comment</h6>
                                <textarea class="form-control mb-3" rows="3" placeholder="Write your comment..."></textarea>
                                <button class="btn btn-primary">
                                    <i class="bi bi-send me-2"></i>Post Comment
                                </button>
                            </div>
                        </div>

                        <!-- Activity Tab -->
                        <div class="tab-pane fade" id="activity">
                            <div class="timeline-item">
                                <div class="timeline-icon">
                                    <i class="bi bi-clock text-primary"></i>
                                </div>
                                <div>
                                    <div class="d-flex gap-2 mb-1">
                                        <strong>Created</strong>
                                        <small class="text-muted">• Apr 20, 2026 03:25 PM</small>
                                    </div>
                                    <p class="text-muted mb-1">Issue reported</p>
                                    <small class="text-muted">by Alice Johnson</small>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon">
                                    <i class="bi bi-clock text-primary"></i>
                                </div>
                                <div>
                                    <div class="d-flex gap-2 mb-1">
                                        <strong>Assigned</strong>
                                        <small class="text-muted">• Apr 20, 2026 03:26 PM</small>
                                    </div>
                                    <p class="text-muted mb-1">Assigned to John Doe</p>
                                    <small class="text-muted">by System</small>
                                </div>
                            </div>
                        </div>

                        <!-- Attachments Tab -->
                        <div class="tab-pane fade" id="attachments">
                            <div class="list-group">
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="bg-primary bg-opacity-10 p-2 rounded">
                                            <i class="bi bi-file-earmark text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium">screenshot-ios-error.png</div>
                                            <small class="text-muted">2.4 MB • Uploaded Apr 20, 2026</small>
                                        </div>
                                    </div>
                                    <button class="btn btn-sm btn-light">
                                        <i class="bi bi-download"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="upload-area mt-3">
                                <i class="bi bi-cloud-upload fs-1 text-muted mb-2"></i>
                                <p class="mb-0">Click to upload or drag and drop files here</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection