<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\Position;
use App\Models\Role;
use App\Models\Salary;
use App\Models\SalaryComponent;
use App\Models\SalaryDetail;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $hrRole = Role::where('name', 'hr')->first();
        $employeeRole = Role::where('name', 'employee')->first();

        $hrDept = Department::where('name', 'Human Resources')->first();
        $itDept = Department::where('name', 'Information Technology')->first();
        $financeDept = Department::where('name', 'Finance')->first();
        $opsDept = Department::where('name', 'Operations')->first();
        $marketingDept = Department::where('name', 'Marketing')->first();

        $permanent = EmploymentStatus::where('name', 'permanent')->first();
        $contract = EmploymentStatus::where('name', 'contract')->first();

        $hrManager = Position::where('name', 'HR Manager')->first();
        $hrStaff = Position::where('name', 'HR Staff')->first();
        $seniorDev = Position::where('name', 'Senior Developer')->first();
        $juniorDev = Position::where('name', 'Junior Developer')->first();
        $accountant = Position::where('name', 'Accountant')->first();
        $opsStaff = Position::where('name', 'Operations Staff')->first();
        $marketingStaff = Position::where('name', 'Marketing Staff')->first();

        $transportAllowance = SalaryComponent::where('name', 'Transport Allowance')->first();
        $housingAllowance = SalaryComponent::where('name', 'Housing Allowance')->first();
        $mealAllowance = SalaryComponent::where('name', 'Meal Allowance')->first();

        // Admin user (no employee record)
        $admin = User::firstOrCreate(
            ['email' => 'admin@empay.test'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        // HR user
        $hrUser = User::firstOrCreate(
            ['email' => 'hr@empay.test'],
            [
                'name' => 'Siti Rahayu',
                'password' => Hash::make('password'),
                'role_id' => $hrRole->id,
                'is_active' => true,
            ]
        );

        $hrEmployee = Employee::firstOrCreate(
            ['nik' => 'EMP001'],
            [
                'user_id' => $hrUser->id,
                'name' => 'Siti Rahayu',
                'email' => 'hr@empay.test',
                'gender' => 'female',
                'join_date' => '2020-01-15',
                'department_id' => $hrDept->id,
                'position_id' => $hrManager->id,
                'employment_status_id' => $permanent->id,
                'is_active' => true,
            ]
        );
        $this->seedSalary($hrEmployee, 12000000, $transportAllowance, $housingAllowance, $mealAllowance, 500000, 1500000, 400000);

        // 5 employee users
        $employeeData = [
            ['email' => 'budi@empay.test', 'name' => 'Budi Santoso', 'nik' => 'EMP002', 'gender' => 'male', 'dept' => $itDept, 'pos' => $seniorDev, 'status' => $permanent, 'base' => 12000000, 'transport' => 750000, 'housing' => 2000000, 'meal' => 500000],
            ['email' => 'dewi@empay.test', 'name' => 'Dewi Lestari', 'nik' => 'EMP003', 'gender' => 'female', 'dept' => $itDept, 'pos' => $juniorDev, 'status' => $contract, 'base' => 7000000, 'transport' => 500000, 'housing' => 1000000, 'meal' => 400000],
            ['email' => 'ahmad@empay.test', 'name' => 'Ahmad Fauzi', 'nik' => 'EMP004', 'gender' => 'male', 'dept' => $financeDept, 'pos' => $accountant, 'status' => $permanent, 'base' => 7000000, 'transport' => 500000, 'housing' => 1000000, 'meal' => 400000],
            ['email' => 'rina@empay.test', 'name' => 'Rina Wati', 'nik' => 'EMP005', 'gender' => 'female', 'dept' => $opsDept, 'pos' => $opsStaff, 'status' => $permanent, 'base' => 5500000, 'transport' => 400000, 'housing' => 800000, 'meal' => 350000],
            ['email' => 'doni@empay.test', 'name' => 'Doni Prakoso', 'nik' => 'EMP006', 'gender' => 'male', 'dept' => $marketingDept, 'pos' => $marketingStaff, 'status' => $contract, 'base' => 5500000, 'transport' => 400000, 'housing' => 800000, 'meal' => 350000],
        ];

        foreach ($employeeData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role_id' => $employeeRole->id,
                    'is_active' => true,
                ]
            );

            $employee = Employee::firstOrCreate(
                ['nik' => $data['nik']],
                [
                    'user_id' => $user->id,
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'gender' => $data['gender'],
                    'join_date' => '2022-06-01',
                    'department_id' => $data['dept']->id,
                    'position_id' => $data['pos']->id,
                    'employment_status_id' => $data['status']->id,
                    'is_active' => true,
                ]
            );

            $this->seedSalary($employee, $data['base'], $transportAllowance, $housingAllowance, $mealAllowance, $data['transport'], $data['housing'], $data['meal']);
        }
    }

    private function seedSalary(Employee $employee, float $base, $transport, $housing, $meal, float $transportAmt, float $housingAmt, float $mealAmt): void
    {
        $salary = Salary::firstOrCreate(
            ['employee_id' => $employee->id, 'effective_date' => '2024-01-01'],
            ['base_salary' => $base, 'is_active' => true]
        );

        foreach ([
            [$transport, $transportAmt],
            [$housing, $housingAmt],
            [$meal, $mealAmt],
        ] as [$component, $amount]) {
            if ($component) {
                SalaryDetail::firstOrCreate(
                    ['salary_id' => $salary->id, 'salary_component_id' => $component->id],
                    ['amount' => $amount]
                );
            }
        }
    }
}
