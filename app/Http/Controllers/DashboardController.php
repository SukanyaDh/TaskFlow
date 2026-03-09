<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $stats = [
            'total_projects'    => Project::forUser($user->id)->count(),
            'active_projects'   => Project::forUser($user->id)->active()->count(),
            'my_tasks'          => Task::assignedTo($user->id)->whereNot('status', 'done')->count(),
            'overdue_tasks'     => Task::assignedTo($user->id)->overdue()->count(),
            'completed_tasks'   => Task::assignedTo($user->id)->where('status', 'done')->count(),
        ];

        $recentProjects = Project::forUser($user->id)
            ->with(['owner', 'members'])
            ->withCount('tasks')
            ->latest()
            ->take(5)
            ->get();

        $myTasks = Task::with(['project', 'assignee'])
            ->assignedTo($user->id)
            ->whereNot('status', 'done')
            ->orderBy('due_date')
            ->take(10)
            ->get();

        $overdueTasks = Task::with(['project'])
            ->assignedTo($user->id)
            ->overdue()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentProjects', 'myTasks', 'overdueTasks'));
    }
}
