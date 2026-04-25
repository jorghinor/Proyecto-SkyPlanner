<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserStory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserStoryController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            UserStory::query()
                ->with(['project', 'sprint', 'owner', 'tasks'])
                ->latest()
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'sprint_id' => ['nullable', 'exists:sprints,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'scope' => ['required', 'string', 'max:100'],
            'priority' => ['nullable', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'acceptance_criteria' => ['nullable', 'string'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:50'],
            'comment' => ['nullable', 'string'],
        ]);

        $story = UserStory::create($data);

        return response()->json($story->load(['project', 'sprint', 'owner']), 201);
    }

    public function show(UserStory $userStory): JsonResponse
    {
        return response()->json($userStory->load(['project', 'sprint', 'owner', 'tasks.assignee']));
    }

    public function update(Request $request, UserStory $userStory): JsonResponse
    {
        $data = $request->validate([
            'project_id' => ['sometimes', 'exists:projects,id'],
            'sprint_id' => ['nullable', 'exists:sprints,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'scope' => ['sometimes', 'string', 'max:100'],
            'priority' => ['nullable', 'string', 'max:100'],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'acceptance_criteria' => ['nullable', 'string'],
            'estimated_hours' => ['nullable', 'numeric', 'min:0'],
            'status' => ['sometimes', 'string', 'max:50'],
            'comment' => ['nullable', 'string'],
        ]);

        $userStory->update($data);

        return response()->json($userStory->load(['project', 'sprint', 'owner']));
    }

    public function destroy(UserStory $userStory): JsonResponse
    {
        $userStory->delete();

        return response()->json(status: 204);
    }
}
