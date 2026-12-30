<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name' => fake()->randomElement(['Engineering', 'Marketing', 'Sales', 'Human Resources', 'Finance', 'Support']),
            'description' => fake()->sentence(),
        ];
    }
}