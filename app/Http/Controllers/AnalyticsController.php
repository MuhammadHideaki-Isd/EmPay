<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\PayrollPeriod;
use App\Models\Payslip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * SUPER ADMIN ANALYTICS
     */
    public function superAdmin(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Payroll Trend (Last 6 Periods)
        $periods = PayrollPeriod::latest()->take(6)->get()->reverse();
        $payrollTrend = [
            'labels' => $periods->pluck('name')->toArray(),
            'data' => $periods->map(function ($period) {
                return Payslip::where('payroll_period_id', $period->id)->sum('net_salary');
            })->toArray()
        ];

        // Department Salary Distribution (Current Period)
        $latestPeriod = PayrollPeriod::latest()->first();
        $distribution = [];
        if ($latestPeriod) {
            $payslips = Payslip::with('employee.department')
                ->where('payroll_period_id', $latestPeriod->id)
                ->get();
                
            $grouped = $payslips->groupBy(function ($payslip) {
                return $payslip->employee?->department?->name ?? 'Unassigned';
            });
            
            foreach ($grouped as $dept => $slips) {
                $distribution[$dept] = $slips->sum('net_salary');
            }
        }

        // Employee Growth
        $growth = Employee::select(DB::raw('DATE_FORMAT(join_date, "%Y-%m") as month'), DB::raw('count(*) as total'))
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->take(6)
            ->get()
            ->reverse();

        return response()->json([
            'payrollTrend' => $payrollTrend,
            'departmentDistribution' => [
                'labels' => array_keys($distribution),
                'data' => array_values($distribution),
            ],
            'employeeGrowth' => [
                'labels' => $growth->pluck('month')->toArray(),
                'data' => $growth->pluck('total')->toArray(),
            ]
        ]);
    }

    /**
     * HR ANALYTICS
     */
    public function hr(Request $request)
    {
        if (!$request->user()->isHR() && !$request->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Attendance Summary (Last 7 days)
        $attendances = Attendance::where('date', '>=', now()->subDays(7))->get();
        $attendanceSummary = [
            'present' => $attendances->where('status', 'present')->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'absent' => $attendances->where('status', 'absent')->count(),
        ];

        // Leave Statistics
        $leaves = Leave::select('leave_type', DB::raw('count(*) as total'))
            ->groupBy('leave_type')
            ->get();

        return response()->json([
            'attendanceSummary' => [
                'labels' => ['Present', 'Late', 'Absent'],
                'data' => [
                    $attendanceSummary['present'], 
                    $attendanceSummary['late'], 
                    $attendanceSummary['absent']
                ],
            ],
            'leaveStats' => [
                'labels' => $leaves->pluck('leave_type')->map(fn($t) => ucfirst($t))->toArray(),
                'data' => $leaves->pluck('total')->toArray(),
            ]
        ]);
    }

    /**
     * EMPLOYEE ANALYTICS
     */
    public function employee(Request $request)
    {
        if (!$request->user()->isEmployee()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $employee = $request->user()->employee;
        if (!$employee) {
            return response()->json(['error' => 'Employee record not found'], 404);
        }

        // Personal Salary History
        $payslips = $employee->payslips()->with('payrollPeriod')->latest()->take(6)->get()->reverse();
        
        // Attendance Performance (This month)
        $attendances = $employee->attendances()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->get();

        return response()->json([
            'salaryHistory' => [
                'labels' => $payslips->map(fn($p) => $p->payrollPeriod->name)->toArray(),
                'data' => $payslips->pluck('net_salary')->toArray(),
            ],
            'attendancePerformance' => [
                'labels' => ['Present', 'Late', 'Absent'],
                'data' => [
                    $attendances->where('status', 'present')->count(),
                    $attendances->where('status', 'late')->count(),
                    $attendances->where('status', 'absent')->count(),
                ]
            ]
        ]);
    }
}
