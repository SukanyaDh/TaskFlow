@extends('layouts.app')
@section('title', 'Dashboard')

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="mb-0 fw-bold">Welcome back, {{ auth()->user()->name }}! 👋</h4>
        <small class="text-muted">Here's what's happening with your projects</small>
    </div>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Project
    </a>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem;font-weight:800;color:#4F46E5">{{ $stats['total_projects'] }}</div>
            <div class="text-muted" style="font-size:.8rem">Total Projects</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem;font-weight:800;color:#10B981">{{ $stats['active_projects'] }}</div>
            <div class="text-muted" style="font-size:.8rem">Active Projects</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem;font-weight:800;color:#3B82F6">{{ $stats['my_tasks'] }}</div>
            <div class="text-muted" style="font-size:.8rem">Open Tasks</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem;font-weight:800;color:#EF4444">{{ $stats['overdue_tasks'] }}</div>
            <div class="text-muted" style="font-size:.8rem">Overdue</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem;font-weight:800;color:#8B5CF6">{{ $stats['completed_tasks'] }}</div>
            <div class="text-muted" style="font-size:.8rem">Completed</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Projects --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-folder2-open me-2"></i>Recent Projects</span>
                <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentProjects as $project)
                <a href="{{ route('projects.show', $project) }}" class="text-decoration-none">
                    <div class="d-flex align-items-center gap-3 p-3 border-bottom hover-bg">
                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                             style="width:40px;height:40px;background:{{ $project->color }}20;flex-shrink:0">
                            <i class="bi bi-folder-fill" style="color:{{ $project->color }}"></i>
                        </div>
                        <div class="flex-fill overflow-hidden">
                            <div class="fw-semibold text-dark text-truncate">{{ $project->name }}</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="badge bg-{{ $project->status_badge }} bg-opacity-10 text-{{ $project->status_badge }}"
                                      style="font-size:.7rem">{{ ucfirst(str_replace('_',' ',$project->status)) }}</span>
                                <small class="text-muted">{{ $project->tasks_count }} tasks</small>
                            </div>
                            <div class="progress mt-1" style="height:4px">
                                <div class="progress-bar" style="width:{{ $project->progress }}%;background:{{ $project->color }}"></div>
                            </div>
                        </div>
                        <div class="text-muted" style="font-size:.8rem;flex-shrink:0">{{ $project->progress }}%</div>
                    </div>
                </a>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-folder2 fs-2 d-block mb-2"></i>
                    No projects yet. <a href="{{ route('projects.create') }}">Create one!</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- My Tasks --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-check2-square me-2"></i>My Tasks</span>
                <a href="{{ route('tasks.index', ['assigned' => 1]) }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0" style="max-height:380px;overflow-y:auto">
                @forelse($myTasks as $task)
                <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none">
                    <div class="d-flex align-items-center gap-2 p-3 border-bottom {{ $task->is_overdue ? 'bg-danger bg-opacity-10' : '' }}">
                        <i class="bi bi-circle{{ $task->status === 'done' ? '-fill text-success' : ' text-muted' }}"></i>
                        <div class="flex-fill overflow-hidden">
                            <div class="text-dark text-truncate" style="font-size:.875rem">{{ $task->title }}</div>
                            <small class="text-muted">{{ $task->project->name }}</small>
                        </div>
                        @if($task->due_date)
                        <small class="{{ $task->is_overdue ? 'text-danger fw-semibold' : 'text-muted' }}" style="flex-shrink:0;font-size:.75rem">
                            {{ $task->due_date->format('M j') }}
                        </small>
                        @endif
                    </div>
                </a>
                @empty
                <div class="p-4 text-center text-muted">
                    <i class="bi bi-check2-all fs-2 d-block mb-2 text-success"></i>
                    All caught up!
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
