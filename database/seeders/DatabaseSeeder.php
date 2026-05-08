<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Order matters — respect FK dependencies
        $this->call([
            RoleSeeder::class,            // 1. roles (no deps)
            DepartmentSeeder::class,      // 2. departments (no deps)
            EmploymentStatusSeeder::class,// 3. employment_statuses (no deps)
            PositionSeeder::class,        // 4. positions (needs departments)
            SettingsSeeder::class,        // 5. settings (no deps)
            TaxSeeder::class,             // 6. taxes (no deps)
            BpjsSeeder::class,            // 7. bpjs_configurations (no deps)
            SalaryComponentSeeder::class, // 8. salary_components (no deps)
            UserEmployeeSeeder::class,    // 9. users + employees + salaries (needs all above)
            AttendanceSeeder::class,      // 10. attendances (needs employees)
        ]);
    }
}
