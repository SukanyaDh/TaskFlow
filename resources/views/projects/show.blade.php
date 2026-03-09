@extends('layouts.app')
@section('title', $project->name)

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item active">{{ $project->name }}</li>
</ol>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center"
             style="width:52px;height:52px;background:{{ $project->color }}20">
            <i class="bi bi-folder-fill fs-4" style="color:{{ $project->color }}"></i>
        </div>
        <div>
            <h4 class="fw-bold mb-1">{{ $project->name }}</h4>
            <div class="d-flex gap-2">
                <span class="badge bg-{{ $project->status_badge }} bg-opacity-10 text-{{ $project->status_badge }}">
                    {{ ucfirst(str_replace('_',' ',$project->status)) }}
                </span>
                <span class="badge bg-{{ $project->priority_badge }} bg-opacity-10 text-{{ $project->priority_badge }}">
                    {{ ucfirst($project->priority) }} Priority
                </span>
                <span class="text-muted" style="font-size:.85rem">{{ $project->progress }}% complete</span>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Task
        </a>
        @can('update', $project)
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        @endcan
    </div>
</div>

{{-- Tabs --}}
<ul class="nav nav-tabs mb-4" id="projectTabs">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#board">
            <i class="bi bi-kanban me-1"></i>Board
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#members-tab">
            <i class="bi bi-people me-1"></i>Members ({{ $project->members->count() }})
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#files-tab">
            <i class="bi bi-paperclip me-1"></i>Files ({{ $project->files->count() }})
        </a>
    </li>
</ul>

<div class="tab-content">
    {{-- Kanban Board --}}
    <div class="tab-pane fade show active" id="board">
        <div class="row g-3">
            @foreach(['todo' => 'To Do', 'in_progress' => 'In Progress', 'in_review' => 'In Review', 'done' => 'Done'] as $statusKey => $statusLabel)
            @php $statusTasks = $tasks[$statusKey] ?? collect(); @endphp
            <div class="col-md-6 col-xl-3">
                <div class="kanban-col">
                    <div class="kanban-header d-flex justify-content-between align-items-center">
                        <span>{{ $statusLabel }}</span>
                        <span class="badge bg-secondary">{{ $statusTasks->count() }}</span>
                    </div>
                    <div class="p-2" id="column-{{ $statusKey }}">
                        @forelse($statusTasks as $task)
                        <div class="task-card {{ $task->is_overdue ? 'overdue' : '' }}" onclick="location.href='{{ route('tasks.show', $task) }}'">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <small class="text-muted text-truncate pe-2">{{ $task->title }}</small>
                                <span class="badge bg-{{ $task->priority_badge }} bg-opacity-10 text-{{ $task->priority_badge }}" style="font-size:.65rem;flex-shrink:0">
                                    {{ ucfirst($task->priority) }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div class="d-flex gap-1">
                                    @if($task->comments->count())
                                    <small class="text-muted"><i class="bi bi-chat"></i> {{ $task->comments->count() }}</small>
                                    @endif
                                    @if($task->files->count())
                                    <small class="text-muted"><i class="bi bi-paperclip"></i> {{ $task->files->count() }}</small>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    @if($task->due_date)
                                    <small class="{{ $task->is_overdue ? 'text-danger' : 'text-muted' }}" style="font-size:.7rem">
                                        <i class="bi bi-calendar3"></i> {{ $task->due_date->format('M j') }}
                                    </small>
                                    @endif
                                    @if($task->assignee)
                                    <img src="{{ $task->assignee->avatar_url }}" class="avatar-sm rounded-circle ms-1" title="{{ $task->assignee->name }}">
                                    @endif
                                </div>
                            </div>
                            @if($task->tags->count())
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @foreach($task->tags as $tag)
                                <span class="badge" style="background:{{ $tag->color }}20;color:{{ $tag->color }};font-size:.65rem">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @empty
                        <div class="text-center py-3 text-muted" style="font-size:.8rem">
                            <i class="bi bi-inbox d-block mb-1"></i>No tasks
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Members Tab --}}
    <div class="tab-pane fade" id="members-tab">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Project Members</span>
            </div>
            <div class="card-body">
                @can('update', $project)
                <form action="{{ route('projects.members.add', $project) }}" method="POST" class="row g-2 mb-4">
                    @csrf
                    <div class="col-md-5">
                        <select name="user_id" class="form-select form-select-sm" required>
                            <option value="">Select user to add...</option>
                            @foreach(\App\Models\User::where('is_active',true)->get() as $u)
                            @if(!$project->members->contains($u))
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="role" class="form-select form-select-sm">
                            <option value="member">Member</option>
                            <option value="manager">Manager</option>
                            <option value="viewer">Viewer</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary btn-sm">Add Member</button>
                    </div>
                </form>
                @endcan

                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr><th>Member</th><th>Role</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            @foreach($project->members as $member)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $member->avatar_url }}" class="avatar rounded-circle" alt="">
                                        <div>
                                            <div class="fw-semibold">{{ $member->name }}</div>
                                            <small class="text-muted">{{ $member->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ ucfirst($member->pivot->role) }}</span>
                                    @if($member->id === $project->owner_id)
                                    <span class="badge bg-warning text-dark ms-1">Owner</span>
                                    @endif
                                </td>
                                <td>
                                    @can('update', $project)
                                    @if($member->id !== $project->owner_id)
                                    <form action="{{ route('projects.members.remove', [$project, $member]) }}" method="POST"
                                          onsubmit="return confirm('Remove member?')" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                    @endif
                                    @endcan
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Files Tab --}}
    <div class="tab-pane fade" id="files-tab">
        <div class="card">
            <div class="card-header">Project Files</div>
            <div class="card-body">
                <form action="{{ route('projects.files.upload', $project) }}" method="POST" enctype="multipart/form-data" class="mb-4">
                    @csrf
                    <div class="d-flex gap-2">
                        <input type="file" name="file" class="form-control form-control-sm" required
                               accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.xls,.xlsx,.zip,.txt">
                        <button class="btn btn-primary btn-sm text-nowrap">
                            <i class="bi bi-upload me-1"></i>Upload
                        </button>
                    </div>
                    <small class="text-muted">Max 10MB. Allowed: images, PDF, Office docs, ZIP, TXT</small>
                </form>

                @forelse($project->files as $file)
                <div class="d-flex align-items-center justify-content-between p-2 border rounded mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark fs-4 text-primary"></i>
                        <div>
                            <div class="fw-semibold" style="font-size:.875rem">{{ $file->original_name }}</div>
                            <small class="text-muted">{{ $file->formatted_size }} · {{ $file->uploader->name }} · {{ $file->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ $file->url }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-download"></i>
                        </a>
                        @can('update', $project)
                        <form action="{{ route('projects.files.delete', [$project, $file]) }}" method="POST"
                              onsubmit="return confirm('Delete file?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endcan
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-3">No files uploaded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
