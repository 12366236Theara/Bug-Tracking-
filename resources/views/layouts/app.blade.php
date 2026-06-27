@php
    $currentUser = Auth::check() ? Auth::user()->load('role') : null;
    $currentRoleName = optional($currentUser->role)->role_name ?? 'User';
    $isAdmin = str_contains(strtolower($currentRoleName), 'admin');
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bug Tracker')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">    
       
 @stack('styles')
</head>
<body>
    <!-- Sidebar -->
     <div class="sidebar" id="sidebar">
        <div class="sidebar-logo d-flex align-items-center">
            <i class="bi bi-bug-fill text-primary fs-3 me-2"></i>
            <span class="fw-bold fs-5">Bug Tracker</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('projects.index') }}" class="sidebar-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                <i class="bi bi-folder"></i>
                <span>Projects</span>
            </a>
            <a href="{{ route('issues.index') }}" class="sidebar-link {{ request()->routeIs('issues.*') ? 'active' : '' }}">
                <i class="bi bi-bug"></i>
                <span>Issues</span>
            </a>
            <a href="{{ route('my-tasks.index') }}" class="sidebar-link {{ request()->routeIs('my-tasks.*') ? 'active' : '' }}">
                <i class="bi bi-check-square"></i>
                <span>My Tasks</span>
            </a>
            <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart"></i>
                <span>Reports</span>
            </a>
            @if($isAdmin)
            <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
            @endif
            <a href="{{ route('notifications.index') }}" class="sidebar-link {{ request()->routeIs('notifications.index') ? 'active' : '' }}">
                <i class="bi bi-bell"></i>
                <span>Notifications</span>
            </a>
            @if($isAdmin)
            <a href="{{ route('admin.notifications.index') }}" class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                <i class="bi bi-send-fill"></i>
                <span>Send Notification</span>
            </a>
            @endif
        </nav>
    </div>

    <!-- Top Navbar -->
    <nav class="top-navbar d-flex align-items-center px-4" id="topNavbar">
        <button class="btn btn-light me-3" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="input-group" style="max-width: 400px;">
            <span class="input-group-text bg-white">
                <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" class="form-control" placeholder="Search...">
        </div>
        <div class="ms-auto d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2 border-start ps-3">
                <div class="text-end d-none d-md-block">
                    <p class="mb-0 small fw-medium">{{ $currentUser->full_name ?? 'Guest' }}</p>
                    <p class="mb-0 small text-muted">{{ $currentRoleName }}</p>
                </div>
                <div class="avatar">{{ substr($currentUser->full_name ?? 'G', 0, 1) }}</div>
               <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content" id="mainContent">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
