<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\HoursWorked;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HoursWorkedController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'task_id' => ['required', 'exists:tasks,id'],
            'hours' => ['required', 'numeric', 'min:0.1', 'max:24'],
            'work_date' => ['required', 'date'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['user_id'] = auth()->id();

        HoursWorked::create($validated);

        return back()->with('success', 'Hours logged successfully.');
    }

    public function destroy(HoursWorked $hoursWorked): RedirectResponse
    {
        if ($hoursWorked->user_id !== auth()->id() && !auth()->user()->is_super_admin) {
            abort(403);
        }
        $hoursWorked->delete();
        return back()->with('success', 'Time entry removed.');
    }
}
