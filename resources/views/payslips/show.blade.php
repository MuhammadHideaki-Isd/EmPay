@extends('layouts.app')
@section('title', 'Payslip')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Payslip — {{ $payslip->payrollPeriod->name }}</h4>
    <div>
        <a href="{{ route('payslips.pdf', $payslip) }}" class="btn btn-danger btn-sm" target="_blank">Download PDF</a>
        <a href="{{ route('payslips.index') }}" class="btn btn-outline-secondary btn-sm ms-1">← Back</a>
    </div>
</div>

<div class="card" style="max-width:750px;">
    <div class="card-body">
        {{-- Header --}}
        <table class="table table-sm mb-3">
            <tr><th style="width:40%">Employee</th><td>{{ $payslip->employee->name }} ({{ $payslip->employee->nik }})</td></tr>
            <tr><th>Department</th><td>{{ $payslip->employee->department->name }}</td></tr>
            <tr><th>Position</th><td>{{ $payslip->employee->position->name }}</td></tr>
            <tr><th>Period</th><td>{{ $payslip->payrollPeriod->name }}</td></tr>
            <tr><th>Status</th><td><span class="badge bg-{{ $payslip->status === 'paid' ? 'success' : 'secondary' }}">{{ $payslip->status }}</span></td></tr>
        </table>

        <hr>

        {{-- Earnings --}}
        <h6>Earnings</h6>
        <table class="table table-sm">
            <tr><td>Base Salary</td><td class="text-end">Rp {{ number_format($payslip->base_salary, 0, ',', '.') }}</td></tr>
            @foreach($payslip->details->whereIn('type', ['allowance', 'bonus', 'overtime']) as $detail)
            <tr><td>{{ $detail->description }}</td><td class="text-end">Rp {{ number_format($detail->amount, 0, ',', '.') }}</td></tr>
            @endforeach
            <tr class="table-light fw-bold">
                <td>Gross Salary</td>
                <td class="text-end">Rp {{ number_format($payslip->grossSalary(), 0, ',', '.') }}</td>
            </tr>
        </table>

        {{-- Deductions --}}
        <h6>Deductions</h6>
        <table class="table table-sm">
            @foreach($payslip->details->whereIn('type', ['deduction', 'tax', 'bpjs', 'late_penalty']) as $detail)
            <tr><td>{{ $detail->description }}</td><td class="text-end text-danger">- Rp {{ number_format($detail->amount, 0, ',', '.') }}</td></tr>
            @endforeach
            <tr class="table-light fw-bold">
                <td>Total Deductions</td>
                <td class="text-end text-danger">- Rp {{ number_format($payslip->total_deductions, 0, ',', '.') }}</td>
            </tr>
        </table>

        <hr>

        {{-- Net --}}
        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
            <strong class="fs-5">Net Salary</strong>
            <strong class="fs-5 text-success">Rp {{ number_format($payslip->net_salary, 0, ',', '.') }}</strong>
        </div>
    </div>
</div>
@endsection
