<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles ──────────────────────────────────────────────────────────────
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole  = Role::firstOrCreate(['name' => 'user']);

        // ── Admin User ────────────────────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@taskflow.com')],
            [
                'name'     => 'Admin',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'Admin@1234')),
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        // ── Demo Users ────────────────────────────────────────────────────────
        $alice = User::firstOrCreate(
            ['email' => 'alice@taskflow.com'],
            ['name' => 'Alice Johnson', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $alice->assignRole('user');

        $bob = User::firstOrCreate(
            ['email' => 'bob@taskflow.com'],
            ['name' => 'Bob Smith', 'password' => Hash::make('password'), 'is_active' => true]
        );
        $bob->assignRole('user');

        // ── Tags ───────────────────────────────────────────────────────────────
        $tags = [
            ['name' => 'Frontend',  'color' => '#3B82F6'],
            ['name' => 'Backend',   'color' => '#10B981'],
            ['name' => 'Bug',       'color' => '#EF4444'],
            ['name' => 'Feature',   'color' => '#8B5CF6'],
            ['name' => 'Design',    'color' => '#F59E0B'],
            ['name' => 'Docs',      'color' => '#6B7280'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(['name' => $tag['name']], $tag);
        }

        // ── Demo Projects ──────────────────────────────────────────────────────
        $project1 = Project::firstOrCreate(
            ['name' => 'TaskFlow Web App', 'owner_id' => $alice->id],
            [
                'description' => 'Building the TaskFlow project management SaaS platform.',
                'status'      => 'active',
                'priority'    => 'high',
                'start_date'  => now()->subDays(30),
                'due_date'    => now()->addDays(60),
                'color'       => '#4F46E5',
            ]
        );

        $project1->members()->syncWithoutDetaching([
            $alice->id => ['role' => 'manager'],
            $bob->id   => ['role' => 'member'],
        ]);

        $project2 = Project::firstOrCreate(
            ['name' => 'Marketing Campaign', 'owner_id' => $bob->id],
            [
                'description' => 'Q1 marketing campaign planning and execution.',
                'status'      => 'planning',
                'priority'    => 'medium',
                'start_date'  => now(),
                'due_date'    => now()->addDays(30),
                'color'       => '#10B981',
            ]
        );

        $project2->members()->syncWithoutDetaching([
            $bob->id   => ['role' => 'manager'],
            $alice->id => ['role' => 'member'],
        ]);

        // ── Demo Tasks ─────────────────────────────────────────────────────────
        $taskDefs = [
            ['title' => 'Setup project scaffolding',       'status' => 'done',        'priority' => 'high',   'assigned_to' => $alice->id],
            ['title' => 'Design database schema',          'status' => 'done',        'priority' => 'high',   'assigned_to' => $alice->id],
            ['title' => 'Implement authentication module', 'status' => 'done',        'priority' => 'high',   'assigned_to' => $alice->id],
            ['title' => 'Build project CRUD',              'status' => 'in_progress', 'priority' => 'high',   'assigned_to' => $bob->id],
            ['title' => 'Build task CRUD',                 'status' => 'in_progress', 'priority' => 'high',   'assigned_to' => $alice->id],
            ['title' => 'Admin dashboard',                 'status' => 'in_review',   'priority' => 'medium', 'assigned_to' => $bob->id],
            ['title' => 'File uploads feature',            'status' => 'todo',        'priority' => 'medium', 'assigned_to' => $alice->id],
            ['title' => 'Write unit tests',                'status' => 'todo',        'priority' => 'low',    'assigned_to' => $bob->id],
            ['title' => 'Deploy to production',            'status' => 'todo',        'priority' => 'urgent', 'assigned_to' => $alice->id],
        ];

        foreach ($taskDefs as $i => $def) {
            Task::firstOrCreate(
                ['title' => $def['title'], 'project_id' => $project1->id],
                array_merge($def, [
                    'project_id' => $project1->id,
                    'created_by' => $alice->id,
                    'due_date'   => now()->addDays(rand(1, 30)),
                    'order'      => $i,
                    'estimated_hours' => rand(2, 16),
                ])
            );
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('   Admin: admin@taskflow.com / Admin@1234');
        $this->command->info('   User:  alice@taskflow.com / password');
        $this->command->info('   User:  bob@taskflow.com   / password');
    }
}
