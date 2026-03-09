<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\ProjectFile;
use App\Models\User;
use App\Models\Task;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private FileUploadService $fileUpload) {}

    public function index(Request $request): View
    {
        $query = Project::forUser(auth()->id())
            ->with(['owner', 'members'])
            ->withCount('tasks');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $projects = $query->latest()->paginate(12)->withQueryString();

        return view('projects.index', [
            'projects'   => $projects,
            'statuses'   => Project::STATUSES,
            'priorities' => Project::PRIORITIES,
        ]);
    }

    public function create(): View
    {
        return view('projects.create', [
            'statuses'   => Project::STATUSES,
            'priorities' => Project::PRIORITIES,
            'users'      => User::where('is_active', true)->get(),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = Project::create(array_merge(
            $request->validated(),
            ['owner_id' => auth()->id()]
        ));

        // Add creator as manager
        $project->members()->attach(auth()->id(), ['role' => 'manager']);

        // Add additional members if selected
        if ($request->filled('members')) {
            foreach ($request->members as $memberId) {
                if ($memberId != auth()->id()) {
                    $project->members()->attach($memberId, ['role' => 'member']);
                }
            }
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project created successfully!');
    }

    public function show(Project $project): View
    {
        Gate::authorize('view', $project);

        $project->load(['owner', 'members', 'files.uploader']);

        $tasks = $project->tasks()
            ->with(['assignee', 'comments', 'tags'])
            ->parent()
            ->orderBy('order')
            ->get()
            ->groupBy('status');

        return view('projects.show', [
            'project'    => $project,
            'tasks'      => $tasks,
            'statuses'   => Task::STATUSES,
            'priorities' => Task::PRIORITIES,
            'members'    => $project->members,
        ]);
    }

    public function edit(Project $project): View
    {
        Gate::authorize('update', $project);

        return view('projects.edit', [
            'project'    => $project,
            'statuses'   => Project::STATUSES,
            'priorities' => Project::PRIORITIES,
            'users'      => User::where('is_active', true)->get(),
        ]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        $project->update($request->validated());

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }

    // ─── File Upload ──────────────────────────────────────────────────────────

    public function uploadFile(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('view', $project);

        $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,zip,txt'],
        ]);

        $uploaded = $this->fileUpload->upload($request->file('file'), 'projects/' . $project->id);

        ProjectFile::create([
            'project_id'    => $project->id,
            'uploaded_by'   => auth()->id(),
            'original_name' => $uploaded['original_name'],
            'path'          => $uploaded['path'],
            'size'          => $uploaded['size'],
            'mime_type'     => $uploaded['mime_type'],
        ]);

        return back()->with('success', 'File uploaded successfully!');
    }

    public function deleteFile(Project $project, ProjectFile $file): RedirectResponse
    {
        Gate::authorize('update', $project);

        $this->fileUpload->delete($file->path);
        $file->delete();

        return back()->with('success', 'File deleted successfully!');
    }

    // ─── Members ──────────────────────────────────────────────────────────────

    public function addMember(Request $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'role'    => ['required', 'in:viewer,member,manager'],
        ]);

        $project->members()->syncWithoutDetaching([
            $request->user_id => ['role' => $request->role],
        ]);

        return back()->with('success', 'Member added successfully!');
    }

    public function removeMember(Project $project, User $user): RedirectResponse
    {
        Gate::authorize('update', $project);

        if ($user->id === $project->owner_id) {
            return back()->withErrors(['error' => 'Cannot remove the project owner.']);
        }

        $project->members()->detach($user->id);

        return back()->with('success', 'Member removed successfully!');
    }
}
