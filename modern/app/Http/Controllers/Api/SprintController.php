<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sprint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SprintController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Sprint::query()
                ->with(['release.project'])
                ->latest()
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'release_id' => ['required', 'exists:releases,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'comment' => ['nullable', 'string'],
        ]);

        $sprint = Sprint::create($data);

        return response()->json($sprint->load('release.project'), 201);
    }

    public function show(Sprint $sprint): JsonResponse
    {
        return response()->json($sprint->load(['release.project', 'userStories.tasks']));
    }

    public function update(Request $request, Sprint $sprint): JsonResponse
    {
        $data = $request->validate([
            'release_id' => ['sometimes', 'exists:releases,id'],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'string', 'max:50'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['sometimes', 'date', 'after_or_equal:start_date'],
            'comment' => ['nullable', 'string'],
        ]);

        $sprint->update($data);

        return response()->json($sprint->load('release.project'));
    }

    public function destroy(Sprint $sprint): JsonResponse
    {
        $sprint->delete();

        return response()->json(status: 204);
    }
}
