<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Release;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReleasePageController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $projectId = $request->query('project_id');

        $releases = Release::query()
            ->with(['project', 'sprints'])
            ->withCount('sprints')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'ilike', "%{$search}%")
                      ->orWhere('description', 'ilike', "%{$search}%");
            })
            ->when($projectId, function ($query) use ($projectId) {
                $query->where('project_id', $projectId);
            })
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('releases.index', [
            'releases' => $releases,
            'projects' => Project::query()->orderBy('name')->get(),
            'search' => $search,
            'selectedProjectId' => $projectId,
        ]);
    }

    public function create(): View
    {
        return view('releases.create', [
            'projects' => Project::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id'  => 'required|exists:projects,id',
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
        ]);

        try {
            $release = Release::create($validated);
            
            if (!$release) {
                throw new \Exception("No se pudo persistir el registro en la base de datos.");
            }

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Error al crear el release: ' . $e->getMessage()]);
        }

        return redirect()->route('releases.index')
            ->with('success', 'Release created successfully.');
    }

    public function show(Release $release): View
    {
        $release->load([
            'project',
            'sprints.userStories.tasks',
        ]);

        return view('releases.show', [
            'release' => $release,
        ]);
    }

    public function edit(Release $release): View
    {
        return view('releases.edit', [
            'release' => $release,
            'projects' => Project::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Release $release): RedirectResponse
    {
        $validated = $request->validate([
            'project_id'  => ['required', 'exists:projects,id'],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date'  => ['required', 'date'],
            'end_date'    => ['required', 'date', 'after_or_equal:start_date'],
        ]);

        try {
            $release->update($validated);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Error al actualizar el release: ' . $e->getMessage()]);
        }

        return redirect()->route('releases.index')
            ->with('success', 'Release updated successfully.');
    }

    public function destroy(Release $release): RedirectResponse
    {
        $release->delete();

        return redirect()->route('releases.index')
            ->with('success', 'Release deleted successfully.');
    }
}
