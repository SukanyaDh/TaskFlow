@extends('layouts.app')
@section('title', 'All Projects')

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin</a></li>
    <li class="breadcrumb-item active">All Projects</li>
</ol>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">All Projects</h4>
</div>

<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" class="row g-2">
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
            <div class="col-auto">
                <button class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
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
                        <th>Project</th>
                        <th>Owner</th>
                        <th>Status</th>
                        <th>Members</th>
                        <th>Tasks</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-2 d-flex align-items-center justify-content-center"
                                     style="width:32px;height:32px;background:{{ $project->color }}20">
                                    <i class="bi bi-folder-fill" style="color:{{ $project->color }}"></i>
                                </div>
                                <a href="{{ route('projects.show', $project) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $project->name }}
                                </a>
                            </div>
                        </td>
                        <td>{{ $project->owner->name }}</td>
                        <td>
                            <span class="badge bg-{{ $project->status_badge }} bg-opacity-10 text-{{ $project->status_badge }}">
                                {{ ucfirst(str_replace('_',' ',$project->status)) }}
                            </span>
                        </td>
                        <td>{{ $project->members_count }}</td>
                        <td>{{ $project->tasks_count }}</td>
                        <td><small class="text-muted">{{ $project->created_at->format('M j, Y') }}</small></td>
                        <td>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                                  onsubmit="return confirm('Permanently delete this project and all its data?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No projects found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($projects->hasPages())
    <div class="card-footer">{{ $projects->links() }}</div>
    @endif
</div>
@endsection
