<?php

namespace Database\Seeders;

use App\Models\TaskStatus;
use Illuminate\Database\Seeder;

class TaskStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'To Do'],
            ['name' => 'In Progress'],
            ['name' => 'Testing'],
            ['name' => 'Done'],
        ];

        foreach ($statuses as $status) {
            TaskStatus::firstOrCreate($status);
        }
    }
}
