@extends('layouts.app')
@section('title', 'Audit Logs')
@section('content')
<h4 class="mb-3">Audit Logs</h4>

<form class="row g-2 mb-3" method="GET">
    <div class="col-auto">
        <select name="action" class="form-select form-select-sm">
            <option value="">All Actions</option>
            <option value="created" {{ request('action') === 'created' ? 'selected' : '' }}>Created</option>
            <option value="updated" {{ request('action') === 'updated' ? 'selected' : '' }}>Updated</option>
            <option value="deleted" {{ request('action') === 'deleted' ? 'selected' : '' }}>Deleted</option>
        </select>
    </div>
    <div class="col-auto">
        <input type="text" name="entity_type" class="form-control form-control-sm" placeholder="Entity type…" value="{{ request('entity_type') }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        <a href="{{ route('audit_logs.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr><th>Time</th><th>User</th><th>Action</th><th>Entity</th><th>ID</th><th>Changes</th></tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="text-muted small">{{ $log->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $log->user?->name ?? 'System' }}</td>
                    <td>
                        <span class="badge bg-{{ $log->action === 'created' ? 'success' : ($log->action === 'deleted' ? 'danger' : 'secondary') }}">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td>{{ $log->entity_type }}</td>
                    <td>#{{ $log->entity_id }}</td>
                    <td>
                        @if($log->changes)
                            <code class="small">{{ Str::limit(json_encode($log->changes), 60) }}</code>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">No audit logs found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
