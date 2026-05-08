<?php

namespace App\Http\Controllers;

use App\Models\Payslip;
use App\Services\PayslipService;
use Illuminate\Http\Request;

class PayslipController extends Controller
{
    public function __construct(private readonly PayslipService $payslipService) {}

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isEmployee()) {
            $payslips = $user->employee?->payslips()
                ->with('payrollPeriod')
                ->latest()
                ->paginate(12) ?? collect();
        } else {
            $payslips = Payslip::with(['employee', 'payrollPeriod'])
                ->latest()
                ->paginate(20);
        }

        return view('payslips.index', compact('payslips'));
    }

    public function show(Payslip $payslip)
    {
        $this->authorize('view', $payslip);

        $payslip->load(['employee.department', 'employee.position', 'payrollPeriod', 'details']);

        return view('payslips.show', compact('payslip'));
    }

    public function downloadPDF(Payslip $payslip)
    {
        $this->authorize('view', $payslip);

        return $this->payslipService->exportPDF($payslip);
    }
}
