@extends('layouts.app')
@section('title', 'Projects')

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Projects</li>
</ol>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Projects</h4>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Project
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search projects..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    @foreach($statuses as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="priority" class="form-select form-select-sm">
                    <option value="">All Priority</option>
                    @foreach($priorities as $p)
                    <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>
                        {{ ucfirst($p) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

{{-- Project Grid --}}
@if($projects->isEmpty())
<div class="text-center py-5">
    <i class="bi bi-folder2 display-1 text-muted"></i>
    <h5 class="mt-3 text-muted">No projects found</h5>
    <a href="{{ route('projects.create') }}" class="btn btn-primary mt-2">Create your first project</a>
</div>
@else
<div class="row g-4 mb-4">
    @foreach($projects as $project)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-2 d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:{{ $project->color }}20">
                            <i class="bi bi-folder-fill fs-5" style="color:{{ $project->color }}"></i>
                        </div>
                        <div>
                            <a href="{{ route('projects.show', $project) }}" class="text-decoration-none">
                                <h6 class="mb-0 fw-bold text-dark">{{ $project->name }}</h6>
                            </a>
                            <small class="text-muted">by {{ $project->owner->name }}</small>
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('projects.show', $project) }}">
                                <i class="bi bi-eye me-2"></i>View</a></li>
                            @can('update', $project)
                            <li><a class="dropdown-item" href="{{ route('projects.edit', $project) }}">
                                <i class="bi bi-pencil me-2"></i>Edit</a></li>
                            @endcan
                            @can('delete', $project)
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                      onsubmit="return confirm('Delete this project?')">
                                    @csrf @method('DELETE')
                                    <button class="dropdown-item text-danger">
                                        <i class="bi bi-trash me-2"></i>Delete</button>
                                </form>
                            </li>
                            @endcan
                        </ul>
                    </div>
                </div>

                @if($project->description)
                <p class="text-muted mb-3" style="font-size:.85rem;line-height:1.4">
                    {{ Str::limit($project->description, 80) }}
                </p>
                @endif

                <div class="d-flex gap-2 mb-3">
                    <span class="badge bg-{{ $project->status_badge }} bg-opacity-10 text-{{ $project->status_badge }}">
                        {{ ucfirst(str_replace('_',' ',$project->status)) }}
                    </span>
                    <span class="badge bg-{{ $project->priority_badge }} bg-opacity-10 text-{{ $project->priority_badge }}">
                        {{ ucfirst($project->priority) }}
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-1">
                    <small class="text-muted">Progress</small>
                    <small class="fw-semibold">{{ $project->progress }}%</small>
                </div>
                <div class="progress mb-3">
                    <div class="progress-bar" role="progressbar"
                         style="width:{{ $project->progress }}%;background:{{ $project->color }}"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex" style="margin-left:-5px">
                        @foreach($project->members->take(4) as $member)
                        <img src="{{ $member->avatar_url }}" class="avatar-sm rounded-circle border border-white"
                             title="{{ $member->name }}" style="margin-left:-5px">
                        @endforeach
                        @if($project->members->count() > 4)
                        <span class="avatar-sm rounded-circle bg-secondary d-flex align-items-center justify-content-center border border-white text-white"
                              style="font-size:.6rem;margin-left:-5px">+{{ $project->members->count() - 4 }}</span>
                        @endif
                    </div>
                    <div class="text-muted" style="font-size:.8rem">
                        <i class="bi bi-check2-square"></i> {{ $project->tasks_count }}
                        @if($project->due_date)
                        · <i class="bi bi-calendar3"></i> {{ $project->due_date->format('M j') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{ $projects->links() }}
@endif
@endsection
