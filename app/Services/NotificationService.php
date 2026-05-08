<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Payslip;
use App\Models\PayrollPeriod;
use App\Notifications\PayslipReady;

class NotificationService
{
    /**
     * Send a payslip-ready notification to an employee via their linked user account.
     */
    public function sendPayslipReady(Employee $employee, Payslip $payslip, PayrollPeriod $period): void
    {
        if ($employee->user) {
            $employee->user->notify(new PayslipReady($payslip, $period));
        }
    }
}
