<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Bug Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo d-flex align-items-center">
            <i class="bi bi-bug-fill text-primary fs-3 me-2"></i>
            <span class="fw-bold fs-5">Bug Tracker</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-link"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
            <a href="{{ route('projects') }}" class="sidebar-link"><i class="bi bi-folder"></i><span>Projects</span></a>
            <a href="{{ route('issues') }}" class="sidebar-link"><i class="bi bi-bug"></i><span>Issues</span></a>
            <a href="{{ route('my-tasks') }}" class="sidebar-link"><i class="bi bi-check-square"></i><span>My Tasks</span></a>
            <a href="{{ route('reports') }}" class="sidebar-link"><i class="bi bi-bar-chart"></i><span>Reports</span></a>
            <a href="{{ route('users') }}" class="sidebar-link active"><i class="bi bi-people"></i><span>Users</span></a>
            <a href="{{ route('settings') }}" class="sidebar-link"><i class="bi bi-gear"></i><span>Settings</span></a>
        </nav>
    </div>
    <nav class="top-navbar d-flex align-items-center px-4" id="topNavbar">
        <button class="btn btn-light me-3" id="sidebarToggle"><i class="bi bi-list fs-5"></i></button>
        <div class="ms-auto d-flex align-items-center gap-3">
            <button class="btn btn-light position-relative"><i class="bi bi-bell fs-5"></i><span class="notification-badge"></span></button>
            <div class="d-flex align-items-center gap-2 border-start ps-3">
                <div class="avatar">JD</div>
                <a href="login.html" class="btn btn-light"><i class="bi bi-box-arrow-right"></i></a>
            </div>
        </div>
    </nav>
    <main class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">User Management</h1>
                    <p class="text-muted mb-0">Manage team members and permissions</p>
                </div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">
                    <i class="bi bi-plus-lg me-2"></i>Add User
                </button>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>NAME</th>
                                <th>EMAIL</th>
                                <th>ROLE</th>
                                <th>STATUS</th>
                                <th>JOIN DATE</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-sm">JD</div>
                                        <span class="fw-medium">John Doe</span>
                                    </div>
                                </td>
                                <td><small>john.doe@company.com</small></td>
                                <td><span class="badge bg-primary">Developer</span></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td><small>Mar 15, 2025</small></td>
                                <td>
                                    <button class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-sm">AJ</div>
                                        <span class="fw-medium">Alice Johnson</span>
                                    </div>
                                </td>
                                <td><small>alice.johnson@company.com</small></td>
                                <td><span class="badge bg-primary">Developer</span></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td><small>Feb 10, 2025</small></td>
                                <td>
                                    <button class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-sm">BS</div>
                                        <span class="fw-medium">Bob Smith</span>
                                    </div>
                                </td>
                                <td><small>bob.smith@company.com</small></td>
                                <td><span class="badge bg-warning text-dark">Admin</span></td>
                                <td><span class="badge bg-success">Active</span></td>
                                <td><small>Nov 20, 2024</small></td>
                                <td>
                                    <button class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" placeholder="John Doe">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" placeholder="john.doe@company.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select class="form-select">
                                <option>Developer</option>
                                <option>Tester</option>
                                <option>Manager</option>
                                <option>Admin</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select">
                                <option>Active</option>
                                <option>Inactive</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary">Create User</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
