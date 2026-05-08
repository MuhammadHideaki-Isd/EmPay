<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            // HR
            ['department' => 'Human Resources', 'name' => 'HR Manager', 'base_salary' => 12000000],
            ['department' => 'Human Resources', 'name' => 'HR Staff', 'base_salary' => 6000000],
            // Finance
            ['department' => 'Finance', 'name' => 'Finance Manager', 'base_salary' => 13000000],
            ['department' => 'Finance', 'name' => 'Accountant', 'base_salary' => 7000000],
            // IT
            ['department' => 'Information Technology', 'name' => 'IT Manager', 'base_salary' => 15000000],
            ['department' => 'Information Technology', 'name' => 'Senior Developer', 'base_salary' => 12000000],
            ['department' => 'Information Technology', 'name' => 'Junior Developer', 'base_salary' => 7000000],
            // Operations
            ['department' => 'Operations', 'name' => 'Operations Manager', 'base_salary' => 11000000],
            ['department' => 'Operations', 'name' => 'Operations Staff', 'base_salary' => 5500000],
            // Marketing
            ['department' => 'Marketing', 'name' => 'Marketing Manager', 'base_salary' => 11000000],
            ['department' => 'Marketing', 'name' => 'Marketing Staff', 'base_salary' => 5500000],
        ];

        foreach ($positions as $posData) {
            $department = Department::where('name', $posData['department'])->first();
            if ($department) {
                Position::firstOrCreate(
                    ['name' => $posData['name'], 'department_id' => $department->id],
                    ['base_salary' => $posData['base_salary']]
                );
            }
        }
    }
}
