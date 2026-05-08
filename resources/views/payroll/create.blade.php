@extends('layouts.app')
@section('title', 'Create Payroll Period')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Create Payroll Period</h4>
    <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary btn-sm">← Back</a>
</div>

<div class="card" style="max-width:400px;">
    <div class="card-body">
        <form action="{{ route('payroll.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Month *</label>
                <select name="month" class="form-select" required>
                    <option value="">Select Month</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ old('month') == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$m,1)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Year *</label>
                <select name="year" class="form-select" required>
                    @foreach(range(now()->year - 1, now()->year + 1) as $y)
                        <option value="{{ $y }}" {{ old('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Create Period</button>
        </form>
    </div>
</div>
@endsection
