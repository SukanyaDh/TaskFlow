@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('breadcrumb')
<ol class="breadcrumb mb-0">
    <li class="breadcrumb-item active">Admin Dashboard</li>
</ol>
@endsection

@section('content')
<div class="d-flex align-items-center mb-4">
    <h4 class="fw-bold mb-0 me-3">Admin Dashboard</h4>
    <span class="badge bg-danger">Admin</span>
</div>

<div class="row g-3 mb-4">
    @foreach([
        ['Total Users', $stats['total_users'], 'people-fill', '#4F46E5'],
        ['Active Users', $stats['active_users'], 'person-check-fill', '#10B981'],
        ['Total Projects', $stats['total_projects'], 'folder-fill', '#3B82F6'],
        ['Total Tasks', $stats['total_tasks'], 'check2-square', '#8B5CF6'],
        ['Completed Tasks', $stats['done_tasks'], 'check2-all', '#10B981'],
        ['Overdue Tasks', $stats['overdue_tasks'], 'exclamation-triangle-fill', '#EF4444'],
    ] as [$label, $value, $icon, $color])
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card text-center p-3">
            <i class="bi bi-{{ $icon }} fs-3 mb-1" style="color:{{ $color }}"></i>
            <div style="font-size:1.75rem;font-weight:800;color:{{ $color }}">{{ $value }}</div>
            <div class="text-muted" style="font-size:.75rem">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people me-2"></i>Recent Users</span>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Manage</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm align-middle mb-0">
                    <tbody>
                        @foreach($recentUsers as $user)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $user->avatar_url }}" class="avatar rounded-circle" alt="">
                                    <div>
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                        <small class="text-muted">{{ $user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @foreach($user->getRoleNames() as $role)
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $role }}</span>
                                @endforeach
                            </td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }} bg-opacity-10 
                                      {{ $user->is_active ? 'text-success' : 'text-danger' }}">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-folder me-2"></i>Recent Projects</span>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-secondary">Manage</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm align-middle mb-0">
                    <tbody>
                        @foreach($recentProjects as $project)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-2 d-flex align-items-center justify-content-center"
                                         style="width:32px;height:32px;background:{{ $project->color }}20;flex-shrink:0">
                                        <i class="bi bi-folder-fill" style="color:{{ $project->color }};font-size:.9rem"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold" style="font-size:.875rem">{{ $project->name }}</div>
                                        <small class="text-muted">{{ $project->owner->name }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $project->status_badge }} bg-opacity-10 text-{{ $project->status_badge }}"
                                      style="font-size:.7rem">
                                    {{ ucfirst(str_replace('_',' ',$project->status)) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
