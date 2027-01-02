<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use App\Models\Task;
use App\Models\TaskActivity;
use App\Models\TaskComment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 2 companies, 2 departments each = 4 departments
        $companies = Company::factory()->count(2)->create();
        $departments = collect();
        foreach ($companies as $company) {
            $departments = $departments->merge(
                Department::factory()->count(2)->create(['company_id' => $company->id])
            );
        }

        // 1 admin (password for every test account: "password")
        $admin = User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2 managers, one for each of the first two departments
        $managers = collect();
        foreach ($departments->take(2) as $i => $department) {
            $managers->push(User::factory()->create([
                'name' => 'Manager ' . ($i + 1),
                'email' => 'manager' . ($i + 1) . '@example.com',
                'password' => 'password',
                'role' => 'manager',
                'department_id' => $department->id,
                'is_active' => true,
            ]));
        }

        // 10 employees spread across the departments
        $employees = collect();
        for ($i = 0; $i < 10; $i++) {
            $employees->push(User::factory()->create([
                'name' => 'Employee ' . ($i + 1),
                'email' => 'employee' . ($i + 1) . '@example.com',
                'password' => 'password',
                'role' => 'employee',
                'department_id' => $departments[$i % $departments->count()]->id,
                'is_active' => true,
            ]));
        }

        // 1 suspended employee, used to test that suspended accounts cannot log in
        User::factory()->create([
            'name' => 'Suspended Employee',
            'email' => 'inactive@example.com',
            'password' => 'password',
            'role' => 'employee',
            'department_id' => $departments->first()->id,
            'is_active' => false,
        ]);

        // 30 tasks with different statuses and priorities
        for ($i = 0; $i < 30; $i++) {
            $assignee = $employees->random();

            // created by the manager of the same department, or by the admin if it has none
            $creator = $managers->firstWhere('department_id', $assignee->department_id) ?? $admin;

            $task = Task::factory()->create([
                'department_id' => $assignee->department_id,
                'created_by' => $creator->id,
                'assigned_to' => $assignee->id,
            ]);

            TaskActivity::create([
                'task_id' => $task->id,
                'user_id' => $task->created_by,
                'action' => 'created',
            ]);

            // random comments on some tasks
            if (fake()->boolean(70)) {
                TaskComment::factory()->count(fake()->numberBetween(1, 3))->create([
                    'task_id' => $task->id,
                    'user_id' => $assignee->id,
                ]);
            }
        }
    }
}