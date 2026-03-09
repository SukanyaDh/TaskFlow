@extends('layouts.app')
@section('title', $task->title)

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item"><a href="{{ route('projects.show', $task->project) }}">{{ $task->project->name }}</a></li>
    <li class="breadcrumb-item active">Task</li>
</ol>
@endsection

@section('content')
<div class="row g-4">
    {{-- Main --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="fw-bold mb-0">{{ $task->title }}</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                              onsubmit="return confirm('Delete task?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>

                {{-- Status selector --}}
                <div class="d-flex gap-2 mb-3 flex-wrap">
                    @foreach($statuses as $s)
                    <form action="{{ route('tasks.status', $task) }}" method="POST" class="d-inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $s }}">
                        <button type="submit"
                                class="btn btn-sm {{ $task->status === $s ? 'btn-primary' : 'btn-outline-secondary' }}">
                            {{ ucfirst(str_replace('_',' ',$s)) }}
                        </button>
                    </form>
                    @endforeach
                </div>

                @if($task->description)
                <div class="bg-light rounded p-3 mb-3">
                    <p class="mb-0" style="white-space:pre-wrap">{{ $task->description }}</p>
                </div>
                @endif

                @if($task->tags->count())
                <div class="d-flex flex-wrap gap-1 mb-3">
                    @foreach($task->tags as $tag)
                    <span class="badge" style="background:{{ $tag->color }}20;color:{{ $tag->color }}">{{ $tag->name }}</span>
                    @endforeach
                </div>
                @endif

                {{-- Subtasks --}}
                @if($task->subtasks->count())
                <h6 class="fw-semibold mt-4">Subtasks</h6>
                @foreach($task->subtasks as $sub)
                <div class="d-flex align-items-center gap-2 p-2 border rounded mb-1">
                    <i class="bi bi-circle{{ $sub->status === 'done' ? '-fill text-success' : ' text-muted' }}"></i>
                    <a href="{{ route('tasks.show', $sub) }}" class="text-decoration-none text-dark">{{ $sub->title }}</a>
                    @if($sub->assignee)
                    <img src="{{ $sub->assignee->avatar_url }}" class="avatar-sm rounded-circle ms-auto" title="{{ $sub->assignee->name }}">
                    @endif
                </div>
                @endforeach
                @endif
            </div>
        </div>

        {{-- Comments --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-chat me-2"></i>Comments ({{ $task->comments->count() }})</div>
            <div class="card-body">
                @forelse($task->comments as $comment)
                <div class="d-flex gap-3 mb-3">
                    <img src="{{ $comment->user->avatar_url }}" class="avatar rounded-circle flex-shrink-0" alt="">
                    <div class="flex-fill">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold">{{ $comment->user->name }}</span>
                            <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1 mt-1" style="font-size:.9rem;white-space:pre-wrap">{{ $comment->body }}</p>
                        @if($comment->user_id === auth()->id() || auth()->user()->hasRole('admin'))
                        <form action="{{ route('tasks.comments.destroy', [$task, $comment]) }}" method="POST"
                              onsubmit="return confirm('Delete comment?')" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm text-danger p-0" style="font-size:.75rem">Delete</button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-2">No comments yet.</p>
                @endforelse

                <form action="{{ route('tasks.comments.store', $task) }}" method="POST" class="mt-3">
                    @csrf
                    <div class="d-flex gap-2">
                        <img src="{{ auth()->user()->avatar_url }}" class="avatar rounded-circle flex-shrink-0" alt="">
                        <div class="flex-fill">
                            <textarea name="body" class="form-control" rows="2" placeholder="Add a comment..." required></textarea>
                            <button class="btn btn-primary btn-sm mt-2">Post Comment</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Attachments --}}
        <div class="card">
            <div class="card-header"><i class="bi bi-paperclip me-2"></i>Attachments ({{ $task->files->count() }})</div>
            <div class="card-body">
                <form action="{{ route('tasks.files.upload', $task) }}" method="POST" enctype="multipart/form-data" class="mb-3">
                    @csrf
                    <div class="d-flex gap-2">
                        <input type="file" name="file" class="form-control form-control-sm" required
                               accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.zip,.txt">
                        <button class="btn btn-outline-primary btn-sm text-nowrap">Attach File</button>
                    </div>
                </form>

                @forelse($task->files as $file)
                <div class="d-flex align-items-center justify-content-between p-2 border rounded mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-file-earmark text-primary"></i>
                        <div>
                            <div style="font-size:.875rem">{{ $file->original_name }}</div>
                            <small class="text-muted">{{ $file->uploader->name }} · {{ $file->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ $file->url }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i></a>
                        <form action="{{ route('tasks.files.delete', [$task, $file]) }}" method="POST" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-2">No attachments.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header fw-semibold">Details</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted fw-semibold" style="width:45%">Status</td>
                        <td><span class="badge bg-{{ $task->status_badge }} bg-opacity-10 text-{{ $task->status_badge }}">
                            {{ ucfirst(str_replace('_',' ',$task->status)) }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Priority</td>
                        <td><span class="badge bg-{{ $task->priority_badge }} bg-opacity-10 text-{{ $task->priority_badge }}">
                            {{ ucfirst($task->priority) }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Project</td>
                        <td><a href="{{ route('projects.show', $task->project) }}">{{ $task->project->name }}</a></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Assignee</td>
                        <td>
                            @if($task->assignee)
                            <div class="d-flex align-items-center gap-1">
                                <img src="{{ $task->assignee->avatar_url }}" class="avatar-sm rounded-circle" alt="">
                                {{ $task->assignee->name }}
                            </div>
                            @else
                            <span class="text-muted">Unassigned</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Created by</td>
                        <td>{{ $task->creator->name }}</td>
                    </tr>
                    @if($task->due_date)
                    <tr>
                        <td class="text-muted fw-semibold">Due Date</td>
                        <td class="{{ $task->is_overdue ? 'text-danger fw-semibold' : '' }}">
                            {{ $task->due_date->format('M j, Y') }}
                            @if($task->is_overdue) <span class="badge bg-danger ms-1">Overdue</span> @endif
                        </td>
                    </tr>
                    @endif
                    @if($task->estimated_hours)
                    <tr>
                        <td class="text-muted fw-semibold">Estimated</td>
                        <td>{{ $task->estimated_hours }}h</td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-semibold">Logged</td>
                        <td>{{ $task->logged_hours }}h</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="text-muted fw-semibold">Created</td>
                        <td>{{ $task->created_at->format('M j, Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
