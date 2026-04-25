<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Task::query()
                ->with(['userStory', 'assignee'])
                ->latest()
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_story_id' => ['required', 'exists:user_stories,id'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'type' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        $task = Task::create($data);

        return response()->json($task->load(['userStory', 'assignee']), 201);
    }

    public function show(Task $task): JsonResponse
    {
        return response()->json($task->load(['userStory.project', 'assignee']));
    }

    public function update(Request $request, Task $task): JsonResponse
    {
        $data = $request->validate([
            'user_story_id' => ['sometimes', 'exists:user_stories,id'],
            'assignee_id' => ['nullable', 'exists:users,id'],
            'type' => ['sometimes', 'string', 'max:100'],
            'status' => ['sometimes', 'string', 'max:100'],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        $task->update($data);

        return response()->json($task->load(['userStory', 'assignee']));
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json(status: 204);
    }
}
