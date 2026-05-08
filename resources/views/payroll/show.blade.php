@extends('layouts.app')
@section('title', $payroll->name . ' Payroll')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">{{ $payroll->name }}</h4>
        <small class="text-muted">{{ $payroll->start_date->format('d M') }} — {{ $payroll->end_date->format('d M Y') }}</small>
    </div>
    <div>
        @if(!$payroll->isFinalized())
        <form action="{{ route('payroll.process', $payroll) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Run payroll for {{ $payroll->name }}?')">
            @csrf
            <button class="btn btn-primary btn-sm">▶ Run Payroll</button>
        </form>
        @endif
        <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary btn-sm ms-1">← Back</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-auto">
        <span class="badge bg-lg bg-{{ $payroll->status === 'finalized' ? 'success' : 'secondary' }} p-2">
            Status: {{ strtoupper($payroll->status) }}
        </span>
    </div>
    @if($payroll->processed_at)
    <div class="col-auto text-muted small">
        Processed by {{ $payroll->processor?->name }} on {{ $payroll->processed_at->format('d M Y H:i') }}
    </div>
    @endif
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Payslips ({{ $payroll->payslips->count() }} employees)</span>
        @if($payroll->isFinalized())
        <a href="{{ route('reports.export', $payroll) }}" class="btn btn-success btn-sm">⬇ Export Excel</a>
        @endif
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Employee</th><th>Base Salary</th><th>Allowances</th>
                    <th>Overtime</th><th>Deductions</th><th class="text-success">Net Salary</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($payroll->payslips as $slip)
                <tr>
                    <td>{{ $slip->employee->name }}</td>
                    <td>Rp {{ number_format($slip->base_salary, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($slip->total_allowances + $slip->total_bonus, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($slip->overtime_pay, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($slip->total_deductions, 0, ',', '.') }}</td>
                    <td class="fw-bold text-success">Rp {{ number_format($slip->net_salary, 0, ',', '.') }}</td>
                    <td><span class="badge bg-{{ $slip->status === 'paid' ? 'success' : 'secondary' }}">{{ $slip->status }}</span></td>
                    <td><a href="{{ route('payslips.show', $slip) }}" class="btn btn-outline-info btn-sm">View</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted">No payslips. Run payroll first.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
