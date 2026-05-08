@extends('layouts.app')
@section('title', 'Attendance')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Attendance</h4>
    @if(auth()->user()->isAdmin() || auth()->user()->isHR())
    <a href="{{ route('attendances.create') }}" class="btn btn-primary btn-sm">+ Record</a>
    @endif
</div>

{{-- Month/Year filter --}}
<form class="row g-2 mb-3" method="GET">
    @if(auth()->user()->isAdmin() || auth()->user()->isHR())
    <div class="col-auto">
        <select name="employee_id" class="form-select form-select-sm">
            <option value="">Select Employee</option>
            @foreach($employees as $emp)
                <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
            @endforeach
        </select>
    </div>
    @endif
    <div class="col-auto">
        <select name="month" class="form-select form-select-sm">
            @foreach(range(1, 12) as $m)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <select name="year" class="form-select form-select-sm">
            @foreach(range(now()->year - 1, now()->year) as $y)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
    </div>
</form>

@if($summary)
<div class="row g-2 mb-3">
    <div class="col-auto"><span class="badge bg-success p-2">Present: {{ $summary['present_days'] }}</span></div>
    <div class="col-auto"><span class="badge bg-warning text-dark p-2">Late: {{ $summary['late_count'] }}</span></div>
    <div class="col-auto"><span class="badge bg-danger p-2">Absent: {{ $summary['absent_count'] }}</span></div>
    <div class="col-auto"><span class="badge bg-info text-dark p-2">Leave: {{ $summary['leave_count'] }}</span></div>
    <div class="col-auto"><span class="badge bg-secondary p-2">Late Minutes: {{ $summary['total_late_minutes'] }}</span></div>
    <div class="col-auto"><span class="badge bg-primary p-2">Overtime: {{ $summary['total_overtime_minutes'] }} min</span></div>
</div>
@endif

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr><th>Date</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Late (min)</th><th>Overtime (min)</th><th>Notes</th></tr>
            </thead>
            <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->date->format('d M Y (D)') }}</td>
                    <td>
                        <span class="badge bg-{{ $record->status === 'present' ? 'success' : ($record->status === 'late' ? 'warning text-dark' : ($record->status === 'absent' ? 'danger' : 'info text-dark')) }}">
                            {{ $record->status }}
                        </span>
                    </td>
                    <td>{{ $record->check_in ?? '-' }}</td>
                    <td>{{ $record->check_out ?? '-' }}</td>
                    <td>{{ $record->late_minutes > 0 ? $record->late_minutes : '-' }}</td>
                    <td>{{ $record->overtime_minutes > 0 ? $record->overtime_minutes : '-' }}</td>
                    <td class="text-muted small">{{ $record->notes ?? '' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">No records found. Select an employee and month above.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
