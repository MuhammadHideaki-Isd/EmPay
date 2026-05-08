<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Salary;
use App\Models\SalaryDetail;
use Illuminate\Database\Eloquent\Collection;

class EmployeeService
{
    public function __construct(private readonly AuditService $audit) {}

    /**
     * Create a new employee with initial salary.
     */
    public function create(array $data): Employee
    {
        $employee = Employee::create($data);
        $this->audit->logCreated($employee);

        return $employee;
    }

    /**
     * Update an employee's data.
     */
    public function update(Employee $employee, array $data): Employee
    {
        $original = $employee->toArray();
        $employee->update($data);
        $this->audit->logUpdated($employee, $original);

        return $employee->fresh();
    }

    /**
     * Soft-deactivate an employee (never delete from DB).
     */
    public function deactivate(Employee $employee): Employee
    {
        $original = $employee->toArray();
        $employee->update(['is_active' => false]);
        $this->audit->logUpdated($employee, $original);

        return $employee;
    }

    /**
     * Activate an employee.
     */
    public function activate(Employee $employee): Employee
    {
        $original = $employee->toArray();
        $employee->update(['is_active' => true]);
        $this->audit->logUpdated($employee, $original);

        return $employee;
    }

    /**
     * Set a new active salary for an employee (deactivates previous).
     */
    public function setSalary(Employee $employee, float $baseSalary, string $effectiveDate, array $components = []): Salary
    {
        // Deactivate old salaries
        Salary::where('employee_id', $employee->id)->update(['is_active' => false]);

        $salary = Salary::create([
            'employee_id' => $employee->id,
            'base_salary' => $baseSalary,
            'effective_date' => $effectiveDate,
            'is_active' => true,
        ]);

        // components: [['salary_component_id' => X, 'amount' => Y], ...]
        foreach ($components as $component) {
            SalaryDetail::create([
                'salary_id' => $salary->id,
                'salary_component_id' => $component['salary_component_id'],
                'amount' => $component['amount'],
            ]);
        }

        $this->audit->logCreated($salary);

        return $salary;
    }

    /**
     * Get the active salary for an employee.
     */
    public function getActiveSalary(Employee $employee): ?Salary
    {
        return Salary::where('employee_id', $employee->id)
            ->where('is_active', true)
            ->with('details.component')
            ->orderByDesc('effective_date')
            ->first();
    }

    /**
     * Get all active employees.
     */
    public function getActive(): Collection
    {
        return Employee::where('is_active', true)
            ->with(['department', 'position', 'employmentStatus', 'activeSalary'])
            ->orderBy('name')
            ->get();
    }
}
