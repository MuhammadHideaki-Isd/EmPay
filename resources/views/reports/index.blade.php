@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<h4 class="mb-3">Payroll Reports</h4>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr><th>Period</th><th>Month/Year</th><th>Total Payslips</th><th>Export</th></tr>
            </thead>
            <tbody>
            @forelse($periods as $period)
                <tr>
                    <td>{{ $period->name }}</td>
                    <td>{{ $period->month }}/{{ $period->year }}</td>
                    <td>{{ $period->payslips->count() ?? '-' }}</td>
                    <td>
                        <a href="{{ route('reports.export', $period) }}" class="btn btn-success btn-sm">⬇ Excel</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">No finalized payroll periods to export.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
