<?php

namespace App\Providers;

use App\Models\Project;
use App\Models\Release;
use App\Models\Sprint;
use App\Models\Task;
use App\Models\UserStory;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $view->with('globalStats', [
                'projects' => Project::count(),
                'releases' => Release::count(),
                'sprints' => Sprint::count(),
                'stories' => UserStory::count(),
                'tasks' => Task::count(),
            ]);
        });
    }
}
