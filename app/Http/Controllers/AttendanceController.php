<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(private readonly AttendanceService $attendanceService) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        if ($user->isEmployee()) {
            $employee = $user->employee;
            $records = $employee
                ? $this->attendanceService->getMonthlyAttendance($employee, $month, $year)
                : collect();
            $summary = $employee ? $this->attendanceService->getSummary($employee, $month, $year) : [];

            return view('attendances.index', compact('records', 'summary', 'month', 'year'));
        }

        // HR/Admin: see all employees
        $employees = Employee::where('is_active', true)->orderBy('name')->get();
        $selectedEmployee = null;
        $records = collect();
        $summary = [];

        if ($request->has('employee_id')) {
            $selectedEmployee = Employee::findOrFail($request->employee_id);
            $records = $this->attendanceService->getMonthlyAttendance($selectedEmployee, $month, $year);
            $summary = $this->attendanceService->getSummary($selectedEmployee, $month, $year);
        }

        return view('attendances.index', compact('employees', 'selectedEmployee', 'records', 'summary', 'month', 'year'));
    }

    public function create()
    {
        $employees = Employee::where('is_active', true)->orderBy('name')->get();

        return view('attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,leave,holiday',
            'notes' => 'nullable|string',
        ]);

        $employee = Employee::findOrFail($data['employee_id']);

        if ($data['check_in']) {
            $this->attendanceService->recordCheckIn($employee, $data['date'], $data['check_in']);
        }

        if ($data['check_out']) {
            $this->attendanceService->recordCheckOut($employee, $data['date'], $data['check_out']);
        }

        if (! $data['check_in'] && ! $data['check_out']) {
            Attendance::updateOrCreate(
                ['employee_id' => $employee->id, 'date' => $data['date']],
                ['status' => $data['status'], 'notes' => $data['notes'] ?? null]
            );
        }

        return redirect()->route('attendances.index')
            ->with('success', 'Attendance recorded successfully.');
    }
}
