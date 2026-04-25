<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\TaskStatus;
use App\Models\TaskType;
use App\Models\TimeBox;
use App\Models\UserStoryPriority;
use App\Models\UserStoryScope;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(): View
    {
        return view('catalogs.index', [
            'scopes' => UserStoryScope::all(),
            'priorities' => UserStoryPriority::orderBy('weight', 'desc')->get(),
            'taskTypes' => TaskType::all(),
            'taskStatuses' => TaskStatus::all(),
            'timeBoxes' => TimeBox::all(),
        ]);
    }

    public function storeScope(Request $request)
    {
        UserStoryScope::create($request->validate(['name' => 'required|unique:user_story_scopes', 'color' => 'nullable']));
        return back()->with('success', 'Scope created.');
    }

    public function destroyScope(UserStoryScope $scope)
    {
        $scope->delete();
        return back()->with('success', 'Scope deleted.');
    }

    public function storePriority(Request $request)
    {
        UserStoryPriority::create($request->validate(['name' => 'required|unique:user_story_priorities', 'weight' => 'integer', 'color' => 'nullable']));
        return back()->with('success', 'Priority created.');
    }

    public function destroyPriority(UserStoryPriority $priority)
    {
        $priority->delete();
        return back()->with('success', 'Priority deleted.');
    }

    public function storeTaskType(Request $request)
    {
        TaskType::create($request->validate(['name' => 'required|unique:task_types']));
        return back()->with('success', 'Task Type created.');
    }

    public function destroyTaskType(TaskType $type)
    {
        $type->delete();
        return back()->with('success', 'Task Type deleted.');
    }

    public function storeTaskStatus(Request $request)
    {
        TaskStatus::create($request->validate(['name' => 'required|unique:task_statuses']));
        return back()->with('success', 'Task Status created.');
    }

    public function destroyTaskStatus(TaskStatus $status)
    {
        $status->delete();
        return back()->with('success', 'Task Status deleted.');
    }

    public function storeTimeBox(Request $request)
    {
        TimeBox::create($request->validate(['name' => 'required', 'hours' => 'required|numeric']));
        return back()->with('success', 'TimeBox created.');
    }

    public function destroyTimeBox(TimeBox $timeBox)
    {
        $timeBox->delete();
        return back()->with('success', 'TimeBox deleted.');
    }
}
