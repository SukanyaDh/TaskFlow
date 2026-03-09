@extends('layouts.app')
@section('title', 'My Tasks')

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Tasks</li>
</ol>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Tasks</h4>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Task
    </a>
</div>

<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search tasks..." value="{{ request('search') }}">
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
                    <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="checkbox" name="assigned" value="1" id="myTasks"
                           {{ request('assigned') ? 'checked' : '' }}>
                    <label class="form-check-label small" for="myTasks">My Tasks</label>
                </div>
                <div class="form-check form-check-inline mb-0">
                    <input class="form-check-input" type="checkbox" name="overdue" value="1" id="overdue"
                           {{ request('overdue') ? 'checked' : '' }}>
                    <label class="form-check-label small text-danger" for="overdue">Overdue</label>
                </div>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Task</th>
                        <th>Project</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Assignee</th>
                        <th>Due Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                    <tr class="{{ $task->is_overdue ? 'table-danger' : '' }}">
                        <td>
                            <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none text-dark fw-semibold">
                                {{ $task->title }}
                            </a>
                            @if($task->tags->count())
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                @foreach($task->tags as $tag)
                                <span class="badge" style="background:{{ $tag->color }}20;color:{{ $tag->color }};font-size:.65rem">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('projects.show', $task->project) }}" class="text-decoration-none text-muted">
                                {{ $task->project->name }}
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-{{ $task->status_badge }} bg-opacity-10 text-{{ $task->status_badge }}">
                                {{ ucfirst(str_replace('_',' ',$task->status)) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $task->priority_badge }} bg-opacity-10 text-{{ $task->priority_badge }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </td>
                        <td>
                            @if($task->assignee)
                            <div class="d-flex align-items-center gap-1">
                                <img src="{{ $task->assignee->avatar_url }}" class="avatar-sm rounded-circle" alt="">
                                <span style="font-size:.85rem">{{ $task->assignee->name }}</span>
                            </div>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($task->due_date)
                            <span class="{{ $task->is_overdue ? 'text-danger fw-semibold' : 'text-muted' }}" style="font-size:.85rem">
                                {{ $task->due_date->format('M j, Y') }}
                            </span>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('tasks.show', $task) }}">View</a></li>
                                    <li><a class="dropdown-item" href="{{ route('tasks.edit', $task) }}">Edit</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                              onsubmit="return confirm('Delete?')">
                                            @csrf @method('DELETE')
                                            <button class="dropdown-item text-danger">Delete</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-4 d-block mb-2"></i>
                            No tasks found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tasks->hasPages())
    <div class="card-footer">{{ $tasks->links() }}</div>
    @endif
</div>
@endsection
