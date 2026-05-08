<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip — {{ $payslip->payrollPeriod->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; padding: 30px; }
        .header { border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 15px; }
        .header h1 { font-size: 18px; color: #1a1a1a; }
        .header p { font-size: 10px; color: #666; }
        .payslip-title { text-align: center; font-size: 14px; font-weight: bold; margin: 15px 0; text-transform: uppercase; letter-spacing: 1px; }
        .info-grid { display: table; width: 100%; margin-bottom: 15px; }
        .info-col { display: table-cell; width: 50%; vertical-align: top; }
        .info-col table { width: 100%; }
        .info-col td { padding: 3px 6px; }
        .info-col td:first-child { font-weight: bold; width: 45%; }
        table.lines { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.lines th { background: #f0f0f0; border: 1px solid #ccc; padding: 5px 8px; text-align: left; font-size: 10px; }
        table.lines td { border: 1px solid #ddd; padding: 5px 8px; }
        table.lines tr.total td { font-weight: bold; background: #f8f8f8; }
        table.lines td.amount { text-align: right; font-family: monospace; }
        .net { border: 2px solid #333; padding: 10px 15px; margin-top: 10px; display: flex; justify-content: space-between; }
        .net .label { font-weight: bold; font-size: 13px; }
        .net .value { font-weight: bold; font-size: 13px; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #888; }
        .section-title { font-weight: bold; font-size: 11px; margin: 10px 0 4px; text-transform: uppercase; color: #555; }
    </style>
</head>
<body>

<div class="header">
    <h1>{{ \App\Models\Setting::get('company_name', 'PT EmpPay Indonesia') }}</h1>
    <p>{{ \App\Models\Setting::get('company_address', '') }}</p>
</div>

<div class="payslip-title">Payslip — {{ $payslip->payrollPeriod->name }}</div>

<div class="info-grid">
    <div class="info-col">
        <table>
            <tr><td>Employee</td><td>: {{ $payslip->employee->name }}</td></tr>
            <tr><td>NIK</td><td>: {{ $payslip->employee->nik }}</td></tr>
            <tr><td>Department</td><td>: {{ $payslip->employee->department->name }}</td></tr>
            <tr><td>Position</td><td>: {{ $payslip->employee->position->name }}</td></tr>
        </table>
    </div>
    <div class="info-col">
        <table>
            <tr><td>Period</td><td>: {{ $payslip->payrollPeriod->name }}</td></tr>
            <tr><td>Status</td><td>: {{ strtoupper($payslip->status) }}</td></tr>
            <tr><td>Bank</td><td>: {{ $payslip->employee->bank_name ?? '-' }}</td></tr>
            <tr><td>Account</td><td>: {{ $payslip->employee->bank_account ?? '-' }}</td></tr>
        </table>
    </div>
</div>

<div class="section-title">Earnings</div>
<table class="lines">
    <thead>
        <tr><th>Description</th><th style="text-align:right">Amount (Rp)</th></tr>
    </thead>
    <tbody>
        <tr><td>Base Salary</td><td class="amount">{{ number_format($payslip->base_salary, 0, ',', '.') }}</td></tr>
        @foreach($payslip->details->whereIn('type', ['allowance', 'bonus', 'overtime']) as $detail)
        <tr><td>{{ $detail->description }}</td><td class="amount">{{ number_format($detail->amount, 0, ',', '.') }}</td></tr>
        @endforeach
        <tr class="total">
            <td>Gross Salary</td>
            <td class="amount">{{ number_format($payslip->grossSalary(), 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

<div class="section-title">Deductions</div>
<table class="lines">
    <thead>
        <tr><th>Description</th><th style="text-align:right">Amount (Rp)</th></tr>
    </thead>
    <tbody>
        @foreach($payslip->details->whereIn('type', ['deduction', 'tax', 'bpjs', 'late_penalty']) as $detail)
        <tr><td>{{ $detail->description }}</td><td class="amount">{{ number_format($detail->amount, 0, ',', '.') }}</td></tr>
        @endforeach
        <tr class="total">
            <td>Total Deductions</td>
            <td class="amount">{{ number_format($payslip->total_deductions, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

<table style="width:100%; border-collapse:collapse; margin-top:10px; border: 2px solid #333;">
    <tr>
        <td style="padding:10px 15px; font-weight:bold; font-size:13px;">NET SALARY</td>
        <td style="padding:10px 15px; font-weight:bold; font-size:13px; text-align:right;">
            Rp {{ number_format($payslip->net_salary, 0, ',', '.') }}
        </td>
    </tr>
</table>

<div class="footer">
    Generated on {{ now()->format('d M Y H:i') }} | EmpPay Payroll System
</div>

</body>
</html>
