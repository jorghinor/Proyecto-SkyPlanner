<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Release;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReleaseController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Release::query()
                ->with(['project', 'sprints'])
                ->latest()
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        $release = Release::create($data);

        return response()->json($release->load('project'), 201);
    }

    public function show(Release $release): JsonResponse
    {
        return response()->json($release->load(['project', 'sprints']));
    }

    public function update(Request $request, Release $release): JsonResponse
    {
        $data = $request->validate([
            'project_id' => ['sometimes', 'exists:projects,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', 'after_or_equal:start_date'],
        ]);

        $release->update($data);

        return response()->json($release->load('project'));
    }

    public function destroy(Release $release): JsonResponse
    {
        $release->delete();

        return response()->json(status: 204);
    }
}
