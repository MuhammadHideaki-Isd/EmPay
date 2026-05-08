@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<h4 class="mb-3">System Settings</h4>

<div class="card" style="max-width:700px;">
    <div class="card-body">
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf @method('PUT')
            <table class="table table-sm">
                <thead><tr><th>Key</th><th>Value</th><th>Description</th></tr></thead>
                <tbody>
                @foreach($settings as $setting)
                <tr>
                    <td><code>{{ $setting->key }}</code></td>
                    <td><input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control form-control-sm"></td>
                    <td class="text-muted small">{{ $setting->description }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
</div>
@endsection
