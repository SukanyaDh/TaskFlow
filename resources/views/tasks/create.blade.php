@extends('layouts.app')
@section('title', isset($task) ? 'Edit Task' : 'New Task')

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item active">{{ isset($task) ? 'Edit Task' : 'New Task' }}</li>
</ol>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ isset($task) ? 'Edit Task' : 'Create New Task' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($task) ? route('tasks.update', $task) : route('tasks.store') }}" method="POST">
                    @csrf
                    @if(isset($task)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Project <span class="text-danger">*</span></label>
                            <select name="project_id" class="form-select @error('project_id') is-invalid @enderror"
                                    id="projectSelect" required>
                                <option value="">Select project...</option>
                                @foreach($projects as $proj)
                                <option value="{{ $proj->id }}"
                                    {{ old('project_id', $task->project_id ?? $selectedProject?->id) == $proj->id ? 'selected' : '' }}>
                                    {{ $proj->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Task Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $task->title ?? '') }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="4"
                                      placeholder="Task details...">{{ old('description', $task->description ?? '') }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                @foreach($statuses as $s)
                                <option value="{{ $s }}" {{ old('status', $task->status ?? 'todo') === $s ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_',' ',$s)) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Priority</label>
                            <select name="priority" class="form-select">
                                @foreach($priorities as $p)
                                <option value="{{ $p }}" {{ old('priority', $task->priority ?? 'medium') === $p ? 'selected' : '' }}>
                                    {{ ucfirst($p) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Assignee</label>
                            <select name="assigned_to" class="form-select">
                                <option value="">Unassigned</option>
                                @php $memberList = isset($task) ? $members : ($selectedProject?->members ?? collect()); @endphp
                                @foreach($memberList as $member)
                                <option value="{{ $member->id }}"
                                    {{ old('assigned_to', $task->assigned_to ?? '') == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Due Date</label>
                            <input type="date" name="due_date" class="form-control"
                                   value="{{ old('due_date', isset($task) ? $task->due_date?->format('Y-m-d') : '') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Estimated Hours</label>
                            <input type="number" name="estimated_hours" class="form-control" step="0.5" min="0"
                                   value="{{ old('estimated_hours', $task->estimated_hours ?? '') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Tags</label>
                            <select name="tags[]" class="form-select" multiple size="4">
                                @foreach($tags as $tag)
                                <option value="{{ $tag->id }}"
                                    {{ in_array($tag->id, old('tags', isset($task) ? $task->tags->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            {{ isset($task) ? 'Update Task' : 'Create Task' }}
                        </button>
                        <a href="{{ isset($task) ? route('tasks.show', $task) : route('tasks.index') }}"
                           class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
