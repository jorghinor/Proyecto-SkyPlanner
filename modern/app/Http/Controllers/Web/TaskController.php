<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use App\Models\UserStory;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $projectId = $request->query('project_id');

        $tasks = Task::query()
            ->with(['userStory.project', 'assignee'])
            ->when($search, function ($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('title', 'ilike', "%{$search}%")
                      ->orWhere('description', 'ilike', "%{$search}%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($projectId, function ($query) use ($projectId) {
                $query->whereHas('userStory', function ($q) use ($projectId) {
                    $q->where('project_id', $projectId);
                });
            })
            ->orderByDesc('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('tasks.index', [
            'tasks' => $tasks,
            'projects' => Project::query()->orderBy('name')->get(),
            'search' => $search,
            'selectedStatus' => $status,
            'selectedProjectId' => $projectId,
        ]);
    }

    public function create(Request $request): View
    {
        return view('tasks.create', [
            'userStories' => UserStory::query()->orderBy('title')->get(),
            'users' => User::query()->orderBy('first_name')->get(),
            'preselected_story_id' => $request->query('user_story_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_story_id' => ['required', 'exists:user_stories,id'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string'],
            'status' => ['required', 'string'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        // FIX: Sincronizar secuencia de PostgreSQL para evitar Duplicate Key Error en la tabla 'tasks'
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("SELECT setval(pg_get_serial_sequence('tasks', 'id'), coalesce(max(id), 0) + 1, false) FROM tasks;");
        }

        Task::create($validated);

        return redirect()->route('backlog.index')
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        $task->load(['userStory.project', 'assignee', 'hoursWorked.user']);
        return view('tasks.show', [
            'task' => $task,
            'total_worked' => $task->hoursWorked->sum('hours'),
        ]);
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', [
            'task' => $task,
            'userStories' => UserStory::query()->orderBy('title')->get(),
            'users' => User::query()->orderBy('first_name')->get(),
        ]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'user_story_id' => ['required', 'exists:user_stories,id'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string'],
            'status' => ['required', 'string'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        $task->update($validated);

        return redirect()->route('backlog.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();
        return redirect()->route('backlog.index')
            ->with('success', 'Task deleted successfully.');
    }
}
