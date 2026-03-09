<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TaskFlow') — TaskFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #4F46E5;
        }
        body { background: #F8FAFC; font-family: 'Segoe UI', system-ui, sans-serif; }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-width); height: 100vh;
            background: #1E1B4B; color: #C7D2FE;
            display: flex; flex-direction: column;
            z-index: 1000; overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.5rem;
            font-size: 1.4rem; font-weight: 700;
            color: #fff; border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-brand span { color: #818CF8; }
        .sidebar-nav { padding: 1rem 0; flex: 1; }
        .nav-section { padding: .5rem 1rem .25rem; font-size: .7rem;
            text-transform: uppercase; letter-spacing: .1em; color: #6366F1; font-weight: 600; }
        .sidebar-link {
            display: flex; align-items: center; gap: .75rem;
            padding: .6rem 1.5rem; color: #C7D2FE;
            text-decoration: none; font-size: .9rem; border-radius: 0;
            transition: background .2s, color .2s;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(99,102,241,.2); color: #fff;
        }
        .sidebar-link i { width: 1.2rem; text-align: center; font-size: 1rem; }
        .sidebar-link .badge { margin-left: auto; }

        /* Main content */
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar {
            background: #fff; border-bottom: 1px solid #E2E8F0;
            padding: .75rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .page-content { padding: 1.5rem; }

        /* Cards */
        .card { border: 1px solid #E2E8F0; border-radius: .75rem; box-shadow: 0 1px 3px rgba(0,0,0,.04); }
        .card-header { background: #fff; border-bottom: 1px solid #E2E8F0; font-weight: 600; }

        /* Stat cards */
        .stat-card { border-radius: .75rem; padding: 1.25rem; color: #fff; }

        /* Kanban */
        .kanban-col { background: #F1F5F9; border-radius: .75rem; min-height: 300px; }
        .kanban-header { padding: .75rem 1rem; font-weight: 600; font-size: .85rem; text-transform: uppercase; letter-spacing: .05em; }
        .task-card {
            background: #fff; border-radius: .5rem; padding: .75rem;
            margin-bottom: .5rem; cursor: pointer;
            border: 1px solid #E2E8F0; transition: box-shadow .2s;
        }
        .task-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.08); }
        .task-card.overdue { border-left: 3px solid #EF4444; }

        /* Progress */
        .progress { height: 6px; border-radius: 3px; }

        /* Avatar */
        .avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
        .avatar-sm { width: 24px; height: 24px; }

        /* Util */
        .text-muted-sm { font-size: .8rem; color: #94A3B8; }
        .priority-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<aside class="sidebar">
    <div class="sidebar-brand">Task<span>Flow</span></div>
    <nav class="sidebar-nav">
        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <div class="nav-section">Work</div>
        <a href="{{ route('projects.index') }}" class="sidebar-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
            <i class="bi bi-folder2-open"></i> Projects
        </a>
        <a href="{{ route('tasks.index') }}" class="sidebar-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
            <i class="bi bi-check2-square"></i> My Tasks
        </a>
        <a href="{{ route('tasks.index', ['assigned' => 1, 'overdue' => 1]) }}" class="sidebar-link">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i> Overdue
        </a>

        @role('admin')
        <div class="nav-section">Admin</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Admin Panel
        </a>
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Users
        </a>
        <a href="{{ route('admin.projects.index') }}" class="sidebar-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
            <i class="bi bi-briefcase-fill"></i> All Projects
        </a>
        @endrole
    </nav>

    {{-- User info at bottom --}}
    <div class="p-3 border-top border-secondary">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ auth()->user()->avatar_url }}" class="avatar" alt="avatar">
            <div class="overflow-hidden">
                <div class="text-white fw-semibold text-truncate" style="font-size:.85rem">{{ auth()->user()->name }}</div>
                <div style="font-size:.75rem; color:#94A3B8">{{ auth()->user()->getRoleNames()->first() }}</div>
            </div>
        </div>
    </div>
</aside>

{{-- Main --}}
<div class="main-content">
    <div class="topbar">
        <div>
            <nav aria-label="breadcrumb">
                @yield('breadcrumb')
            </nav>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> New Task
            </a>
            <div class="dropdown">
                <button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="{{ auth()->user()->avatar_url }}" class="avatar-sm me-1" alt="">
                    {{ auth()->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error') || $errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') ?? $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
