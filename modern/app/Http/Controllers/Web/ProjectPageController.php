<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProjectPageController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $projects = Project::query()
            ->with(['manager', 'members'])
            ->withCount(['releases', 'userStories'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'ilike', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('id', 'desc')
            ->paginate(50);

        return view('projects.index', [
            'projects' => $projects,
            'search' => $search,
            'selectedStatus' => $status,
        ]);
    }

    public function create(): View
    {
        return view('projects.create', [
            'users' => User::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $project = new Project();
            $project->name = $request->name ?? 'UNTITLED MISSION';
            $project->description = $request->description;
            $project->start_date = $request->start_date ?: now();
            $project->end_date = $request->end_date ?: now()->addDays(30);
            $project->status = $request->status ?: 'Active';
            $project->manager_id = $request->manager_id ?: auth()->id();
            $project->save();

            $project->members()->syncWithoutDetaching([auth()->id()]);

            return redirect('/projects')->with('success', 'MISSION ESTABLISHED.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['name' => 'FAILURE: ' . $e->getMessage()]);
        }
    }

    public function show(Project $project): View
    {
        $project->load(['manager', 'members', 'releases.sprints', 'userStories.owner', 'userStories.tasks']);
        return view('projects.show', [
            'project' => $project,
            'allUsers' => User::query()->whereNotIn('id', $project->members->pluck('id'))->orderBy('first_name')->get(),
        ]);
    }

    public function edit(Project $project): View
    {
        return view('projects.edit', [
            'project' => $project,
            'users' => User::all(),
        ]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        try {
            // 1. Forzamos la actualización manual para que no falle nada
            $project->name = $request->name ?? $project->name;
            $project->description = $request->description;
            $project->start_date = $request->start_date ?? $project->start_date;
            $project->end_date = $request->end_date ?? $project->end_date;
            $project->status = $request->status ?? $project->status;
            $project->manager_id = $request->manager_id ?? $project->manager_id;

            $project->save();

            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'updated',
                'model_type' => 'Project',
                'model_id' => $project->id,
                'description' => "Project updated: " . $project->name,
                'ip_address' => $request->ip()
            ]);

            return redirect('/projects')->with('success', 'MISSION NODE SYNCHRONIZED.');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['name' => 'SYNC FAILURE: ' . $e->getMessage()]);
        }
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        return redirect('/projects')->with('success', 'Node deleted.');
    }

    // Proteger métodos de miembros
    public function addMember(Request $request, Project $project): RedirectResponse
    {
        $project->members()->syncWithoutDetaching([$request->user_id]);
        return back()->with('success', 'Agent deployed.');
    }

    public function removeMember(Project $project, User $user): RedirectResponse
    {
        $project->members()->detach($user->id);
        return back()->with('success', 'Agent extracted.');
    }
}
