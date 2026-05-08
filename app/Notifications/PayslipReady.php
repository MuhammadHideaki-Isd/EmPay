<?php

namespace App\Notifications;

use App\Models\Payslip;
use App\Models\PayrollPeriod;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PayslipReady extends Notification
{
    use Queueable;

    public function __construct(
        public readonly Payslip $payslip,
        public readonly PayrollPeriod $period,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Payslip Ready',
            'message' => "Your payslip for {$this->period->name} is ready.",
            'payslip_id' => $this->payslip->id,
            'period_id' => $this->period->id,
            'period_name' => $this->period->name,
            'net_salary' => (float) $this->payslip->net_salary,
        ];
    }
}
