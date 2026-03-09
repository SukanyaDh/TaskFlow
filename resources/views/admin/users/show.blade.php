@extends('layouts.app')
@section('title', $user->name)

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
    <li class="breadcrumb-item active">{{ $user->name }}</li>
</ol>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <img src="{{ $user->avatar_url }}" class="rounded-circle mx-auto mb-3" style="width:80px;height:80px" alt="">
            <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
            <p class="text-muted mb-2">{{ $user->email }}</p>
            @foreach($user->getRoleNames() as $role)
            <span class="badge bg-primary bg-opacity-10 text-primary">{{ ucfirst($role) }}</span>
            @endforeach
            <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }} bg-opacity-10
                  {{ $user->is_active ? 'text-success' : 'text-danger' }} ms-1">
                {{ $user->is_active ? 'Active' : 'Inactive' }}
            </span>
            <div class="text-muted mt-3" style="font-size:.85rem">
                Joined {{ $user->created_at->format('M j, Y') }}
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="row g-3 mb-4">
            <div class="col-4 text-center">
                <div class="card p-3">
                    <div class="fs-3 fw-bold text-primary">{{ $user->ownedProjects->count() }}</div>
                    <div class="text-muted small">Owned Projects</div>
                </div>
            </div>
            <div class="col-4 text-center">
                <div class="card p-3">
                    <div class="fs-3 fw-bold text-success">{{ $user->tasks->count() }}</div>
                    <div class="text-muted small">Assigned Tasks</div>
                </div>
            </div>
            <div class="col-4 text-center">
                <div class="card p-3">
                    <div class="fs-3 fw-bold text-warning">{{ $user->tasks->where('status','done')->count() }}</div>
                    <div class="text-muted small">Done Tasks</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Owned Projects</div>
            <div class="card-body p-0">
                <table class="table table-sm align-middle mb-0">
                    <tbody>
                        @forelse($user->ownedProjects->take(10) as $project)
                        <tr>
                            <td class="ps-3">{{ $project->name }}</td>
                            <td><span class="badge bg-{{ $project->status_badge }} bg-opacity-10 text-{{ $project->status_badge }}">
                                {{ ucfirst(str_replace('_',' ',$project->status)) }}</span></td>
                            <td class="text-muted small">{{ $project->created_at->format('M j, Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">No projects</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
