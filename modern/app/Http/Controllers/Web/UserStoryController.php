<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Epic;
use App\Models\Project;
use App\Models\Sprint;
use App\Models\User;
use App\Models\UserStory;
use App\Models\UserStoryPriority;
use App\Models\UserStoryScope;
use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;

class UserStoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $projectId = $request->query('project_id');

        $userStories = UserStory::query()
            ->with(['project', 'sprint', 'owner', 'epic'])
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
                $query->where('project_id', $projectId);
            })
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('user-stories.index', [
            'userStories' => $userStories,
            'projects' => Project::query()->orderBy('name')->get(),
            'search' => $search,
            'selectedStatus' => $status,
            'selectedProjectId' => $projectId,
        ]);
    }

    public function create(): View
    {
        return view('user-stories.create', [
            'projects' => Project::query()->orderBy('name')->get(),
            'sprints' => Sprint::query()->orderByDesc('start_date')->get(),
            'epics' => Epic::query()->orderBy('name')->get(),
            'users' => User::query()->orderBy('first_name')->get(),
            'priorities' => UserStoryPriority::orderBy('weight', 'desc')->get(),
            'scopes' => UserStoryScope::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'epic_id' => 'nullable|exists:epics,id',
            'sprint_id' => 'nullable|exists:sprints,id',
            'user_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'acceptance_criteria' => 'nullable|string',
            'priority' => 'required|string',
            'status' => 'required|string',
            'estimated_hours' => 'nullable|numeric|min:0',
        ]);

        // FIX: Sincronizar secuencia de PostgreSQL para evitar Duplicate Key Error
        if (DB::getDriverName() === 'pgsql') {
            DB::statement("SELECT setval(pg_get_serial_sequence('user_stories', 'id'), coalesce(max(id), 0) + 1, false) FROM user_stories;");
        }

        $story = UserStory::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'model_type' => 'UserStory',
            'model_id' => $story->id,
            'description' => "Created User Story: {$story->title}",
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('backlog.index')->with('success', 'User Story created.');
    }

    public function show($id): View
    {
        $userStory = UserStory::with(['project', 'sprint', 'owner', 'tasks.assignee', 'attachments.user', 'epic'])->findOrFail($id);
        return view('user-stories.show', ['userStory' => $userStory]);
    }

    public function edit($id): View
    {
        $userStory = UserStory::findOrFail($id);
        return view('user-stories.edit', [
            'userStory' => $userStory,
            'projects' => Project::query()->orderBy('name')->get(),
            'sprints' => Sprint::query()->orderByDesc('start_date')->get(),
            'epics' => Epic::query()->orderBy('name')->get(),
            'users' => User::query()->orderBy('first_name')->get(),
            'priorities' => UserStoryPriority::orderBy('weight', 'desc')->get(),
            'scopes' => UserStoryScope::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $story = UserStory::findOrFail($id);
        $oldStatus = $story->status;

        $story->update([
            'project_id' => $request->project_id,
            'epic_id' => $request->epic_id ?: null,
            'sprint_id' => $request->sprint_id ?: null,
            'user_id' => $request->user_id ?: null,
            'title' => $request->title,
            'description' => $request->description,
            'acceptance_criteria' => $request->acceptance_criteria,
            'scope' => $request->scope,
            'priority' => $request->priority,
            'status' => $request->status,
            'estimated_hours' => $request->estimated_hours ?: 0,
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'UserStory',
            'model_id' => $story->id,
            'payload' => ['old_status' => $oldStatus, 'new_status' => $story->status],
            'description' => "Updated User Story: {$story->title}",
            'ip_address' => $request->ip()
        ]);

        return redirect()->route('backlog.index')->with('success', 'User Story updated successfully!');
    }

    public function updateStatus(Request $request, UserStory $userStory): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:To Do,In Progress,Done'
        ]);

        $oldStatus = $userStory->status;
        $userStory->update(['status' => $validated['status']]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'status_changed',
            'model_type' => 'UserStory',
            'model_id' => $userStory->id,
            'payload' => ['from' => $oldStatus, 'to' => $userStory->status],
            'description' => "Moved Story '{$userStory->title}' to {$userStory->status}",
            'ip_address' => $request->ip()
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy($id): RedirectResponse
    {
        $story = UserStory::findOrFail($id);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'model_type' => 'UserStory',
            'model_id' => $story->id,
            'description' => "Deleted User Story: {$story->title}",
            'ip_address' => request()->ip()
        ]);

        $story->delete();
        return redirect()->route('backlog.index')->with('success', 'User Story deleted.');
    }
}
