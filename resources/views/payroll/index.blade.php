@extends('layouts.app')
@section('title', 'Payroll Periods')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Payroll Periods</h3>
        <p class="text-secondary mb-0">Manage and process salary periods.</p>
    </div>
    <a href="{{ route('payroll.create') }}" class="btn btn-primary btn-sm">New Period</a>
</div>

<div class="card border-0" style="box-shadow: 0 4px 24px rgba(0,0,0,0.02); border: 1px solid var(--border-color);">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead style="background: var(--bg-color);">
                <tr>
                    <th class="px-4">Period</th><th>Start</th><th>End</th><th>Status</th><th>Processed By</th><th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($periods as $period)
                <tr>
                    <td class="px-4 align-middle fw-medium">{{ $period->name }}</td>
                    <td class="align-middle text-secondary">{{ $period->start_date->format('d M Y') }}</td>
                    <td class="align-middle text-secondary">{{ $period->end_date->format('d M Y') }}</td>
                    <td class="align-middle">
                        <span class="badge bg-{{ $period->status === 'finalized' ? 'success' : ($period->status === 'processing' ? 'warning' : 'secondary') }}">
                            {{ $period->status }}
                        </span>
                    </td>
                    <td class="align-middle text-secondary">{{ $period->processor?->name ?? '-' }}</td>
                    <td class="text-end px-4 align-middle">
                        <a href="{{ route('payroll.show', $period) }}" class="btn btn-outline-secondary btn-sm">View</a>
                        @if(!$period->isFinalized())
                        <form action="{{ route('payroll.process', $period) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Process payroll for {{ $period->name }}?')">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm ms-1">Run</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No payroll periods. Create one above.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $periods->links() }}</div>
@endsection
