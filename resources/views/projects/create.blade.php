@extends('layouts.app')
@section('title', isset($project) ? 'Edit Project' : 'New Project')

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>
    <li class="breadcrumb-item active">{{ isset($project) ? 'Edit' : 'New' }}</li>
</ol>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ isset($project) ? 'Edit Project' : 'Create New Project' }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($project) ? route('projects.update', $project) : route('projects.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($project)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Project Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $project->name ?? '') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Brief project description...">{{ old('description', $project->description ?? '') }}</textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select">
                                @foreach($statuses as $s)
                                <option value="{{ $s }}" {{ old('status', $project->status ?? 'planning') === $s ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_',' ',$s)) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Priority <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select">
                                @foreach($priorities as $p)
                                <option value="{{ $p }}" {{ old('priority', $project->priority ?? 'medium') === $p ? 'selected' : '' }}>
                                    {{ ucfirst($p) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Color</label>
                            <input type="color" name="color" class="form-control form-control-color w-100"
                                   value="{{ old('color', $project->color ?? '#4F46E5') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Start Date</label>
                            <input type="date" name="start_date" class="form-control"
                                   value="{{ old('start_date', isset($project) ? $project->start_date?->format('Y-m-d') : '') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Due Date</label>
                            <input type="date" name="due_date" class="form-control"
                                   value="{{ old('due_date', isset($project) ? $project->due_date?->format('Y-m-d') : '') }}">
                        </div>

                        @if(!isset($project))
                        <div class="col-12">
                            <label class="form-label fw-semibold">Add Members</label>
                            <select name="members[]" class="form-select" multiple size="4">
                                @foreach($users as $user)
                                @if($user->id !== auth()->id())
                                <option value="{{ $user->id }}" {{ in_array($user->id, old('members', [])) ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                                @endif
                                @endforeach
                            </select>
                            <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                        </div>
                        @endif
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            {{ isset($project) ? 'Update Project' : 'Create Project' }}
                        </button>
                        <a href="{{ isset($project) ? route('projects.show', $project) : route('projects.index') }}"
                           class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
