<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Release;
use App\Models\Sprint;
use App\Models\Task;
use App\Models\UserStory;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'stats' => [
                'projects' => Project::count(),
                'releases' => Release::count(),
                'sprints' => Sprint::count(),
                'stories' => UserStory::count(),
                'tasks' => Task::count(),
            ],
            'projects' => Project::query()
                ->withCount(['releases', 'userStories'])
                ->with('manager')
                ->latest()
                ->take(6)
                ->get(),
            'recentSprints' => Sprint::query()
                ->with('release.project')
                ->latest()
                ->take(10)
                ->get(),
        ]);
    }
}
