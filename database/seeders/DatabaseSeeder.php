<?php

namespace Database\Seeders;

use App\Models\EmploymentStatus;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Niño Apollo',
            'email' => 'ninoapollo@email.com',
            'password' => 'Apollo123'
        ]);

        $positions = ['Dean', 'Faculty', 'Staff'];

        foreach ($positions as $position) {
            Position::create([
                'name' => $position
            ]);
        }

        $departments = [
            'College of Computer Studies',
            'College of Engineering',
            'College of Business and Accountancy',
            'College of Arts and Sciences',
            'College of Teacher Education',
            'College of Hospitality and Tourism Management',
            'College of Criminal Justice Education'
        ];

        foreach ($departments as $department) {
            Department::create([
                'name' => $department
            ]);
        }

        $employment_statuses = ['Regular', 'Part-Time', 'Contractual'];

        foreach ($employment_statuses as $employment_status) {
            EmploymentStatus::create([
                'name' => $employment_status
            ]);
        }

        Employee::factory(20)->create();
    }
}
