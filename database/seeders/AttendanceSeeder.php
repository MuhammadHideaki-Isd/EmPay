<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::where('is_active', true)->get();
        $year = now()->year;
        $month = now()->month;

        // Seed all working days of current month up to yesterday
        $date = Carbon::create($year, $month, 1);
        $yesterday = now()->subDay()->startOfDay();

        while ($date->lte($yesterday)) {
            // Skip weekends
            if ($date->isWeekend()) {
                $date->addDay();
                continue;
            }

            foreach ($employees as $employee) {
                // Randomize attendance: 90% present, 5% absent, 5% late
                $rand = rand(1, 100);

                if ($rand <= 5) {
                    // Absent
                    Attendance::firstOrCreate(
                        ['employee_id' => $employee->id, 'date' => $date->format('Y-m-d')],
                        ['status' => 'absent', 'late_minutes' => 0, 'overtime_minutes' => 0]
                    );
                } elseif ($rand <= 10) {
                    // Late (10-45 minutes late)
                    $lateMinutes = rand(10, 45);
                    $checkIn = Carbon::parse('08:00')->addMinutes($lateMinutes)->format('H:i:s');
                    $hasOvertime = rand(0, 1);
                    $overtimeMinutes = $hasOvertime ? rand(30, 120) : 0;
                    $checkOut = Carbon::parse('17:00')->addMinutes($overtimeMinutes)->format('H:i:s');

                    Attendance::firstOrCreate(
                        ['employee_id' => $employee->id, 'date' => $date->format('Y-m-d')],
                        [
                            'check_in' => $checkIn,
                            'check_out' => $checkOut,
                            'status' => 'late',
                            'late_minutes' => $lateMinutes,
                            'overtime_minutes' => $overtimeMinutes,
                        ]
                    );
                } else {
                    // Present (on time, possibly overtime)
                    $checkIn = Carbon::parse('07:30')->addMinutes(rand(0, 30))->format('H:i:s');
                    $hasOvertime = rand(0, 1);
                    $overtimeMinutes = $hasOvertime ? rand(30, 120) : 0;
                    $checkOut = Carbon::parse('17:00')->addMinutes($overtimeMinutes)->format('H:i:s');

                    Attendance::firstOrCreate(
                        ['employee_id' => $employee->id, 'date' => $date->format('Y-m-d')],
                        [
                            'check_in' => $checkIn,
                            'check_out' => $checkOut,
                            'status' => 'present',
                            'late_minutes' => 0,
                            'overtime_minutes' => $overtimeMinutes,
                        ]
                    );
                }
            }

            $date->addDay();
        }
    }
}
