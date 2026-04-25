<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Throwable;

#[Signature('skyplanner:import-legacy {--truncate : Limpia las tablas modernas antes de importar}')]
#[Description('Importa datos desde la base legacy de SkyPlanner en MySQL hacia el esquema moderno')]
class ImportLegacySkyPlanner extends Command
{
    private int $nextSyntheticUserId = 0;

    private array $userProjectMap = [];

    private array $scopeMap = [];

    private array $priorityMap = [];

    private array $taskTypeMap = [];

    private array $taskStatusMap = [];

    private array $sprintStatusMap = [];

    public function handle(): int
    {
        try {
            DB::connection('legacy_mysql')->getPdo();
        } catch (Throwable $exception) {
            $this->error('No se pudo conectar a la base legacy usando la conexion `legacy_mysql`.');
            $this->line($exception->getMessage());

            return self::FAILURE;
        }

        $this->scopeMap = $this->lookupMap('userstoryscope', 'user_story_scope_id', 'user_story_scope');
        $this->priorityMap = $this->lookupMap('userstorypriority', 'user_story_priority_id', 'user_story_priority');
        $this->taskTypeMap = $this->lookupMap('tasktype', 'task_type_id', 'task_type');
        $this->taskStatusMap = $this->lookupMap('taskstatus', 'task_status_id', 'task_status');
        $this->sprintStatusMap = $this->lookupMap('sprintstatus', 'sprint_status_id', 'sprint_status');

        DB::transaction(function (): void {
            if ($this->option('truncate')) {
                $this->truncateModernTables();
            }

            $this->importGuardUsers();
            $this->importProjects();
            $this->importUserProjects();
            $this->importReleases();
            $this->importSprints();
            $this->importUserStories();
            $this->importTasks();
        });

        $this->info('Importacion legacy completada.');

        return self::SUCCESS;
    }

    private function truncateModernTables(): void
    {
        $tables = [
            'tasks',
            'user_stories',
            'sprints',
            'releases',
            'user_project_assignments',
            'projects',
            'users',
        ];

        Schema::disableForeignKeyConstraints();
        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }
        Schema::enableForeignKeyConstraints();
    }

    private function importGuardUsers(): void
    {
        $users = DB::connection('legacy_mysql')
            ->table('sf_guard_user')
            ->selectRaw('
                ID as id,
                FIRST_NAME as first_name,
                LAST_NAME as last_name,
                EMAIL_ADDRESS as email_address,
                USERNAME as username,
                ALGORITHM as algorithm,
                SALT as salt,
                PASSWORD as password,
                IS_ACTIVE as is_active,
                IS_SUPER_ADMIN as is_super_admin,
                LAST_LOGIN as last_login,
                CREATED_AT as created_at,
                UPDATED_AT as updated_at
            ')
            ->orderBy('id')
            ->get();

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['id' => (int) $user->id],
                [
                    'username' => $this->uniqueUsername($user->username ?: $user->email_address ?: 'legacy-user-'.$user->id, (int) $user->id),
                    'first_name' => $user->first_name ?: 'Legacy',
                    'last_name' => $user->last_name ?: 'User',
                    'email' => $this->uniqueEmail($user->email_address ?: "legacy-{$user->id}@skyplanner.local"),
                    'password' => Hash::make(Str::random(32)),
                    'legacy_password' => $user->password ?? null,
                    'legacy_salt' => $user->salt ?? null,
                    'legacy_algorithm' => $user->algorithm ?? null,
                    'is_active' => (bool) $user->is_active,
                    'is_super_admin' => (bool) $user->is_super_admin,
                    'last_login_at' => $user->last_login,
                    'remember_token' => null,
                    'created_at' => $user->created_at ?? now(),
                    'updated_at' => $user->updated_at ?? now(),
                ]
            );
        }

        $this->info("Usuarios autenticados importados: {$users->count()}");
    }

    private function importProjects(): void
    {
        $projects = DB::connection('legacy_mysql')
            ->table('project')
            ->selectRaw('
                PROJECT_ID as project_id,
                ID as id,
                PROJECT_NAME as project_name,
                PROJECT_DESCRIPTION as project_description,
                PROJECT_START_DATE as project_start_date,
                PROJECT_END_DATE as project_end_date,
                PROJECT_STATUS as project_status
            ')
            ->orderBy('project_id')
            ->get();

        foreach ($projects as $project) {
            DB::table('projects')->updateOrInsert(
                ['id' => (int) $project->project_id],
                [
                    'manager_id' => $this->nullableInt($project->id),
                    'name' => $project->project_name,
                    'description' => $project->project_description,
                    'start_date' => $project->project_start_date,
                    'end_date' => $project->project_end_date,
                    'status' => $project->project_status ?: 'legacy',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->info("Proyectos importados: {$projects->count()}");
    }

    private function importUserProjects(): void
    {
        $rows = DB::connection('legacy_mysql')
            ->table('userproject')
            ->selectRaw('
                USER_ID as user_id,
                PROJECT_ID as project_id,
                FIRST_NAME as first_name,
                LAST_NAME as last_name,
                GENDER as gender,
                PHONE as phone,
                ADDRESS as address,
                EMAIL as email
            ')
            ->orderBy('user_id')
            ->get();

        foreach ($rows as $row) {
            $mappedUserId = $this->resolveProjectUser($row);
            $this->userProjectMap[(int) $row->user_id] = $mappedUserId;

            if ($row->project_id) {
                DB::table('user_project_assignments')->updateOrInsert(
                    [
                        'user_id' => $mappedUserId,
                        'project_id' => (int) $row->project_id,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        $this->info("Miembros de proyecto importados: {$rows->count()}");
    }

    private function importReleases(): void
    {
        $releases = DB::connection('legacy_mysql')
            ->table('releasee')
            ->selectRaw('
                RELEASE_ID as release_id,
                PROJECT_ID as project_id,
                RELEASE_NAME as release_name,
                RELEASE_DESCRIPTION as release_description,
                RELEASE_START_DATE as release_start_date,
                RELEASE_END_DATE as release_end_date
            ')
            ->orderBy('release_id')
            ->get();

        foreach ($releases as $release) {
            DB::table('releases')->updateOrInsert(
                ['id' => (int) $release->release_id],
                [
                    'project_id' => (int) $release->project_id,
                    'name' => $release->release_name,
                    'description' => $release->release_description,
                    'start_date' => $release->release_start_date,
                    'end_date' => $release->release_end_date,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->info("Releases importados: {$releases->count()}");
    }

    private function importSprints(): void
    {
        $sprints = DB::connection('legacy_mysql')
            ->table('sprint')
            ->selectRaw('
                SPRINT_ID as sprint_id,
                RELEASE_ID as release_id,
                SPRINT_STATUS_ID as sprint_status_id,
                SPRINT_TITLE as sprint_title,
                SPRINT_DESCRIPTION as sprint_description,
                SPRINT_START_DATE as sprint_start_date,
                SPRINT_END_DATE as sprint_end_date,
                SPRINT_COMMENT as sprint_comment
            ')
            ->orderBy('sprint_id')
            ->get();

        foreach ($sprints as $sprint) {
            DB::table('sprints')->updateOrInsert(
                ['id' => (int) $sprint->sprint_id],
                [
                    'release_id' => (int) $sprint->release_id,
                    'title' => $sprint->sprint_title,
                    'description' => $sprint->sprint_description,
                    'status' => $this->sprintStatusMap[(int) $sprint->sprint_status_id] ?? 'legacy',
                    'start_date' => $sprint->sprint_start_date,
                    'end_date' => $sprint->sprint_end_date,
                    'comment' => $sprint->sprint_comment,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->info("Sprints importados: {$sprints->count()}");
    }

    private function importUserStories(): void
    {
        $stories = DB::connection('legacy_mysql')
            ->table('userstory')
            ->selectRaw('
                USER_STORY_ID as user_story_id,
                USER_STORY_SCOPE_ID as user_story_scope_id,
                EPIC_USER_STORY_ID as epic_user_story_id,
                USER_STORY_PRIORITY_ID as user_story_priority_id,
                PROJECT_ID as project_id,
                USER_ID as user_id,
                SPRINT_ID as sprint_id,
                USER_STORY_TITLE as user_story_title,
                USER_STORY_DESCRIPTION as user_story_description,
                USER_STORY_ESTIMATED_HOUR as user_story_estimated_hour,
                ACCEPTANCE_CRITERIA as acceptance_criteria,
                USER_STORY_STATUS as user_story_status,
                USER_STORY_COMMENT as user_story_comment,
                CREATED_AT as created_at,
                UPDATED_AT as updated_at
            ')
            ->orderBy('user_story_id')
            ->get();

        foreach ($stories as $story) {
            if (! $story->project_id) {
                $this->warn("Historia {$story->user_story_id} omitida: no tiene project_id.");
                continue;
            }

            DB::table('user_stories')->updateOrInsert(
                ['id' => (int) $story->user_story_id],
                [
                    'project_id' => (int) $story->project_id,
                    'sprint_id' => $this->nullableInt($story->sprint_id),
                    'user_id' => $this->mapLegacyProjectUser($story->user_id),
                    'scope' => $this->scopeMap[(int) $story->user_story_scope_id] ?? 'legacy',
                    'priority' => $this->nullableLookup($this->priorityMap, $story->user_story_priority_id),
                    'title' => $story->user_story_title,
                    'description' => $story->user_story_description,
                    'acceptance_criteria' => $story->acceptance_criteria,
                    'estimated_hours' => $story->user_story_estimated_hour,
                    'status' => $story->user_story_status ?: 'legacy',
                    'comment' => $story->user_story_comment,
                    'created_at' => $story->created_at ?? now(),
                    'updated_at' => $story->updated_at ?? now(),
                ]
            );
        }

        $this->info("Historias de usuario importadas: {$stories->count()}");
    }

    private function importTasks(): void
    {
        $tasks = DB::connection('legacy_mysql')
            ->table('task')
            ->selectRaw('
                TASK_ID as task_id,
                USER_ID as user_id,
                USER_STORY_ID as user_story_id,
                TASK_STATUS_ID as task_status_id,
                TASK_TYPE_ID as task_type_id,
                TASK_TITLE as task_title,
                TASK_DESCRIPTION as task_description,
                TASK_ESTIMATED_HOUR as task_estimated_hour
            ')
            ->orderBy('task_id')
            ->get();

        foreach ($tasks as $task) {
            if (! $task->user_story_id) {
                $this->warn("Tarea {$task->task_id} omitida: no tiene user_story_id.");
                continue;
            }

            DB::table('tasks')->updateOrInsert(
                ['id' => (int) $task->task_id],
                [
                    'user_story_id' => (int) $task->user_story_id,
                    'assignee_id' => $this->mapLegacyProjectUser($task->user_id),
                    'type' => $this->taskTypeMap[(int) $task->task_type_id] ?? 'legacy',
                    'status' => $this->taskStatusMap[(int) $task->task_status_id] ?? 'legacy',
                    'title' => $task->task_title,
                    'description' => $task->task_description,
                    'estimated_hours' => $task->task_estimated_hour,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->info("Tareas importadas: {$tasks->count()}");
    }

    private function resolveProjectUser(object $row): int
    {
        $email = $row->email ?: null;

        if ($email) {
            $existing = DB::table('users')->where('email', $email)->value('id');
            if ($existing) {
                return (int) $existing;
            }
        }

        $usernameBase = $email ? Str::before($email, '@') : 'project-user-'.$row->user_id;

        $id = $this->allocateSyntheticUserId();

        DB::table('users')->insert([
            'id' => $id,
            'username' => $this->uniqueUsername($usernameBase),
            'first_name' => $row->first_name ?: 'Legacy',
            'last_name' => $row->last_name ?: 'Member',
            'email' => $this->uniqueEmail($email ?: "project-user-{$row->user_id}@skyplanner.local"),
            'password' => Hash::make(Str::random(32)),
            'legacy_password' => null,
            'legacy_salt' => null,
            'legacy_algorithm' => null,
            'is_active' => true,
            'is_super_admin' => false,
            'last_login_at' => null,
            'remember_token' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $id;
    }

    private function mapLegacyProjectUser(mixed $legacyUserId): ?int
    {
        if ($legacyUserId === null) {
            return null;
        }

        return $this->userProjectMap[(int) $legacyUserId] ?? null;
    }

    private function uniqueUsername(string $base, ?int $preferredId = null): string
    {
        $normalized = Str::of($base)->lower()->replaceMatches('/[^a-z0-9]+/', '.')->trim('.')->value();
        $candidate = $normalized !== '' ? $normalized : 'legacy.user';

        if ($preferredId !== null && ! DB::table('users')->where('username', $candidate)->where('id', '!=', $preferredId)->exists()) {
            return $candidate;
        }

        $suffix = 1;
        $original = $candidate;

        while (DB::table('users')->where('username', $candidate)->exists()) {
            $candidate = "{$original}.{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    private function uniqueEmail(string $email): string
    {
        if (! DB::table('users')->where('email', $email)->exists()) {
            return $email;
        }

        $local = Str::before($email, '@');
        $domain = Str::after($email, '@') ?: 'skyplanner.local';
        $suffix = 1;
        $candidate = $email;

        while (DB::table('users')->where('email', $candidate)->exists()) {
            $candidate = "{$local}+{$suffix}@{$domain}";
            $suffix++;
        }

        return $candidate;
    }

    private function lookupMap(string $table, string $key, string $value): array
    {
        return DB::connection('legacy_mysql')
            ->table($table)
            ->selectRaw("{$key} as legacy_key, {$value} as legacy_value")
            ->get()
            ->mapWithKeys(fn (object $row): array => [(int) $row->legacy_key => $row->legacy_value])
            ->all();
    }

    private function nullableLookup(array $lookup, mixed $id): ?string
    {
        if ($id === null) {
            return null;
        }

        return $lookup[(int) $id] ?? null;
    }

    private function nullableInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) $value;
    }

    private function allocateSyntheticUserId(): int
    {
        if ($this->nextSyntheticUserId === 0) {
            $this->nextSyntheticUserId = ((int) DB::table('users')->max('id')) + 1;
        }

        return $this->nextSyntheticUserId++;
    }
}
