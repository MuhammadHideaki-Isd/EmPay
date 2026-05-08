@extends('layouts.app')
@section('title', 'Departments')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Departments</h4>
    <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm">+ Add Department</a>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light"><tr><th>Name</th><th>Description</th><th>Employees</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($departments as $dept)
                <tr>
                    <td>{{ $dept->name }}</td>
                    <td class="text-muted">{{ $dept->description ?? '-' }}</td>
                    <td>{{ $dept->employees_count }}</td>
                    <td>
                        <a href="{{ route('departments.edit', $dept) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
                        <form action="{{ route('departments.destroy', $dept) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete {{ $dept->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">No departments found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $departments->links() }}</div>
@endsection
