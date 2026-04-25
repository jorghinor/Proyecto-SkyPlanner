<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\UserStory;
use App\Models\Sprint;
use App\Models\Task;
use App\Models\Release;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontendController extends Controller
{
    public function index(): View
    {
        try {
            $projects = Project::with(['manager', 'members'])
                ->withCount(['releases', 'userStories', 'members'])
                ->orderBy('id', 'desc')
                ->get();

            $stats = [
                'total_projects' => $projects->count(),
                'total_stories' => UserStory::count(),
                'total_tasks' => Task::count(),
                'active_sprints' => Sprint::where('status', 'Active')->count(),
            ];

            // 1. Master Matrix: Completion Distribution (Donut Chart)
            $completionStats = UserStory::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get();

            // 2. Master Matrix: Project Intensity (Bar Chart)
            $projectIntensity = $projects->take(5)->map(fn($p) => [
                'name' => $p->name,
                'count' => $p->user_stories_count
            ]);

            // 3. Identity Stream: Historical Milestones (Releases)
            $milestones = Release::with('project')
                ->orderBy('created_at', 'desc')
                ->take(6)
                ->get();

            $scopeDistribution = UserStory::select('scope', DB::raw('count(*) as count'))
                ->whereNotNull('scope')
                ->groupBy('scope')
                ->get();

        } catch (\Exception $e) {
            $projects = collect();
            $stats = ['total_projects' => 0, 'total_stories' => 0, 'total_tasks' => 0, 'active_sprints' => 0];
            $completionStats = collect();
            $projectIntensity = collect();
            $milestones = collect();
            $scopeDistribution = collect();
        }

        return view('frontend.index', compact(
            'projects', 'stats', 'completionStats', 'projectIntensity', 'milestones', 'scopeDistribution'
        ));
    }

    public function portfolio(Request $request): View
    {
        $search = $request->input('search');

        $projects = Project::with(['manager', 'members'])
            ->withCount(['releases', 'userStories', 'members'])
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(9);

        return view('frontend.portfolio', compact('projects', 'search'));
    }

    public function projectDetail(Project $project): View
    {
        $project->load([
            'manager',
            'members',
            'releases.sprints.userStories'
        ]);

        return view('frontend.project-detail', compact('project'));
    }

    public function grid(): View
    {
        return view('frontend.grid');
    }
}
