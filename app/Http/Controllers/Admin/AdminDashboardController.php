<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users'    => User::count(),
            'active_users'   => User::where('is_active', true)->count(),
            'total_projects' => Project::count(),
            'total_tasks'    => Task::count(),
            'done_tasks'     => Task::where('status', 'done')->count(),
            'overdue_tasks'  => Task::overdue()->count(),
        ];

        $recentUsers    = User::latest()->take(5)->get();
        $recentProjects = Project::with('owner')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentProjects'));
    }
}
