<?php

namespace Database\Factories;

use App\Models\EmploymentStatus;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Get random department and position
        $employment_status = EmploymentStatus::inRandomOrder()->first();
        $department = Department::inRandomOrder()->first();
        $position = Position::inRandomOrder()->first();
        
        return [
            'employee_name' => fake()->name(),
            'department_id' => $department ? $department->id : null,
            'position_id' => $position ? $position->id : null,
            'hire_date' => fake()->dateTimeBetween('2010-01-01', '2025-10-31'),
            'employment_status_id' => $employment_status ? $employment_status->id : null,
            'photo' => null,
        ];
    }
}