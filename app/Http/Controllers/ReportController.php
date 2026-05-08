<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Services\PayslipService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private readonly PayslipService $payslipService) {}

    public function index()
    {
        $periods = PayrollPeriod::where('status', 'finalized')->orderByDesc('year')->orderByDesc('month')->get();

        return view('reports.index', compact('periods'));
    }

    public function exportExcel(PayrollPeriod $period)
    {
        return $this->payslipService->exportExcel($period);
    }
}
