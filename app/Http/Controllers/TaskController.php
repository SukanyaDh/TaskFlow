<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\TaskFile;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(private FileUploadService $fileUpload) {}

    public function index(Request $request): View
    {
        $query = Task::with(['project', 'assignee', 'tags'])
            ->parent()
            ->whereHas('project', fn ($q) => $q->forUser(auth()->id()));

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assigned')) {
            $query->where('assigned_to', auth()->id());
        }

        if ($request->filled('overdue')) {
            $query->overdue();
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->orderBy('due_date')->paginate(20)->withQueryString();

        return view('tasks.index', [
            'tasks'      => $tasks,
            'statuses'   => Task::STATUSES,
            'priorities' => Task::PRIORITIES,
        ]);
    }

    public function create(Request $request): View
    {
        $projects = Project::forUser(auth()->id())->get();
        $selectedProject = $request->filled('project_id')
            ? Project::find($request->project_id)
            : null;

        return view('tasks.create', [
            'projects'        => $projects,
            'selectedProject' => $selectedProject,
            'statuses'        => Task::STATUSES,
            'priorities'      => Task::PRIORITIES,
            'tags'            => Tag::all(),
        ]);
    }

    public function store(TaskRequest $request): RedirectResponse
    {
        $project = Project::findOrFail($request->project_id);
        Gate::authorize('view', $project);

        $task = Task::create(array_merge(
            $request->validated(),
            ['created_by' => auth()->id()]
        ));

        if ($request->filled('tags')) {
            $task->tags()->sync($request->tags);
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Task created successfully!');
    }

    public function show(Task $task): View
    {
        Gate::authorize('view', $task->project);

        $task->load(['project', 'creator', 'assignee', 'comments.user', 'files.uploader', 'subtasks.assignee', 'tags']);

        return view('tasks.show', [
            'task'      => $task,
            'statuses'  => Task::STATUSES,
            'members'   => $task->project->members,
        ]);
    }

    public function edit(Task $task): View
    {
        Gate::authorize('view', $task->project);

        return view('tasks.edit', [
            'task'       => $task,
            'project'    => $task->project,
            'statuses'   => Task::STATUSES,
            'priorities' => Task::PRIORITIES,
            'members'    => $task->project->members,
            'tags'       => Tag::all(),
        ]);
    }

    public function update(TaskRequest $request, Task $task): RedirectResponse
    {
        Gate::authorize('view', $task->project);

        $task->update($request->validated());

        if ($request->has('tags')) {
            $task->tags()->sync($request->tags ?? []);
        }

        return redirect()->route('tasks.show', $task)
            ->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('view', $task->project);

        $projectId = $task->project_id;
        $task->delete();

        return redirect()->route('projects.show', $projectId)
            ->with('success', 'Task deleted successfully!');
    }

    public function updateStatus(Request $request, Task $task): \Illuminate\Http\JsonResponse
    {
        Gate::authorize('view', $task->project);

        $request->validate(['status' => ['required', 'in:' . implode(',', Task::STATUSES)]]);

        $task->update(['status' => $request->status]);

        return response()->json(['success' => true, 'task' => $task]);
    }

    // ─── Comments ─────────────────────────────────────────────────────────────

    public function addComment(Request $request, Task $task): RedirectResponse
    {
        Gate::authorize('view', $task->project);

        $request->validate(['body' => ['required', 'string', 'max:2000']]);

        $task->comments()->create([
            'user_id' => auth()->id(),
            'body'    => $request->body,
        ]);

        return back()->with('success', 'Comment added!');
    }

    public function deleteComment(Task $task, \App\Models\Comment $comment): RedirectResponse
    {
        if ($comment->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $comment->delete();
        return back()->with('success', 'Comment deleted!');
    }

    // ─── File Upload ──────────────────────────────────────────────────────────

    public function uploadFile(Request $request, Task $task): RedirectResponse
    {
        Gate::authorize('view', $task->project);

        $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,gif,pdf,doc,docx,zip,txt'],
        ]);

        $uploaded = $this->fileUpload->upload($request->file('file'), 'tasks/' . $task->id);

        TaskFile::create([
            'task_id'       => $task->id,
            'uploaded_by'   => auth()->id(),
            'original_name' => $uploaded['original_name'],
            'path'          => $uploaded['path'],
            'size'          => $uploaded['size'],
            'mime_type'     => $uploaded['mime_type'],
        ]);

        return back()->with('success', 'File attached!');
    }

    public function deleteFile(Task $task, TaskFile $file): RedirectResponse
    {
        Gate::authorize('view', $task->project);

        $this->fileUpload->delete($file->path);
        $file->delete();

        return back()->with('success', 'File removed!');
    }
}
