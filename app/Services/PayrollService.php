<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Payslip;
use App\Models\PayslipDetail;
use App\Models\PayrollPeriod;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    public function __construct(
        private readonly AttendanceService $attendanceService,
        private readonly TaxService $taxService,
        private readonly BPJSService $bpjsService,
        private readonly PayslipService $payslipService,
        private readonly AuditService $audit,
        private readonly NotificationService $notificationService,
    ) {}

    /**
     * Process payroll for an entire period.
     * Steps: pull attendance → calculate → store payslips → notify.
     */
    public function processPayroll(PayrollPeriod $period): void
    {
        DB::transaction(function () use ($period) {
            $period->update(['status' => 'processing', 'processed_by' => auth()->id()]);

            $employees = Employee::where('is_active', true)
                ->with(['activeSalary.details.component'])
                ->get();

            foreach ($employees as $employee) {
                $payslip = $this->calculateEmployeePayroll($employee, $period);
                $this->audit->log('created', 'Payslip', $payslip->id, ['period' => $period->name]);
                $this->notificationService->sendPayslipReady($employee, $payslip, $period);
            }

            $period->update([
                'status' => 'finalized',
                'processed_at' => now(),
            ]);
        });
    }

    /**
     * Calculate payroll for a single employee in a period.
     * Formula: net = base + allowances + bonuses + overtime - late_penalty - tax - bpjs_employee
     */
    public function calculateEmployeePayroll(Employee $employee, PayrollPeriod $period): Payslip
    {
        // 1. Get active salary
        $salary = $employee->activeSalary;
        $baseSalary = $salary ? (float) $salary->base_salary : 0.0;

        // 2. Get attendance summary
        $attendance = $this->attendanceService->getSummary($employee, $period->month, $period->year);

        // 3. Calculate overtime pay
        $overtimePay = $this->calculateOvertimePay($baseSalary, $attendance['total_overtime_minutes']);

        // 4. Calculate late penalty
        $latePenalty = $this->calculateLatePenalty($attendance['total_late_minutes']);

        // 5. Collect allowances & bonuses
        $allowances = 0.0;
        $bonuses = 0.0;
        $componentDetails = [];

        if ($salary) {
            foreach ($salary->details as $detail) {
                $amount = (float) $detail->amount;
                if ($detail->component->type === 'allowance') {
                    $allowances += $amount;
                    $componentDetails[] = ['component' => $detail->component, 'type' => 'allowance', 'amount' => $amount];
                } elseif ($detail->component->type === 'bonus') {
                    $bonuses += $amount;
                    $componentDetails[] = ['component' => $detail->component, 'type' => 'bonus', 'amount' => $amount];
                }
            }
        }

        // 6. Calculate BPJS
        $grossForBpjs = $baseSalary + $allowances;
        $bpjs = $this->bpjsService->calculate($grossForBpjs);

        // 7. Calculate tax (PPh21) on gross
        $monthlyGross = $baseSalary + $allowances + $bonuses + $overtimePay;
        $taxAmount = $this->taxService->calculateMonthlyPPh21($monthlyGross);

        // 8. Totals
        $totalDeductions = $latePenalty + $taxAmount + $bpjs['employee_total'];
        $netSalary = $monthlyGross - $totalDeductions;

        // 9. Upsert payslip
        $payslip = Payslip::updateOrCreate(
            ['payroll_period_id' => $period->id, 'employee_id' => $employee->id],
            [
                'base_salary' => $baseSalary,
                'total_allowances' => $allowances,
                'total_bonus' => $bonuses,
                'overtime_pay' => $overtimePay,
                'late_penalty' => $latePenalty,
                'tax_amount' => $taxAmount,
                'bpjs_employee' => $bpjs['employee_total'],
                'bpjs_employer' => $bpjs['employer_total'],
                'total_deductions' => $totalDeductions,
                'net_salary' => $netSalary,
                'status' => 'confirmed',
            ]
        );

        // 10. Write line items
        PayslipDetail::where('payslip_id', $payslip->id)->delete();
        $this->writePayslipDetails($payslip, $componentDetails, $overtimePay, $latePenalty, $taxAmount, $bpjs);

        return $payslip;
    }

    /**
     * Calculate overtime pay based on configurable settings.
     * hourly_rate = base_salary / (working_days * working_hours)
     * overtime_pay = (overtime_minutes / 60) * hourly_rate * multiplier
     */
    private function calculateOvertimePay(float $baseSalary, int $overtimeMinutes): float
    {
        if ($overtimeMinutes <= 0 || $baseSalary <= 0) {
            return 0.0;
        }

        $workingDays = (int) Setting::get('working_days_per_month', 22);
        $workingHours = (int) Setting::get('working_hours_per_day', 8);
        $multiplier = (float) Setting::get('overtime_multiplier', 1.5);

        $hourlyRate = $baseSalary / ($workingDays * $workingHours);
        $overtimePay = ($overtimeMinutes / 60) * $hourlyRate * $multiplier;

        return round($overtimePay, 2);
    }

    /**
     * Calculate late penalty from configurable settings.
     * penalty = late_minutes * penalty_per_minute
     */
    private function calculateLatePenalty(int $lateMinutes): float
    {
        if ($lateMinutes <= 0) {
            return 0.0;
        }

        $penaltyPerMinute = (float) Setting::get('late_penalty_per_minute', 5000);

        return round($lateMinutes * $penaltyPerMinute, 2);
    }

    /**
     * Write detailed payslip line items.
     */
    private function writePayslipDetails(
        Payslip $payslip,
        array $componentDetails,
        float $overtimePay,
        float $latePenalty,
        float $taxAmount,
        array $bpjs
    ): void {
        // Component items (allowances, bonuses)
        foreach ($componentDetails as $item) {
            PayslipDetail::create([
                'payslip_id' => $payslip->id,
                'salary_component_id' => $item['component']->id,
                'description' => $item['component']->name,
                'type' => $item['type'],
                'amount' => $item['amount'],
            ]);
        }

        // Overtime
        if ($overtimePay > 0) {
            PayslipDetail::create([
                'payslip_id' => $payslip->id,
                'salary_component_id' => null,
                'description' => 'Overtime Pay',
                'type' => 'overtime',
                'amount' => $overtimePay,
            ]);
        }

        // Late penalty
        if ($latePenalty > 0) {
            PayslipDetail::create([
                'payslip_id' => $payslip->id,
                'salary_component_id' => null,
                'description' => 'Late Penalty',
                'type' => 'late_penalty',
                'amount' => $latePenalty,
            ]);
        }

        // Tax
        if ($taxAmount > 0) {
            PayslipDetail::create([
                'payslip_id' => $payslip->id,
                'salary_component_id' => null,
                'description' => 'PPh21 Tax',
                'type' => 'tax',
                'amount' => $taxAmount,
            ]);
        }

        // BPJS employee share
        foreach ($bpjs['breakdown'] as $type => $item) {
            if (in_array($type, ['kesehatan_employee', 'jht_employee']) && $item['amount'] > 0) {
                PayslipDetail::create([
                    'payslip_id' => $payslip->id,
                    'salary_component_id' => null,
                    'description' => $item['name'],
                    'type' => 'bpjs',
                    'amount' => $item['amount'],
                ]);
            }
        }
    }
}
