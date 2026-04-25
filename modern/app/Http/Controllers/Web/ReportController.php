<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Sprint;
use App\Models\User;
use App\Models\UserStory;
use App\Models\Task;
use App\Models\Release;
use App\Models\Epic;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sprint(Sprint $sprint): View
    {
        $sprint->load(['release.project', 'userStories.owner']);

        $scopeStats = UserStory::query()
            ->where('sprint_id', $sprint->id)
            ->select('scope', DB::raw('count(*) as count'))
            ->groupBy('scope')
            ->get();

        $statusStats = UserStory::query()
            ->where('sprint_id', $sprint->id)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('reports.sprint', [
            'sprint' => $sprint,
            'scopeStats' => $scopeStats,
            'statusStats' => $statusStats,
        ]);
    }

    public function sprintPdf(Sprint $sprint)
    {
        $sprint->load(['release.project', 'userStories.owner', 'userStories.tasks']);

        $scopeStats = UserStory::query()
            ->where('sprint_id', $sprint->id)
            ->select('scope', DB::raw('count(*) as count'))
            ->groupBy('scope')
            ->get();

        $statusStats = UserStory::query()
            ->where('sprint_id', $sprint->id)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $pieChartConfig = [
            'type' => 'pie',
            'data' => [
                'labels' => $scopeStats->pluck('scope')->toArray(),
                'datasets' => [[
                    'data' => $scopeStats->pluck('count')->toArray(),
                    'backgroundColor' => ['#d946ef', '#c026d3', '#86198f', '#701a75', '#4a044e']
                ]]
            ],
            'options' => [
                'plugins' => [
                    'legend' => ['position' => 'bottom'],
                    'datalabels' => ['color' => '#fff', 'font' => ['weight' => 'bold']]
                ]
            ]
        ];

        $barChartConfig = [
            'type' => 'bar',
            'data' => [
                'labels' => $statusStats->pluck('status')->toArray(),
                'datasets' => [[
                    'label' => 'Stories by Status',
                    'data' => $statusStats->pluck('count')->toArray(),
                    'backgroundColor' => '#d946ef'
                ]]
            ],
            'options' => [
                'scales' => [
                    'yAxes' => [['ticks' => ['beginAtZero' => true]]]
                ],
                'legend' => ['display' => false]
            ]
        ];

        $pieChartBase64 = $this->getChartBase64($pieChartConfig);
        $barChartBase64 = $this->getChartBase64($barChartConfig);

        $pdf = Pdf::loadView('reports.pdf.sprint', [
            'sprint' => $sprint,
            'scopeStats' => $scopeStats,
            'statusStats' => $statusStats,
            'pieChartUrl' => $pieChartBase64,
            'barChartUrl' => $barChartBase64,
        ])->setPaper('a4', 'portrait')
          ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        return $pdf->download("Sprint_Report_{$sprint->title}.pdf");
    }

    public function backlogPdf(Request $request)
    {
        $projectId = $request->query('project_id');

        $workloadStats = Task::query()
            ->join('users', 'tasks.assignee_id', '=', 'users.id')
            ->select('users.username', DB::raw('SUM(tasks.estimated_hours) as total_hours'))
            ->when($projectId, function($q) use ($projectId) {
                $q->whereHas('userStory', fn($sq) => $sq->where('project_id', $projectId));
            })
            ->groupBy('users.username')
            ->get();

        $barChartConfig = [
            'type' => 'bar',
            'data' => [
                'labels' => $workloadStats->pluck('username')->toArray(),
                'datasets' => [[
                    'label' => 'Workload (Hours)',
                    'data' => $workloadStats->pluck('total_hours')->toArray(),
                    'backgroundColor' => '#d946ef'
                ]]
            ],
            'options' => [
                'scales' => [
                    'yAxes' => [['ticks' => ['beginAtZero' => true]]]
                ],
                'title' => ['display' => true, 'text' => 'Developer Workload']
            ]
        ];

        $barChartBase64 = $this->getChartBase64($barChartConfig);

        $stories = UserStory::query()
            ->with(['owner', 'project'])
            ->when($projectId, fn($q) => $q->where('project_id', $projectId))
            ->orderBy('status')
            ->get();

        $pdf = Pdf::loadView('reports.pdf.backlog', [
            'workloadStats' => $workloadStats,
            'stories' => $stories,
            'barChartUrl' => $barChartBase64,
            'projectName' => $projectId ? \App\Models\Project::find($projectId)?->name : 'Global Backlog'
        ])->setPaper('a4', 'portrait')
          ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        return $pdf->download("Backlog_Report.pdf");
    }

    public function release(Release $release): View
    {
        $release->load(['project', 'sprints.userStories']);

        $sprintIds = $release->sprints->pluck('id');

        $statusStats = UserStory::query()
            ->whereIn('sprint_id', $sprintIds)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('reports.release', [
            'release' => $release,
            'statusStats' => $statusStats,
        ]);
    }

    public function releasePdf(Release $release)
    {
        $release->load(['project', 'sprints.userStories.owner']);
        $sprintIds = $release->sprints->pluck('id');

        $statusStats = UserStory::query()
            ->whereIn('sprint_id', $sprintIds)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $pieChartConfig = [
            'type' => 'pie',
            'data' => [
                'labels' => $statusStats->pluck('status')->toArray(),
                'datasets' => [[
                    'data' => $statusStats->pluck('count')->toArray(),
                    'backgroundColor' => ['#10b981', '#f59e0b', '#d946ef', '#6366f1', '#f43f5e']
                ]]
            ],
            'options' => [
                'plugins' => [
                    'legend' => ['position' => 'bottom'],
                ]
            ]
        ];

        $chartBase64 = $this->getChartBase64($pieChartConfig);

        $pdf = Pdf::loadView('reports.pdf.release', [
            'release' => $release,
            'statusStats' => $statusStats,
            'chartUrl' => $chartBase64,
        ])->setPaper('a4', 'portrait')
          ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        return $pdf->download("Release_Report_{$release->name}.pdf");
    }

    public function epic(Epic $epic): View
    {
        $epic->load(['project', 'userStories.owner']);

        $statusStats = UserStory::query()
            ->where('epic_id', $epic->id)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $totalStories = $epic->userStories->count();
        $doneStories = $epic->userStories->where('status', 'Done')->count();
        $progress = $totalStories > 0 ? round(($doneStories / $totalStories) * 100) : 0;

        return view('reports.epic', [
            'epic' => $epic,
            'statusStats' => $statusStats,
            'progress' => $progress
        ]);
    }

    public function epicPdf(Epic $epic)
    {
        $epic->load(['project', 'userStories.owner']);

        $statusStats = UserStory::query()
            ->where('epic_id', $epic->id)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        $pieChartConfig = [
            'type' => 'pie',
            'data' => [
                'labels' => $statusStats->pluck('status')->toArray(),
                'datasets' => [[
                    'data' => $statusStats->pluck('count')->toArray(),
                    'backgroundColor' => ['#8b5cf6', '#a855f7', '#d946ef', '#ec4899', '#f43f5e']
                ]]
            ],
            'options' => [
                'plugins' => [
                    'legend' => ['position' => 'bottom'],
                ]
            ]
        ];

        $chartBase64 = $this->getChartBase64($pieChartConfig);

        $pdf = Pdf::loadView('reports.pdf.epic', [
            'epic' => $epic,
            'statusStats' => $statusStats,
            'chartUrl' => $chartBase64,
        ])->setPaper('a4', 'portrait')
          ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

        return $pdf->download("Epic_Report_{$epic->name}.pdf");
    }

    private function getChartBase64($config)
    {
        $url = "https://quickchart.io/chart?c=" . urlencode(json_encode($config));

        try {
            $response = Http::get($url);
            if ($response->successful()) {
                $type = $response->header('Content-Type');
                $data = base64_encode($response->body());
                return 'data:' . $type . ';base64,' . $data;
            }
        } catch (\Exception $e) {
        }

        return $url;
    }

    public function userPdf(User $user)
    {
        $user->load(['tasks.userStory.project', 'managedProjects']);

        $pdf = Pdf::loadView('reports.pdf.user', [
            'user' => $user,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("User_Profile_{$user->username}.pdf");
    }
}
