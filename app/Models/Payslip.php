<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payslip extends Model
{
    protected $fillable = [
        'payroll_period_id', 'employee_id',
        'base_salary', 'total_allowances', 'total_bonus', 'overtime_pay',
        'late_penalty', 'tax_amount', 'bpjs_employee', 'bpjs_employer',
        'total_deductions', 'net_salary', 'status', 'notes',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_bonus' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'late_penalty' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'bpjs_employee' => 'decimal:2',
        'bpjs_employer' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    public function payrollPeriod(): BelongsTo
    {
        return $this->belongsTo(PayrollPeriod::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(PayslipDetail::class);
    }

    public function grossSalary(): float
    {
        return (float) ($this->base_salary + $this->total_allowances + $this->total_bonus + $this->overtime_pay);
    }
}
