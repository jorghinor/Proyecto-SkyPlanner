<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Epic;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EpicController extends Controller
{
    public function index(): View
    {
        $epics = Epic::query()
            ->with('project')
            ->withCount([
                'userStories as total_stories',
                'userStories as completed_stories' => function ($query) {
                    $query->where('status', 'Done');
                }
            ])
            ->get();

        return view('epics.index', compact('epics'));
    }

    public function create(): View
    {
        return view('epics.create', [
            'projects' => Project::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string'],
        ]);

        Epic::create($validated);

        return redirect()->route('epics.index')->with('success', 'Epic created.');
    }

    public function show(Epic $epic): View
    {
        $epic->load(['project', 'userStories.owner', 'userStories.sprint']);

        $stats = [
            'total' => $epic->userStories->count(),
            'completed' => $epic->userStories->where('status', 'Done')->count(),
            'in_progress' => $epic->userStories->where('status', 'In Progress')->count(),
            'todo' => $epic->userStories->where('status', 'To Do')->count(),
        ];

        return view('epics.show', compact('epic', 'stats'));
    }

    public function edit(Epic $epic): View
    {
        return view('epics.edit', [
            'epic' => $epic,
            'projects' => Project::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Epic $epic): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string'],
        ]);

        $epic->update($validated);

        return redirect()->route('epics.index')->with('success', 'Epic updated.');
    }

    public function destroy(Epic $epic): RedirectResponse
    {
        $epic->delete();
        return redirect()->route('epics.index')->with('success', 'Epic deleted.');
    }
}
