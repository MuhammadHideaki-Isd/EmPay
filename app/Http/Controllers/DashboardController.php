<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\PayrollPeriod;
use App\Models\Payslip;
use App\Models\Salary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // ─────────────────────────────────────────────
        // EMPLOYEE DASHBOARD
        // ─────────────────────────────────────────────
        if ($user->isEmployee()) {
            $employee = $user->employee;
            $payslips = $employee
                ?->payslips()->with('payrollPeriod')->latest()->take(6)->get()
                ?? collect();

            // Salary history (chronological)
            $salaryHistory = $payslips->reverse()->map(fn($p) => [
                'label' => $p->payrollPeriod?->name ?? 'N/A',
                'value' => (float) $p->net_salary,
            ])->values();

            // Overtime history (monthly hours)
            $overtimeHistory = $payslips->reverse()->map(fn($p) => [
                'label' => $p->payrollPeriod?->name ?? 'N/A',
                'value' => (float) $p->overtime_pay,
            ])->values();

            // Deduction breakdown from latest payslip
            $latestPayslip  = $payslips->first();
            $deductionBreakdown = $latestPayslip ? [
                'Tax (PPh21)'   => (float) $latestPayslip->tax_amount,
                'BPJS Employee' => (float) $latestPayslip->bpjs_employee,
                'Late Penalty'  => (float) $latestPayslip->late_penalty,
            ] : collect();

            // Monthly attendance (this month)
            $attendance = $employee
                ?->attendances()
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->get() ?? collect();

            $attendanceStats = [
                'present' => $attendance->where('status', 'present')->count(),
                'late'    => $attendance->where('status', 'late')->count(),
                'absent'  => $attendance->where('status', 'absent')->count(),
            ];

            // Monthly work hours (overtime_minutes per month from attendances, last 6 months)
            $workHours = Attendance::where('employee_id', $employee?->id)
                ->where('date', '>=', now()->subMonths(6)->startOfMonth())
                ->select(
                    DB::raw("DATE_FORMAT(date, '%Y-%m') as month"),
                    DB::raw('SUM(overtime_minutes) as total_ot_minutes'),
                    DB::raw('COUNT(*) * 8 as total_regular_hours') // 8h/day estimate
                )
                ->groupBy('month')
                ->orderBy('month')
                ->get();

            // Leave balance — approved leaves this year by type
            $leaveUsed = Leave::where('employee_id', $employee?->id)
                ->where('status', 'approved')
                ->whereYear('start_date', now()->year)
                ->select('leave_type', DB::raw('SUM(total_days) as used'))
                ->groupBy('leave_type')
                ->get()
                ->mapWithKeys(fn($l) => [ucfirst($l->leave_type) => (int) $l->used]);

            return view('dashboard.index', compact(
                'user', 'payslips',
                'salaryHistory', 'overtimeHistory', 'deductionBreakdown',
                'attendanceStats', 'workHours', 'leaveUsed'
            ));
        }

        // ─────────────────────────────────────────────
        // ADMIN / HR DASHBOARD
        // ─────────────────────────────────────────────
        $stats = [
            'total_employees'   => Employee::where('is_active', true)->count(),
            'pending_leaves'    => Leave::where('status', 'pending')->count(),
            'payroll_periods'   => PayrollPeriod::count(),
            'finalized_periods' => PayrollPeriod::where('status', 'finalized')->count(),
        ];

        $recentPeriods = PayrollPeriod::latest()->take(5)->get();
        $recentAudit   = AuditLog::with('user')->latest()->take(10)->get();

        // Payroll trend — last 6 periods
        $periods = PayrollPeriod::latest()->take(6)->get()->reverse()->values();
        $payrollTrend = $periods->map(fn($p) => [
            'label' => $p->name,
            'value' => (float) Payslip::where('payroll_period_id', $p->id)->sum('net_salary'),
        ]);

        // Overtime cost per period (last 6)
        $overtimeTrend = $periods->map(fn($p) => [
            'label' => $p->name,
            'value' => (float) Payslip::where('payroll_period_id', $p->id)->sum('overtime_pay'),
        ]);

        // Department salary distribution (latest period)
        $latestPeriod     = PayrollPeriod::latest()->first();
        $deptDistribution = collect();
        if ($latestPeriod) {
            $deptDistribution = Payslip::with('employee.department')
                ->where('payroll_period_id', $latestPeriod->id)
                ->get()
                ->groupBy(fn($ps) => $ps->employee?->department?->name ?? 'Unassigned')
                ->map(fn($group) => (float) $group->sum('net_salary'));
        }

        // Employee growth — last 6 months by join_date
        $growth = Employee::select(
                DB::raw("DATE_FORMAT(join_date, '%Y-%m') as month"),
                DB::raw('count(*) as total')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->take(6)
            ->get()
            ->reverse()
            ->values();

        // ─── HR-specific charts ───────────────────────
        $attendanceSummary = null;
        $leaveStats        = null;
        $overtimeMonthly   = null;
        $deductionSummary  = null;
        $salaryRanges      = null;
        $recruitmentTrend  = null;

        if ($user->isHR() || $user->isAdmin()) {
            // Attendance summary last 7 days
            $attendances = Attendance::where('date', '>=', now()->subDays(7))->get();
            $attendanceSummary = [
                'present' => $attendances->where('status', 'present')->count(),
                'late'    => $attendances->where('status', 'late')->count(),
                'absent'  => $attendances->where('status', 'absent')->count(),
            ];

            // Leave type statistics
            $leaveStats = Leave::select('leave_type', DB::raw('count(*) as total'))
                ->groupBy('leave_type')
                ->get()
                ->mapWithKeys(fn($l) => [ucfirst($l->leave_type) => $l->total]);

            // Overtime monitoring — total overtime_minutes per last 7 days
            $overtimeMonthly = Attendance::where('date', '>=', now()->subDays(7))
                ->select(
                    DB::raw("DATE_FORMAT(date, '%m/%d') as day"),
                    DB::raw('SUM(overtime_minutes) as total_minutes')
                )
                ->groupBy('day')
                ->orderBy('day')
                ->get();

            // Payroll deduction breakdown (aggregated from latest period)
            if ($latestPeriod) {
                $deductionSummary = Payslip::where('payroll_period_id', $latestPeriod->id)
                    ->select(
                        DB::raw('SUM(tax_amount) as tax'),
                        DB::raw('SUM(bpjs_employee) as bpjs_ee'),
                        DB::raw('SUM(bpjs_employer) as bpjs_er'),
                        DB::raw('SUM(late_penalty) as late_pen')
                    )
                    ->first();
            }

            // Salary range distribution — bucket active salaries
            $salaries = Salary::where('is_active', true)->pluck('base_salary')->map(fn($s) => (float) $s);
            $ranges   = ['< 5M' => 0, '5–10M' => 0, '10–15M' => 0, '15–20M' => 0, '> 20M' => 0];
            foreach ($salaries as $s) {
                $m = $s / 1_000_000;
                if ($m < 5)       $ranges['< 5M']++;
                elseif ($m < 10)  $ranges['5–10M']++;
                elseif ($m < 15)  $ranges['10–15M']++;
                elseif ($m < 20)  $ranges['15–20M']++;
                else              $ranges['> 20M']++;
            }
            $salaryRanges = $ranges;

            // Recruitment trend — employees joined per month (last 12 months)
            $recruitmentTrend = Employee::select(
                    DB::raw("DATE_FORMAT(join_date, '%Y-%m') as month"),
                    DB::raw('count(*) as total')
                )
                ->where('join_date', '>=', now()->subYear()->startOfMonth())
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        }

        return view('dashboard.index', compact(
            'user', 'stats', 'recentPeriods', 'recentAudit',
            'payrollTrend', 'overtimeTrend', 'deptDistribution', 'growth',
            'attendanceSummary', 'leaveStats',
            'overtimeMonthly', 'deductionSummary', 'salaryRanges', 'recruitmentTrend'
        ));
    }
}

