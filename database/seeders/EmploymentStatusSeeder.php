<?php

namespace Database\Seeders;

use App\Models\EmploymentStatus;
use Illuminate\Database\Seeder;

class EmploymentStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'permanent', 'description' => 'Permanent full-time employee'],
            ['name' => 'contract', 'description' => 'Fixed-term contract employee'],
            ['name' => 'probation', 'description' => 'Employee on probation period'],
            ['name' => 'part_time', 'description' => 'Part-time employee'],
        ];

        foreach ($statuses as $status) {
            EmploymentStatus::firstOrCreate(['name' => $status['name']], $status);
        }
    }
}
