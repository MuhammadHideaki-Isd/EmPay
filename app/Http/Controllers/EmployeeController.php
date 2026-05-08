<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmploymentStatus;
use App\Models\Position;
use App\Services\EmployeeService;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(private readonly EmployeeService $employeeService) {}

    public function index()
    {
        $this->authorize('viewAny', Employee::class);

        $employees = Employee::with(['department', 'position', 'employmentStatus'])
            ->orderBy('name')
            ->paginate(20);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $this->authorize('create', Employee::class);

        $departments = Department::orderBy('name')->get();
        $positions = Position::with('department')->orderBy('name')->get();
        $statuses = EmploymentStatus::orderBy('name')->get();

        return view('employees.create', compact('departments', 'positions', 'statuses'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Employee::class);

        $data = $request->validate([
            'nik' => 'required|string|max:20|unique:employees,nik',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'join_date' => 'required|date',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'employment_status_id' => 'required|exists:employment_statuses,id',
            'bank_account' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:50',
            'npwp' => 'nullable|string|max:30',
        ]);

        $employee = $this->employeeService->create($data);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $this->authorize('view', $employee);

        $employee->load(['department', 'position', 'employmentStatus', 'activeSalary.details.component']);

        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $this->authorize('update', $employee);

        $departments = Department::orderBy('name')->get();
        $positions = Position::with('department')->orderBy('name')->get();
        $statuses = EmploymentStatus::orderBy('name')->get();

        return view('employees.edit', compact('employee', 'departments', 'positions', 'statuses'));
    }

    public function update(Request $request, Employee $employee)
    {
        $this->authorize('update', $employee);

        $data = $request->validate([
            'nik' => "required|string|max:20|unique:employees,nik,{$employee->id}",
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'gender' => 'required|in:male,female',
            'join_date' => 'required|date',
            'department_id' => 'required|exists:departments,id',
            'position_id' => 'required|exists:positions,id',
            'employment_status_id' => 'required|exists:employment_statuses,id',
            'bank_account' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:50',
            'npwp' => 'nullable|string|max:30',
        ]);

        $this->employeeService->update($employee, $data);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $this->authorize('delete', $employee);

        $this->employeeService->deactivate($employee);

        return redirect()->route('employees.index')
            ->with('success', 'Employee deactivated successfully.');
    }
}
