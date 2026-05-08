<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Services\PayrollService;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function __construct(private readonly PayrollService $payrollService) {}

    public function index()
    {
        $periods = PayrollPeriod::with('processor')->latest()->paginate(15);

        return view('payroll.index', compact('periods'));
    }

    public function create()
    {
        return view('payroll.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:2050',
        ]);

        $name = date('F Y', mktime(0, 0, 0, $data['month'], 1, $data['year']));

        PayrollPeriod::create([
            'name' => $name,
            'month' => $data['month'],
            'year' => $data['year'],
            'start_date' => "{$data['year']}-{$data['month']}-01",
            'end_date' => date('Y-m-t', mktime(0, 0, 0, $data['month'], 1, $data['year'])),
            'status' => 'draft',
        ]);

        return redirect()->route('payroll.index')
            ->with('success', "Payroll period '{$name}' created.");
    }

    public function show(PayrollPeriod $payroll)
    {
        $payroll->load(['payslips.employee', 'processor']);

        return view('payroll.show', compact('payroll'));
    }

    /**
     * Run payroll processing for the selected period.
     */
    public function process(PayrollPeriod $payroll)
    {
        if ($payroll->isFinalized()) {
            return back()->with('error', 'This payroll period is already finalized.');
        }

        $this->payrollService->processPayroll($payroll);

        return redirect()->route('payroll.show', $payroll)
            ->with('success', 'Payroll processed successfully. Payslips have been generated.');
    }
}
