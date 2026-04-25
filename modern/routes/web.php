<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\BacklogController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ProjectPageController;
use App\Http\Controllers\Web\ReleasePageController;
use App\Http\Controllers\Web\SprintPageController;
use App\Http\Controllers\Web\UserStoryController;
use App\Http\Controllers\Web\TaskController;
use App\Http\Controllers\Web\ReportController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\HoursWorkedController;
use App\Http\Controllers\Web\UserStoryAttachmentController;
use App\Http\Controllers\Web\TaskAttachmentController;
use App\Http\Controllers\Web\CatalogController;
use App\Http\Controllers\Web\EpicController;
use App\Http\Controllers\Web\RoleController;
use App\Http\Controllers\Web\AuditLogController;
use App\Http\Controllers\Web\FrontendController;
use Illuminate\Support\Facades\Route;

// Public Cinematic Frontend
Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
Route::get('/portfolio', [FrontendController::class, 'portfolio'])->name('frontend.portfolio');
Route::get('/portfolio/{project}', [FrontendController::class, 'projectDetail'])->name('frontend.project-detail');
Route::get('/neural-grid', [FrontendController::class, 'grid'])->name('frontend.grid');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Projects & Members
    Route::post('/projects/{project}/members', [ProjectPageController::class, 'addMember'])->name('projects.members.add');
    Route::delete('/projects/{project}/members/{user}', [ProjectPageController::class, 'removeMember'])->name('projects.members.remove');
    Route::resource('projects', ProjectPageController::class);
    Route::resource('releases', ReleasePageController::class);
    Route::resource('epics', EpicController::class);

    // SPRINTS
    Route::resource('sprints', SprintPageController::class);
    Route::resource('sprints', SprintPageController::class)->except(['show']);
    Route::get('/sprints/{sprint}', [SprintPageController::class, 'show'])->name('sprints.show');
    Route::get('/sprint-kanban/{sprint}', [SprintPageController::class, 'show']);

    // USER STORIES - FIXED ROUTE ORDER
    Route::resource('user-stories', UserStoryController::class);
    Route::resource('user-stories', UserStoryController::class)->except(['show']);
    Route::patch('/user-stories/{userStory}/status', [UserStoryController::class, 'updateStatus'])->name('user-stories.update-status');
    Route::get('/user-stories/{userStory}', [UserStoryController::class, 'show'])->name('user-stories.show');

    // TASKS - FIXED ROUTE ORDER
    Route::resource('tasks', TaskController::class);
    Route::resource('tasks', TaskController::class)->except(['show']);
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');

    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

    // Attachments & Logs
    Route::post('/hours-worked', [HoursWorkedController::class, 'store'])->name('hours-worked.store');
    Route::get('/file-stream', [UserStoryAttachmentController::class, 'index'])->name('file-stream.index');
    Route::post('/user-stories/{userStory}/attachments', [UserStoryAttachmentController::class, 'store'])->name('attachments.store');
    Route::get('/attachments/{attachment}/download', [UserStoryAttachmentController::class, 'download'])->name('attachments.download');
    Route::delete('/attachments/{attachment}', [UserStoryAttachmentController::class, 'destroy'])->name('attachments.destroy');

    // Catalogs
    Route::get('/catalogs', [CatalogController::class, 'index'])->name('catalogs.index');
    Route::post('/catalogs/scope', [CatalogController::class, 'storeScope'])->name('catalogs.scope.store');
    Route::delete('/catalogs/scope/{scope}', [CatalogController::class, 'destroyScope'])->name('catalogs.scope.destroy');
    Route::post('/catalogs/priority', [CatalogController::class, 'storePriority'])->name('catalogs.priority.store');
    Route::delete('/catalogs/priority/{priority}', [CatalogController::class, 'destroyPriority'])->name('catalogs.priority.destroy');
    Route::post('/catalogs/task-type', [CatalogController::class, 'storeTaskType'])->name('catalogs.task-type.store');
    Route::delete('/catalogs/task-type/{type}', [CatalogController::class, 'destroyTaskType'])->name('catalogs.task-type.destroy');
    Route::post('/catalogs/task-status', [CatalogController::class, 'storeTaskStatus'])->name('catalogs.task-status.store');
    Route::delete('/catalogs/task-status/{status}', [CatalogController::class, 'destroyTaskStatus'])->name('catalogs.task-status.destroy');
    Route::post('/catalogs/time-box', [CatalogController::class, 'storeTimeBox'])->name('catalogs.time-box.store');
    Route::delete('/catalogs/time-box/{timeBox}', [CatalogController::class, 'destroyTimeBox'])->name('catalogs.time-box.destroy');

    // Reports & PDFs
    Route::get('/reports/sprint/{sprint}', [ReportController::class, 'sprint'])->name('reports.sprint');
    Route::get('/reports/sprint/{sprint}/pdf', [ReportController::class, 'sprintPdf'])->name('reports.sprint.pdf');
    Route::get('/reports/backlog/pdf', [ReportController::class, 'backlogPdf'])->name('reports.backlog.pdf');
    Route::get('/reports/user/{user}/pdf', [ReportController::class, 'userPdf'])->name('reports.user.pdf');
    Route::get('/reports/release/{release}', [ReportController::class, 'release'])->name('reports.release');
    Route::get('/reports/release/{release}/pdf', [ReportController::class, 'releasePdf'])->name('reports.release.pdf');
    Route::get('/reports/epic/{epic}', [ReportController::class, 'epic'])->name('reports.epic');
    Route::get('/reports/epic/{epic}/pdf', [ReportController::class, 'epicPdf'])->name('reports.epic.pdf');

    Route::get('/backlog', [BacklogController::class, 'index'])->name('backlog.index');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
