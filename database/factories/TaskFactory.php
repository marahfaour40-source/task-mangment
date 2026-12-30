<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'in_progress', 'completed', 'cancelled']);

        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'department_id' => Department::factory(),
            'created_by' => User::factory(),
            'assigned_to' => User::factory(),
            'priority' => fake()->randomElement(['urgent', 'high', 'medium', 'low']),
            'status' => $status,
            'due_date' => fake()->dateTimeBetween('now', '+2 months'),
            'completed_at' => $status === 'completed' ? now() : null,
        ];
    }
}