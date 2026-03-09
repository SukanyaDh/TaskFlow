<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::with(['owner', 'members'])->withCount(['tasks', 'members']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $projects = $query->latest()->paginate(20)->withQueryString();

        return view('admin.projects.index', [
            'projects' => $projects,
            'statuses' => Project::STATUSES,
        ]);
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->forceDelete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project permanently deleted!');
    }
}
