<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Services\AuditService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct(private readonly AuditService $audit) {}

    public function index()
    {
        $departments = Department::withCount('employees')->orderBy('name')->paginate(20);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:departments,name',
            'description' => 'nullable|string',
        ]);

        $department = Department::create($data);
        $this->audit->logCreated($department);

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'name' => "required|string|max:100|unique:departments,name,{$department->id}",
            'description' => 'nullable|string',
        ]);

        $original = $department->toArray();
        $department->update($data);
        $this->audit->logUpdated($department, $original);

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $this->audit->logDeleted($department);
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
