<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EmpPay') — Payroll System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --bg-color: #F5F5F4;
            --surface-color: #FFFFFF;
            --text-primary: #1C1917;
            --text-secondary: #78716C;
            --primary: #292524;
            --border-color: #E7E5E4;
        }
        body { 
            font-size: 0.95rem; 
            background-color: var(--bg-color);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            letter-spacing: -0.01em;
        }
        .sidebar { 
            min-height: 100vh; 
            background: var(--surface-color); 
            border-right: none;
            box-shadow: 10px 0 30px rgba(0,0,0,0.02);
            z-index: 100;
        }
        .sidebar .brand {
            color: var(--text-primary);
            border-bottom: none;
            padding: 32px 24px;
        }
        .sidebar a { 
            color: var(--text-secondary); 
            text-decoration: none; 
            display: block; 
            padding: 10px 16px;
            margin: 4px 12px;
            border-radius: 8px;
            transition: background 0.15s ease;
        }
        .sidebar a:hover, .sidebar a.active { 
            color: var(--text-primary); 
            background: var(--bg-color); 
            font-weight: 500;
        }
        .sidebar .nav-header { 
            color: var(--text-secondary); 
            font-size: 0.75rem; 
            font-weight: 600;
            text-transform: uppercase; 
            letter-spacing: 0.05em;
            padding: 24px 24px 8px; 
        }
        .main-content { 
            padding: 40px 64px; 
            max-width: 1300px;
            margin: 0 auto;
            width: 100%;
        }
        /* Overrides for Apple-like design */
        .card {
            border: none; /* Borderless for unimportant things */
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            background: var(--surface-color);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.06);
        }
        .card-header {
            border-bottom: 1px solid rgba(0,0,0,0.03) !important;
            background: transparent !important;
        }
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn-primary:hover {
            background-color: #1c1917;
            border-color: #1c1917;
            transform: translateY(-1px);
        }
        .btn-outline-primary, .btn-outline-info, .btn-outline-secondary {
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background: var(--surface-color);
            font-weight: 500;
        }
        .btn-outline-primary:hover, .btn-outline-info:hover, .btn-outline-secondary:hover {
            background-color: var(--bg-color);
            color: var(--text-primary);
            border-color: var(--border-color);
        }
        .btn-sm, .btn-xs {
            padding: 6px 14px;
        }
        .badge {
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
        }
        .bg-success { background-color: #15803D !important; }
        .bg-warning { background-color: #CA8A04 !important; }
        .bg-danger { background-color: #B91C1C !important; }
        .bg-secondary { background-color: var(--text-secondary) !important; }
        .bg-info { background-color: #3b82f6 !important; }
        
        .table {
            background: var(--surface-color);
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }
        .table th {
            background: rgba(0,0,0,0.01);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
        }
        .table>:not(caption)>*>* {
            padding: 18px 24px;
            border-bottom: 1px solid rgba(0,0,0,0.03);
            color: var(--text-primary);
        }
    </style>
</head>
<body>
<div class="d-flex">
    {{-- Sidebar --}}
    <div class="sidebar" style="width:240px; flex-shrink:0;">
        <div class="brand fw-bold">
            <span class="fs-5">EmpPay</span>
        </div>
        @auth
        <div class="mt-2">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            @if(auth()->user()->isEmployee())
                <div class="nav-header">My Info</div>
                <a href="{{ route('payslips.index') }}">My Payslips</a>
                <a href="{{ route('attendances.index') }}">My Attendance</a>
                <a href="{{ route('leaves.index') }}">My Leaves</a>
            @endif

            @if(auth()->user()->isAdmin() || auth()->user()->isHR())
                <div class="nav-header">Employees</div>
                <a href="{{ route('employees.index') }}">Employees</a>
                <a href="{{ route('attendances.index') }}">Attendance</a>
                <a href="{{ route('leaves.index') }}">Leaves</a>

                <div class="nav-header">Payroll</div>
                <a href="{{ route('payroll.index') }}">Payroll Periods</a>
                <a href="{{ route('payslips.index') }}">Payslips</a>
                <a href="{{ route('reports.index') }}">Reports</a>
            @endif

            @if(auth()->user()->isAdmin())
                <div class="nav-header">Admin</div>
                <a href="{{ route('departments.index') }}">Departments</a>
                <a href="{{ route('settings.index') }}">Settings</a>
                <a href="{{ route('audit_logs.index') }}">Audit Logs</a>
            @endif

            <div class="mt-4 pt-3 px-4" style="border-top: 1px solid var(--border-color);">
                <div class="text-primary fw-medium">{{ auth()->user()->name }}</div>
                <div class="text-secondary small">{{ auth()->user()->role?->display_name ?? 'No Role' }}</div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light w-100" style="border:none; background: rgba(0,0,0,0.03);">Logout</button>
                </form>
            </div>
        </div>
        @endauth
    </div>

    {{-- Main content --}}
    <div class="main-content flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-out-quart'
    });
</script>
@stack('scripts')
</body>
</html>
