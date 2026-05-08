<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Human Resources', 'description' => 'HR & Recruitment'],
            ['name' => 'Finance', 'description' => 'Accounting & Finance'],
            ['name' => 'Information Technology', 'description' => 'IT & Software Development'],
            ['name' => 'Operations', 'description' => 'Business Operations'],
            ['name' => 'Marketing', 'description' => 'Marketing & Sales'],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(['name' => $dept['name']], $dept);
        }
    }
}
