<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear Permisos Básicos
        $permissions = [
            ['name' => 'Create Projects', 'slug' => 'projects.create'],
            ['name' => 'Edit Projects', 'slug' => 'projects.edit'],
            ['name' => 'Delete Projects', 'slug' => 'projects.delete'],
            ['name' => 'Manage Sprints', 'slug' => 'sprints.manage'],
            ['name' => 'Manage Tasks', 'slug' => 'tasks.manage'],
            ['name' => 'View Reports', 'slug' => 'reports.view'],
            ['name' => 'Manage Users', 'slug' => 'users.manage'],
        ];

        foreach ($permissions as $p) {
            Permission::updateOrCreate(['slug' => $p['slug']], $p);
        }

        // 2. Crear Roles
        $adminRole = Role::updateOrCreate(['slug' => 'admin'], [
            'name' => 'Admin',
            'description' => 'Full system access',
        ]);

        $pmRole = Role::updateOrCreate(['slug' => 'project-manager'], [
            'name' => 'Project Manager',
            'description' => 'Manage projects, sprints and stories',
        ]);

        $devRole = Role::updateOrCreate(['slug' => 'developer'], [
            'name' => 'Developer',
            'description' => 'Manage tasks and logs',
        ]);

        $clientRole = Role::updateOrCreate(['slug' => 'client'], [
            'name' => 'Client',
            'description' => 'View reports and progress',
        ]);

        // 3. Asignar todos los permisos al Admin
        $allPermissions = Permission::all();
        $adminRole->permissions()->sync($allPermissions->pluck('id'));

        // 4. Asignar permisos específicos al PM
        $pmPermissions = Permission::whereIn('slug', ['projects.edit', 'sprints.manage', 'tasks.manage', 'reports.view'])->get();
        $pmRole->permissions()->sync($pmPermissions->pluck('id'));

        // 5. Crear/Actualizar el usuario Administrador con las credenciales proporcionadas
        $adminUser = User::updateOrCreate(
            ['username' => 'anaeli'],
            [
                'first_name' => 'Eliana',
                'last_name' => 'Navia',
                'email' => 'anaeli.nce@gmail.com',
                'password' => Hash::make('test!23'),
                'is_super_admin' => true,
                'is_active' => true,
            ]
        );

        $adminUser->roles()->sync([$adminRole->id]);
    }
}
