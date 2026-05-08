@extends('layouts.app')
@section('title', 'Leaves')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Leave Requests</h4>
    <a href="{{ route('leaves.create') }}" class="btn btn-primary btn-sm">+ New Request</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    @if(!auth()->user()->isEmployee())<th>Employee</th>@endif
                    <th>Type</th><th>Start</th><th>End</th><th>Days</th><th>Status</th>
                    @if(auth()->user()->isAdmin() || auth()->user()->isHR())<th>Actions</th>@endif
                </tr>
            </thead>
            <tbody>
            @forelse($leaves as $leave)
                <tr>
                    @if(!auth()->user()->isEmployee())<td>{{ $leave->employee->name }}</td>@endif
                    <td>{{ $leave->leave_type }}</td>
                    <td>{{ $leave->start_date->format('d M Y') }}</td>
                    <td>{{ $leave->end_date->format('d M Y') }}</td>
                    <td>{{ $leave->total_days }}</td>
                    <td>
                        <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning text-dark') }}">
                            {{ $leave->status }}
                        </span>
                    </td>
                    @if(auth()->user()->isAdmin() || auth()->user()->isHR())
                    <td>
                        @if($leave->status === 'pending')
                        <form action="{{ route('leaves.approve', $leave) }}" method="POST" class="d-inline">
                            @csrf <button type="submit" class="btn btn-success btn-sm">Approve</button>
                        </form>
                        <form action="{{ route('leaves.reject', $leave) }}" method="POST" class="d-inline">
                            @csrf <button type="submit" class="btn btn-outline-danger btn-sm">Reject</button>
                        </form>
                        @endif
                    </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">No leave requests.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $leaves->links() }}</div>
@endsection
