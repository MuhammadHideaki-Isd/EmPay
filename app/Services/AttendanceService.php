<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AttendanceService
{
    /**
     * Record a check-in for an employee.
     */
    public function recordCheckIn(Employee $employee, string $date, string $checkInTime): Attendance
    {
        $deadline = Setting::get('checkin_deadline', '08:00');
        $checkIn = Carbon::parse($checkInTime);
        $deadlineTime = Carbon::parse($deadline);

        $lateMinutes = 0;
        $status = 'present';

        if ($checkIn->gt($deadlineTime)) {
            $lateMinutes = (int) $checkIn->diffInMinutes($deadlineTime);
            $status = 'late';
        }

        return Attendance::updateOrCreate(
            ['employee_id' => $employee->id, 'date' => $date],
            [
                'check_in' => $checkInTime,
                'status' => $status,
                'late_minutes' => $lateMinutes,
            ]
        );
    }

    /**
     * Record a check-out and compute overtime.
     */
    public function recordCheckOut(Employee $employee, string $date, string $checkOutTime): Attendance
    {
        $standardCheckOut = Setting::get('checkout_standard', '17:00');
        $checkOut = Carbon::parse($checkOutTime);
        $standardTime = Carbon::parse($standardCheckOut);

        $overtimeMinutes = 0;
        if ($checkOut->gt($standardTime)) {
            $overtimeMinutes = (int) $checkOut->diffInMinutes($standardTime);
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('date', $date)
            ->firstOrFail();

        $attendance->update([
            'check_out' => $checkOutTime,
            'overtime_minutes' => $overtimeMinutes,
        ]);

        return $attendance->fresh();
    }

    /**
     * Get attendance records for an employee in a given month/year.
     */
    public function getMonthlyAttendance(Employee $employee, int $month, int $year): Collection
    {
        return Attendance::where('employee_id', $employee->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date')
            ->get();
    }

    /**
     * Compute attendance summary for payroll: total present days, late, absent, overtime.
     */
    public function getSummary(Employee $employee, int $month, int $year): array
    {
        $records = $this->getMonthlyAttendance($employee, $month, $year);

        return [
            'present_days' => $records->whereIn('status', ['present', 'late'])->count(),
            'late_count' => $records->where('status', 'late')->count(),
            'absent_count' => $records->where('status', 'absent')->count(),
            'leave_count' => $records->where('status', 'leave')->count(),
            'total_late_minutes' => (int) $records->sum('late_minutes'),
            'total_overtime_minutes' => (int) $records->sum('overtime_minutes'),
        ];
    }

    /**
     * Mark a date range as leave (after approval).
     */
    public function markAsLeave(Employee $employee, string $startDate, string $endDate): int
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $marked = 0;

        while ($start->lte($end)) {
            if (! $start->isWeekend()) {
                Attendance::updateOrCreate(
                    ['employee_id' => $employee->id, 'date' => $start->format('Y-m-d')],
                    ['status' => 'leave', 'late_minutes' => 0, 'overtime_minutes' => 0]
                );
                $marked++;
            }
            $start->addDay();
        }

        return $marked;
    }
}
