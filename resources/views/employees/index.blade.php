@extends('layouts.app')
@section('title', 'Employees')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Employees</h3>
        <p class="text-secondary mb-0">Manage your company's workforce.</p>
    </div>
    @can('create', App\Models\Employee::class)
    <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">Add Employee</a>
    @endcan
</div>

<div class="card border-0" style="box-shadow: 0 4px 24px rgba(0,0,0,0.02); border: 1px solid var(--border-color);">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead style="background: var(--bg-color);">
                <tr>
                    <th class="px-4">NIK</th><th>Name</th><th>Department</th><th>Position</th>
                    <th>Status</th><th>Active</th><th class="text-end px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($employees as $emp)
                <tr>
                    <td class="px-4 align-middle">{{ $emp->nik }}</td>
                    <td class="align-middle fw-medium">{{ $emp->name }}</td>
                    <td class="align-middle text-secondary">{{ $emp->department->name }}</td>
                    <td class="align-middle text-secondary">{{ $emp->position->name }}</td>
                    <td class="align-middle">{{ $emp->employmentStatus->name }}</td>
                    <td class="align-middle"><span class="badge bg-{{ $emp->is_active ? 'success' : 'danger' }}">{{ $emp->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end px-4 align-middle">
                        <a href="{{ route('employees.show', $emp) }}" class="btn btn-sm btn-outline-secondary">View</a>
                        @can('update', $emp)
                        <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-outline-secondary ms-1">Edit</a>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No employees found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $employees->links() }}</div>
@endsection
