<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Project::query()
                ->with(['manager', 'members', 'releases'])
                ->latest()
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'string', 'max:50'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'member_ids' => ['sometimes', 'array'],
            'member_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $project = Project::create($data);
        $project->members()->sync($data['member_ids'] ?? []);

        return response()->json($project->load(['manager', 'members']), 201);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json($project->load(['manager', 'members', 'releases.sprints']));
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', 'after_or_equal:start_date'],
            'status' => ['sometimes', 'string', 'max:50'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'member_ids' => ['sometimes', 'array'],
            'member_ids.*' => ['integer', 'exists:users,id'],
        ]);

        $project->update($data);

        if (array_key_exists('member_ids', $data)) {
            $project->members()->sync($data['member_ids']);
        }

        return response()->json($project->load(['manager', 'members']));
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();

        return response()->json(status: 204);
    }
}
