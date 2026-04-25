<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Release;
use App\Models\Sprint;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class SprintPageController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status');

        $sprints = Sprint::query()
            ->with(['release.project'])
            ->withCount(['userStories'])
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'ilike', "%{$search}%")
                      ->orWhere('description', 'ilike', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('sprints.index', [
            'sprints' => $sprints,
            'search' => $search,
            'selectedStatus' => $status,
        ]);
    }

    public function create(): View
    {
        return view('sprints.create', [
            'releases' => Release::query()->with('project')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'release_id' => ['required', 'exists:releases,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'comment' => ['nullable', 'string'],
        ]);

        Sprint::create($validated);

        return redirect()->route('sprints.index')
            ->with('success', 'Sprint created successfully.');
    }

    public function show(Sprint $sprint): View
    {
        $sprint->load([
            'release.project',
            'userStories' => function($q) {
                $q->withCount('tasks')->with('owner');
            }
        ]);

        // Burn-down Logic Engine
        $startDate = $sprint->start_date ? Carbon::parse($sprint->start_date) : now();
        $endDate = $sprint->end_date ? Carbon::parse($sprint->end_date) : now()->addDays(14);

        $period = CarbonPeriod::create($startDate, $endDate);
        $labels = [];
        $idealData = [];

        $totalHours = $sprint->userStories->sum('estimated_hours');
        $totalDays = count($period);
        $burnRate = $totalDays > 1 ? $totalHours / ($totalDays - 1) : 0;

        foreach ($period as $index => $date) {
            $labels[] = $date->format('d M');
            $idealData[] = max(0, $totalHours - ($burnRate * $index));
        }

        // Current Status Logic
        $remainingHours = $sprint->userStories->where('status', '!=', 'Done')->sum('estimated_hours');
        $actualData = array_fill(0, count($labels), null);

        // Find current day index in the period
        $today = now()->startOfDay();
        foreach ($period as $index => $date) {
            if ($date->startOfDay()->equalTo($today)) {
                $actualData[$index] = $remainingHours;
                break;
            }
        }
        // If today is not in range, put current status at the start
        if (!in_array($remainingHours, $actualData)) {
            $actualData[0] = $totalHours;
        }

        return view('sprints.show', [
            'sprint' => $sprint,
            'burndownLabels' => $labels,
            'idealData' => $idealData,
            'actualData' => $actualData,
            'totalHours' => $totalHours,
            'remainingHours' => $remainingHours
        ]);
    }

    public function edit(Sprint $sprint): View
    {
        return view('sprints.edit', [
            'sprint' => $sprint,
            'releases' => Release::query()->with('project')->get(),
        ]);
    }

    public function update(Request $request, Sprint $sprint): RedirectResponse
    {
        $validated = $request->validate([
            'release_id' => ['required', 'exists:releases,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'comment' => ['nullable', 'string'],
        ]);

        $sprint->update($validated);

        return redirect()->route('sprints.index')
            ->with('success', 'Sprint updated successfully.');
    }

    public function destroy(Sprint $sprint): RedirectResponse
    {
        $sprint->delete();

        return redirect()->route('sprints.index')
            ->with('success', 'Sprint deleted successfully.');
    }
}
