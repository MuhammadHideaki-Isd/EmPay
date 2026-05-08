@extends('layouts.app')
@section('title', 'Employee: ' . $employee->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ $employee->name }}</h4>
    <div>
        @can('update', $employee)
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
        @endcan
        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary btn-sm ms-1">← Back</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Personal Information</div>
            <table class="table table-sm mb-0">
                <tr><th style="width:40%">NIK</th><td>{{ $employee->nik }}</td></tr>
                <tr><th>Email</th><td>{{ $employee->email }}</td></tr>
                <tr><th>Phone</th><td>{{ $employee->phone ?? '-' }}</td></tr>
                <tr><th>Gender</th><td>{{ ucfirst($employee->gender) }}</td></tr>
                <tr><th>Birth Date</th><td>{{ $employee->birth_date?->format('d M Y') ?? '-' }}</td></tr>
                <tr><th>Address</th><td>{{ $employee->address ?? '-' }}</td></tr>
                <tr><th>NPWP</th><td>{{ $employee->npwp ?? '-' }}</td></tr>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-header">Employment Details</div>
            <table class="table table-sm mb-0">
                <tr><th style="width:40%">Department</th><td>{{ $employee->department->name }}</td></tr>
                <tr><th>Position</th><td>{{ $employee->position->name }}</td></tr>
                <tr><th>Status</th><td>{{ $employee->employmentStatus->name }}</td></tr>
                <tr><th>Join Date</th><td>{{ $employee->join_date->format('d M Y') }}</td></tr>
                <tr><th>Bank</th><td>{{ $employee->bank_name ?? '-' }}</td></tr>
                <tr><th>Bank Account</th><td>{{ $employee->bank_account ?? '-' }}</td></tr>
                <tr><th>Active</th><td><span class="badge bg-{{ $employee->is_active ? 'success' : 'danger' }}">{{ $employee->is_active ? 'Yes' : 'No' }}</span></td></tr>
            </table>
        </div>

        @if($employee->activeSalary)
        <div class="card mb-3">
            <div class="card-header">Current Salary</div>
            <table class="table table-sm mb-0">
                <tr><th style="width:60%">Base Salary</th><td>Rp {{ number_format($employee->activeSalary->base_salary, 0, ',', '.') }}</td></tr>
                @foreach($employee->activeSalary->details as $detail)
                <tr>
                    <th>{{ $detail->component->name }}</th>
                    <td>Rp {{ number_format($detail->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </table>
        </div>
        @endif
    </div>
</div>
@endsection
