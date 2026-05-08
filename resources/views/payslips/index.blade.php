@extends('layouts.app')
@section('title', 'Payslips')
@section('content')
<h4 class="mb-3">Payslips</h4>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    @if(!auth()->user()->isEmployee())<th>Employee</th>@endif
                    <th>Period</th><th>Net Salary</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($payslips as $slip)
                <tr>
                    @if(!auth()->user()->isEmployee())
                        <td>{{ $slip->employee->name }}</td>
                    @endif
                    <td>{{ $slip->payrollPeriod->name }}</td>
                    <td>Rp {{ number_format($slip->net_salary, 0, ',', '.') }}</td>
                    <td><span class="badge bg-{{ $slip->status === 'paid' ? 'success' : 'secondary' }}">{{ $slip->status }}</span></td>
                    <td>
                        <a href="{{ route('payslips.show', $slip) }}" class="btn btn-outline-info btn-sm">View</a>
                        <a href="{{ route('payslips.pdf', $slip) }}" class="btn btn-outline-danger btn-sm">PDF</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">No payslips found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $payslips->links() }}</div>
@endsection
