<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\UserStory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BacklogController extends Controller
{
    public function index(Request $request): View
    {
        $projectId = $request->query('project_id');
        $status = $request->query('status');

        $storyQuery = UserStory::query()
            ->with(['project', 'sprint', 'owner', 'epic', 'attachments']) // AÑADIDO: 'epic' y 'attachments'
            ->withCount('tasks')
            ->orderByDesc('updated_at');

        $taskQuery = Task::query()
            ->with(['userStory.project', 'assignee', 'attachments'])
            ->orderByDesc('updated_at');

        if ($projectId) {
            $storyQuery->where('project_id', $projectId);
            $taskQuery->whereHas('userStory', function ($query) use ($projectId) {
                $query->where('project_id', $projectId);
            });
        }

        if ($status) {
            $storyQuery->where('status', $status);
            $taskQuery->where('status', $status);
        }

        return view('backlog.index', [
            'stories' => $storyQuery->get(),
            'tasks' => $taskQuery->get(),
            'projects' => Project::query()->orderBy('name')->get(),
            'selectedProjectId' => $projectId,
            'selectedStatus' => $status,
        ]);
    }
}
