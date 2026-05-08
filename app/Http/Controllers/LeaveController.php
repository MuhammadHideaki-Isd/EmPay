<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Leave;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function __construct(private readonly AttendanceService $attendanceService) {}

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isEmployee()) {
            $leaves = $user->employee?->leaves()->latest()->paginate(10) ?? collect();
        } else {
            $leaves = Leave::with(['employee', 'approver'])->latest()->paginate(20);
        }

        return view('leaves.index', compact('leaves'));
    }

    public function create(Request $request)
    {
        $employees = $request->user()->isEmployee()
            ? collect([$request->user()->employee])
            : Employee::where('is_active', true)->orderBy('name')->get();

        return view('leaves.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required|in:annual,sick,personal,unpaid',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        $start = \Carbon\Carbon::parse($data['start_date']);
        $end = \Carbon\Carbon::parse($data['end_date']);
        $totalDays = 0;
        $d = $start->copy();
        while ($d->lte($end)) {
            if (! $d->isWeekend()) {
                $totalDays++;
            }
            $d->addDay();
        }

        Leave::create(array_merge($data, ['total_days' => $totalDays, 'status' => 'pending']));

        return redirect()->route('leaves.index')
            ->with('success', 'Leave request submitted successfully.');
    }

    public function approve(Leave $leave)
    {
        $this->authorize('approve', $leave);

        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Mark attendance as leave
        $this->attendanceService->markAsLeave(
            $leave->employee,
            $leave->start_date->format('Y-m-d'),
            $leave->end_date->format('Y-m-d')
        );

        return back()->with('success', 'Leave approved.');
    }

    public function reject(Leave $leave)
    {
        $this->authorize('approve', $leave);

        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Leave rejected.');
    }
}
