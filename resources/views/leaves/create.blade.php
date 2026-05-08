@extends('layouts.app')
@section('title', 'Request Leave')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Request Leave</h4>
    <a href="{{ route('leaves.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>
<div class="card" style="max-width:500px;">
    <div class="card-body">
        <form action="{{ route('leaves.store') }}" method="POST">
            @csrf
            @if(count($employees) > 1)
            <div class="mb-3">
                <label class="form-label">Employee *</label>
                <select name="employee_id" class="form-select" required>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            @else
                <input type="hidden" name="employee_id" value="{{ $employees->first()?->id }}">
            @endif
            <div class="mb-3">
                <label class="form-label">Leave Type *</label>
                <select name="leave_type" class="form-select" required>
                    <option value="annual">Annual</option>
                    <option value="sick">Sick</option>
                    <option value="personal">Personal</option>
                    <option value="unpaid">Unpaid</option>
                </select>
            </div>
            <div class="row g-3 mb-3">
                <div class="col">
                    <label class="form-label">Start Date *</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                </div>
                <div class="col">
                    <label class="form-label">End Date *</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Reason</label>
                <textarea name="reason" class="form-control" rows="3">{{ old('reason') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Request</button>
        </form>
    </div>
</div>
@endsection
