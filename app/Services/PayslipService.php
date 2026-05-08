<?php

namespace App\Services;

use App\Models\Payslip;
use App\Models\PayrollPeriod;
use App\Exports\PayrollExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PayslipService
{
    /**
     * Stream a PDF payslip for download.
     */
    public function exportPDF(Payslip $payslip): Response
    {
        $payslip->load(['employee.department', 'employee.position', 'payrollPeriod', 'details']);

        $pdf = Pdf::loadView('pdf.payslip', compact('payslip'));

        return $pdf->download("payslip-{$payslip->employee->nik}-{$payslip->payrollPeriod->name}.pdf");
    }

    /**
     * Export the full payroll period summary to Excel.
     */
    public function exportExcel(PayrollPeriod $period): BinaryFileResponse
    {
        $filename = "payroll-{$period->month}-{$period->year}.xlsx";

        return Excel::download(new PayrollExport($period), $filename);
    }
}
