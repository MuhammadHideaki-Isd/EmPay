<?php

namespace App\Exports;

use App\Models\PayrollPeriod;
use App\Models\Payslip;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PayrollExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct(private readonly PayrollPeriod $period) {}

    public function collection()
    {
        return Payslip::where('payroll_period_id', $this->period->id)
            ->with(['employee.department', 'employee.position'])
            ->orderBy('id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIK',
            'Employee Name',
            'Department',
            'Position',
            'Base Salary',
            'Allowances',
            'Bonus',
            'Overtime Pay',
            'Gross Salary',
            'Late Penalty',
            'Tax (PPh21)',
            'BPJS Employee',
            'Total Deductions',
            'Net Salary',
            'Status',
        ];
    }

    public function map($payslip): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $payslip->employee->nik,
            $payslip->employee->name,
            $payslip->employee->department->name ?? '-',
            $payslip->employee->position->name ?? '-',
            (float) $payslip->base_salary,
            (float) $payslip->total_allowances,
            (float) $payslip->total_bonus,
            (float) $payslip->overtime_pay,
            $payslip->grossSalary(),
            (float) $payslip->late_penalty,
            (float) $payslip->tax_amount,
            (float) $payslip->bpjs_employee,
            (float) $payslip->total_deductions,
            (float) $payslip->net_salary,
            $payslip->status,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
