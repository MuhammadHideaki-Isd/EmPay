@extends('layouts.app')
@section('title', 'Dashboard')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="mb-5" data-aos="fade-down">
    <h3 class="fw-bold" style="letter-spacing: -0.02em;">Dashboard</h3>
    <p class="text-secondary">Welcome back to the EmpPay dashboard.</p>
</div>

@if(auth()->user()->isEmployee())
    {{-- ============================== --}}
    {{-- EMPLOYEE DASHBOARD             --}}
    {{-- ============================== --}}

    {{-- Stat cards --}}
    <div class="row g-4 mb-5" data-aos="fade-up">
        <div class="col-md-4">
            <div class="card h-100 p-4 border-0">
                <div class="text-secondary small text-uppercase fw-semibold mb-2" style="letter-spacing:.05em;">This Month</div>
                <div class="fs-1 fw-bold">{{ $attendanceStats['present'] }}</div>
                <div class="text-secondary small mt-1">Days Present</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 border-0">
                <div class="text-secondary small text-uppercase fw-semibold mb-2" style="letter-spacing:.05em;">Late Days</div>
                <div class="fs-1 fw-bold">{{ $attendanceStats['late'] }}</div>
                <div class="small mt-1 fw-medium" style="color:#CA8A04;">Check punctuality</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 border-0">
                <div class="text-secondary small text-uppercase fw-semibold mb-2" style="letter-spacing:.05em;">Last Net Salary</div>
                <div class="fs-1 fw-bold">
                    @if($payslips->isNotEmpty())
                        Rp {{ number_format($payslips->first()->net_salary, 0, ',', '.') }}
                    @else
                        —
                    @endif
                </div>
                <div class="text-secondary small mt-1">Most recent payslip</div>
            </div>
        </div>
    </div>

    {{-- Charts row --}}
    <div class="row g-4 mb-5" data-aos="fade-up" data-aos-delay="100">
        <div class="col-md-8">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">
                    Personal Salary History
                </div>
                <div class="card-body" style="padding:24px;">
                    @if($salaryHistory->isEmpty())
                        <div class="d-flex flex-column align-items-center justify-content-center text-secondary" style="height:260px;">
                            <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l4-4 4 4 5-5 5 5"/></svg>
                            <div class="mt-3 small">No payslips yet.</div>
                        </div>
                    @else
                        <canvas id="salaryHistoryChart" height="260"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">
                    Attendance This Month
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="padding:24px;">
                    @if(array_sum($attendanceStats) === 0)
                        <div class="text-secondary small text-center">No attendance data for this month.</div>
                    @else
                        <canvas id="attendancePieChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Employee extra charts: Overtime + Deductions --}}
    <div class="row g-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="col-md-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Overtime Pay History</div>
                <div class="card-body" style="padding:24px;">
                    @if($overtimeHistory->isEmpty() || $overtimeHistory->sum('value') == 0)
                        <div class="d-flex align-items-center justify-content-center text-secondary" style="height:220px;">No overtime recorded.</div>
                    @else
                        <canvas id="overtimeHistoryChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Deduction Breakdown <span class="small fw-normal text-secondary">(Latest Payslip)</span></div>
                <div class="card-body d-flex align-items-center justify-content-center" style="padding:24px;">
                    @if(empty($deductionBreakdown) || array_sum((array)$deductionBreakdown) == 0)
                        <div class="text-secondary small text-center">No deduction data yet.</div>
                    @else
                        <canvas id="deductionPieChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Employee extra charts: Leave Balance + Work Hours --}}
    <div class="row g-4 mb-5" data-aos="fade-up" data-aos-delay="300">
        <div class="col-md-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Leave Used This Year</div>
                <div class="card-body d-flex align-items-center justify-content-center" style="padding:24px;">
                    @if($leaveUsed->isEmpty())
                        <div class="text-secondary small text-center">No approved leaves this year.</div>
                    @else
                        <canvas id="leaveUsedChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Monthly Work Hours <span class="small fw-normal text-secondary">(Last 6 months)</span></div>
                <div class="card-body" style="padding:24px;">
                    @if($workHours->isEmpty())
                        <div class="d-flex align-items-center justify-content-center text-secondary" style="height:220px;">No work hour data yet.</div>
                    @else
                        <canvas id="workHoursChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Recent payslips table --}}
    <div class="card mb-3 border-0" data-aos="fade-up" data-aos-delay="400">
        <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">My Recent Payslips</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead><tr><th class="px-4">Period</th><th class="text-end">Net Salary</th><th>Status</th><th class="px-4"></th></tr></thead>
                <tbody>
                @forelse($payslips as $payslip)
                    <tr>
                        <td class="px-4 align-middle">{{ $payslip->payrollPeriod->name }}</td>
                        <td class="text-end align-middle">Rp {{ number_format($payslip->net_salary, 0, ',', '.') }}</td>
                        <td class="align-middle"><span class="badge" style="background-color: {{ $payslip->status === 'paid' ? '#15803D' : 'var(--text-secondary)' }}">{{ $payslip->status }}</span></td>
                        <td class="text-end px-4 align-middle"><a href="{{ route('payslips.show', $payslip) }}" class="btn btn-sm btn-light" style="border:none; background: rgba(0,0,0,0.03);">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No payslips yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

@else
    {{-- ============================== --}}
    {{-- ADMIN / HR DASHBOARD           --}}
    {{-- ============================== --}}

    {{-- Stat cards --}}
    <div class="row g-4 mb-5" data-aos="fade-up">
        <div class="col-md-3">
            <div class="card h-100 p-4 border-0">
                <div class="text-secondary small text-uppercase fw-semibold mb-2" style="letter-spacing:.05em;">Total Employees</div>
                <div class="fs-1 fw-bold">{{ $stats['total_employees'] }}</div>
                <div class="text-secondary small mt-1">Active members</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 p-4 border-0">
                <div class="text-secondary small text-uppercase fw-semibold mb-2" style="letter-spacing:.05em;">Pending Leaves</div>
                <div class="fs-1 fw-bold">{{ $stats['pending_leaves'] }}</div>
                <div class="small mt-1 fw-medium" style="color:#CA8A04;">Requires attention</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 p-4 border-0">
                <div class="text-secondary small text-uppercase fw-semibold mb-2" style="letter-spacing:.05em;">Payroll Periods</div>
                <div class="fs-1 fw-bold">{{ $stats['payroll_periods'] }}</div>
                <div class="text-secondary small mt-1">{{ $stats['finalized_periods'] }} Finalized</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 p-4 border-0">
                <div class="text-secondary small text-uppercase fw-semibold mb-2" style="letter-spacing:.05em;">Active Employees</div>
                <div class="fs-1 fw-bold">{{ $stats['total_employees'] }}</div>
                <div class="text-secondary small mt-1">On payroll</div>
            </div>
        </div>
    </div>

    {{-- Charts row 1 --}}
    <div class="row g-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="col-md-8">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">
                    Monthly Total Payroll Trend
                </div>
                <div class="card-body" style="padding:24px;">
                    @if($payrollTrend->isEmpty())
                        <div class="d-flex flex-column align-items-center justify-content-center text-secondary" style="height:280px;">
                            <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.5l4-4 4 4 5-5 5 5"/></svg>
                            <div class="mt-3 small">No payroll data yet.</div>
                        </div>
                    @else
                        <canvas id="payrollTrendChart" height="280"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">
                    Department Distribution
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="padding:24px;">
                    @if($deptDistribution->isEmpty())
                        <div class="text-secondary small text-center">No department data yet.</div>
                    @else
                        <canvas id="deptDoughnutChart" height="260"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Charts row 2 --}}
    <div class="row g-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        @if($attendanceSummary)
        <div class="col-md-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">
                    Attendance Summary <span class="small fw-normal text-secondary">(Last 7 days)</span>
                </div>
                <div class="card-body" style="padding:24px;">
                    @if(array_sum($attendanceSummary) === 0)
                        <div class="d-flex align-items-center justify-content-center text-secondary" style="height:220px;">No attendance data.</div>
                    @else
                        <canvas id="attendanceSummaryChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if($leaveStats)
        <div class="col-md-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">
                    Leave Request Statistics
                </div>
                <div class="card-body d-flex align-items-center justify-content-center" style="padding:24px;">
                    @if($leaveStats->isEmpty())
                        <div class="text-secondary small text-center">No leave data yet.</div>
                    @else
                        <canvas id="leaveStatsChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Employee Growth + Overtime Cost --}}
    <div class="row g-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="col-md-8">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Employee Growth <span class="small fw-normal text-secondary">(Last 6 months)</span></div>
                <div class="card-body" style="padding:24px;">
                    @if($growth->isEmpty())
                        <div class="d-flex align-items-center justify-content-center text-secondary" style="height:220px;">No growth data yet.</div>
                    @else
                        <canvas id="employeeGrowthChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Overtime Cost Trend</div>
                <div class="card-body" style="padding:24px;">
                    @if($overtimeTrend->isEmpty() || $overtimeTrend->sum('value') == 0)
                        <div class="d-flex align-items-center justify-content-center text-secondary" style="height:220px;">No overtime data yet.</div>
                    @else
                        <canvas id="overtimeTrendChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- HR: Overtime Monitoring + Salary Range --}}
    @if($overtimeMonthly)
    <div class="row g-4 mb-4" data-aos="fade-up" data-aos-delay="400">
        <div class="col-md-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Overtime Monitoring <span class="small fw-normal text-secondary">(Last 7 days)</span></div>
                <div class="card-body" style="padding:24px;">
                    @if($overtimeMonthly->isEmpty())
                        <div class="d-flex align-items-center justify-content-center text-secondary" style="height:220px;">No overtime data.</div>
                    @else
                        <canvas id="overtimeMonthlyChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Salary Range Distribution</div>
                <div class="card-body" style="padding:24px;">
                    @if(!$salaryRanges || array_sum($salaryRanges) === 0)
                        <div class="d-flex align-items-center justify-content-center text-secondary" style="height:220px;">No salary data yet.</div>
                    @else
                        <canvas id="salaryRangeChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- HR: Payroll Deduction Breakdown + Recruitment Trend --}}
    @if($deductionSummary)
    <div class="row g-4 mb-4" data-aos="fade-up" data-aos-delay="500">
        <div class="col-md-5">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Payroll Deduction Breakdown <span class="small fw-normal text-secondary">(Latest Period)</span></div>
                <div class="card-body d-flex align-items-center justify-content-center" style="padding:24px;">
                    @if(($deductionSummary->tax + $deductionSummary->bpjs_ee + $deductionSummary->bpjs_er + $deductionSummary->late_pen) == 0)
                        <div class="text-secondary small text-center">No deduction data yet.</div>
                    @else
                        <canvas id="deductionBreakdownChart" height="240"></canvas>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">Recruitment Trend <span class="small fw-normal text-secondary">(Last 12 months)</span></div>
                <div class="card-body" style="padding:24px;">
                    @if(!$recruitmentTrend || $recruitmentTrend->isEmpty())
                        <div class="d-flex align-items-center justify-content-center text-secondary" style="height:240px;">No recruitment data yet.</div>
                    @else
                        <canvas id="recruitmentTrendChart" height="240"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Recent periods + Audit --}}
    <div class="row g-4" data-aos="fade-up" data-aos-delay="600">
        <div class="col-md-6">
            <div class="card h-100 border-0">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center" style="padding:24px;">
                    <span class="fw-bold fs-5">Recent Payroll Periods</span>
                    <a href="{{ route('payroll.index') }}" class="btn btn-sm btn-light" style="border:none; background: rgba(0,0,0,0.03);">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody>
                            @forelse($recentPeriods as $period)
                                <tr>
                                    <td class="px-4 py-3 align-middle">{{ $period->name }}</td>
                                    <td class="px-4 py-3 text-end align-middle">
                                        <span class="badge" style="background-color: {{ $period->status === 'finalized' ? '#15803D' : ($period->status === 'processing' ? '#CA8A04' : 'var(--text-secondary)') }}">{{ $period->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center text-muted py-4">No periods yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-0">
                <div class="card-header bg-transparent fw-bold fs-5" style="padding:24px;">
                    Recent Activity
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($recentAudit as $log)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3" style="border-bottom: 1px solid rgba(0,0,0,0.03);">
                                <div>
                                    <span class="fw-medium text-uppercase small me-2" style="color:var(--text-secondary);">{{ $log->action }}</span>
                                    {{ $log->entity_type }} #{{ $log->entity_id }}
                                </div>
                                <span class="text-secondary small">{{ $log->created_at->diffForHumans() }}</span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-4 border-0">No activity yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
const chartDefaults = {
    color: 'rgba(120, 113, 108, 0.8)',
    gridColor: 'rgba(231, 229, 228, 0.6)',
    tooltipBg: 'rgba(28, 25, 23, 0.92)',
    palette: [
        'rgba(59, 130, 246, 0.85)',
        'rgba(16, 185, 129, 0.85)',
        'rgba(245, 158, 11, 0.85)',
        'rgba(239, 68, 68, 0.85)',
        'rgba(139, 92, 246, 0.85)',
        'rgba(107, 114, 128, 0.85)',
    ],
};

const baseScales = {
    x: {
        grid: { display: false },
        ticks: { color: chartDefaults.color, font: { family: 'inherit', size: 12 } },
        border: { display: false },
    },
    y: {
        grid: { color: chartDefaults.gridColor },
        ticks: { color: chartDefaults.color, font: { family: 'inherit', size: 12 } },
        border: { display: false },
    }
};

const baseTooltip = {
    backgroundColor: chartDefaults.tooltipBg,
    titleColor: '#fff',
    bodyColor: 'rgba(255,255,255,0.8)',
    padding: 12,
    cornerRadius: 8,
    titleFont: { size: 13, family: 'inherit', weight: 'bold' },
    bodyFont: { size: 13, family: 'inherit' },
};

{{-- ---- EMPLOYEE CHARTS ---- --}}
@if(auth()->user()->isEmployee())

@if($salaryHistory->isNotEmpty())
(function () {
    const ctx = document.getElementById('salaryHistoryChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! $salaryHistory->pluck('label')->toJson() !!},
            datasets: [{
                label: 'Net Salary (Rp)',
                data: {!! $salaryHistory->pluck('value')->toJson() !!},
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.08)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgb(59, 130, 246)',
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    ...baseTooltip,
                    callbacks: {
                        label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID'),
                    }
                }
            },
            scales: baseScales,
        }
    });
})();
@endif

@if(array_sum($attendanceStats) > 0)
(function () {
    const ctx = document.getElementById('attendancePieChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Present', 'Late', 'Absent'],
            datasets: [{
                data: [{{ $attendanceStats['present'] }}, {{ $attendanceStats['late'] }}, {{ $attendanceStats['absent'] }}],
                backgroundColor: ['rgba(16,185,129,0.85)', 'rgba(245,158,11,0.85)', 'rgba(239,68,68,0.85)'],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { position: 'bottom', labels: { color: chartDefaults.color, usePointStyle: true, boxWidth: 8, padding: 16, font: { family: 'inherit', size: 12 } } },
                tooltip: baseTooltip,
            }
        }
    });
})();
@endif

@if($overtimeHistory->isNotEmpty() && $overtimeHistory->sum('value') > 0)
(function () {
    const ctx = document.getElementById('overtimeHistoryChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $overtimeHistory->pluck('label')->toJson() !!},
            datasets: [{
                label: 'Overtime Pay (Rp)',
                data: {!! $overtimeHistory->pluck('value')->toJson() !!},
                backgroundColor: 'rgba(245, 158, 11, 0.85)',
                borderRadius: 6, borderSkipped: false,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { ...baseTooltip, callbacks: { label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID') } } },
            scales: baseScales,
        }
    });
})();
@endif

@if(!empty($deductionBreakdown) && array_sum((array)$deductionBreakdown) > 0)
(function () {
    const ctx = document.getElementById('deductionPieChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys((array)$deductionBreakdown)) !!},
            datasets: [{ data: {!! json_encode(array_values((array)$deductionBreakdown)) !!}, backgroundColor: ['rgba(239,68,68,0.85)','rgba(59,130,246,0.85)','rgba(245,158,11,0.85)'], borderWidth: 0 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '72%',
            plugins: {
                legend: { position: 'bottom', labels: { color: chartDefaults.color, usePointStyle: true, boxWidth: 8, padding: 12, font: { family: 'inherit', size: 12 } } },
                tooltip: { ...baseTooltip, callbacks: { label: ctx => ctx.label + ': Rp ' + ctx.parsed.toLocaleString('id-ID') } }
            }
        }
    });
})();
@endif

@if($leaveUsed->isNotEmpty())
(function () {
    const ctx = document.getElementById('leaveUsedChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! $leaveUsed->keys()->toJson() !!},
            datasets: [{ data: {!! $leaveUsed->values()->toJson() !!}, backgroundColor: chartDefaults.palette, borderWidth: 0 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '72%',
            plugins: {
                legend: { position: 'bottom', labels: { color: chartDefaults.color, usePointStyle: true, boxWidth: 8, padding: 12, font: { family: 'inherit', size: 12 } } },
                tooltip: { ...baseTooltip, callbacks: { label: ctx => ctx.label + ': ' + ctx.parsed + ' days' } }
            }
        }
    });
})();
@endif

@if($workHours->isNotEmpty())
(function () {
    const ctx = document.getElementById('workHoursChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $workHours->pluck('month')->toJson() !!},
            datasets: [
                { label: 'Regular Hours', data: {!! $workHours->pluck('total_regular_hours')->toJson() !!}, backgroundColor: 'rgba(59,130,246,0.75)', borderRadius: 4, stack: 'hours' },
                { label: 'Overtime (hrs)', data: {!! $workHours->map(fn($r) => round($r->total_ot_minutes / 60, 1))->toJson() !!}, backgroundColor: 'rgba(245,158,11,0.85)', borderRadius: 4, stack: 'hours' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { color: chartDefaults.color, usePointStyle: true, boxWidth: 8, font: { family: 'inherit', size: 12 } } }, tooltip: baseTooltip },
            scales: { ...baseScales, x: { ...baseScales.x, stacked: true }, y: { ...baseScales.y, stacked: true } },
        }
    });
})();
@endif

{{-- ---- ADMIN / HR CHARTS ---- --}}
@else

@if($payrollTrend->isNotEmpty())
(function () {
    const ctx = document.getElementById('payrollTrendChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! $payrollTrend->pluck('label')->toJson() !!},
            datasets: [{
                label: 'Total Payroll (Rp)',
                data: {!! $payrollTrend->pluck('value')->toJson() !!},
                borderColor: 'rgb(16, 185, 129)',
                backgroundColor: 'rgba(16, 185, 129, 0.08)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgb(16, 185, 129)',
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    ...baseTooltip,
                    callbacks: { label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID') }
                }
            },
            scales: baseScales,
        }
    });
})();
@endif

@if($deptDistribution->isNotEmpty())
(function () {
    const ctx = document.getElementById('deptDoughnutChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! $deptDistribution->keys()->toJson() !!},
            datasets: [{
                data: {!! $deptDistribution->values()->toJson() !!},
                backgroundColor: chartDefaults.palette,
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { position: 'bottom', labels: { color: chartDefaults.color, usePointStyle: true, boxWidth: 8, padding: 12, font: { family: 'inherit', size: 12 } } },
                tooltip: {
                    ...baseTooltip,
                    callbacks: { label: ctx => ctx.label + ': Rp ' + ctx.parsed.toLocaleString('id-ID') }
                }
            }
        }
    });
})();
@endif

@if($attendanceSummary && array_sum($attendanceSummary) > 0)
(function () {
    const ctx = document.getElementById('attendanceSummaryChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Present', 'Late', 'Absent'],
            datasets: [{
                data: [{{ $attendanceSummary['present'] }}, {{ $attendanceSummary['late'] }}, {{ $attendanceSummary['absent'] }}],
                backgroundColor: ['rgba(16,185,129,0.85)', 'rgba(245,158,11,0.85)', 'rgba(239,68,68,0.85)'],
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: baseTooltip,
            },
            scales: baseScales,
        }
    });
})();
@endif

@if($leaveStats && $leaveStats->isNotEmpty())
(function () {
    const ctx = document.getElementById('leaveStatsChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! $leaveStats->keys()->toJson() !!},
            datasets: [{
                data: {!! $leaveStats->values()->toJson() !!},
                backgroundColor: chartDefaults.palette,
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { position: 'bottom', labels: { color: chartDefaults.color, usePointStyle: true, boxWidth: 8, padding: 12, font: { family: 'inherit', size: 12 } } },
                tooltip: baseTooltip,
            }
        }
    });
})();
@endif

@if($growth->isNotEmpty())
(function () {
    const ctx = document.getElementById('employeeGrowthChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $growth->pluck('month')->toJson() !!},
            datasets: [{
                label: 'New Employees',
                data: {!! $growth->pluck('total')->toJson() !!},
                backgroundColor: 'rgba(59, 130, 246, 0.85)',
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: baseTooltip,
            },
            scales: baseScales,
        }
    });
})();
@endif


@if($overtimeTrend->isNotEmpty() && $overtimeTrend->sum('value') > 0)
(function () {
    const ctx = document.getElementById('overtimeTrendChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! $overtimeTrend->pluck('label')->toJson() !!},
            datasets: [{ label: 'Overtime Pay (Rp)', data: {!! $overtimeTrend->pluck('value')->toJson() !!}, borderColor: 'rgb(245,158,11)', backgroundColor: 'rgba(245,158,11,0.08)', fill: true, tension: 0.4, pointRadius: 5 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { ...baseTooltip, callbacks: { label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID') } } }, scales: baseScales }
    });
})();
@endif

@if($overtimeMonthly && $overtimeMonthly->isNotEmpty())
(function () {
    const ctx = document.getElementById('overtimeMonthlyChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $overtimeMonthly->pluck('day')->toJson() !!},
            datasets: [{ label: 'Overtime (min)', data: {!! $overtimeMonthly->pluck('total_minutes')->toJson() !!}, backgroundColor: 'rgba(245,158,11,0.85)', borderRadius: 6, borderSkipped: false }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: baseTooltip }, scales: baseScales }
    });
})();
@endif

@if($salaryRanges && array_sum($salaryRanges) > 0)
(function () {
    const ctx = document.getElementById('salaryRangeChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($salaryRanges)) !!},
            datasets: [{ label: 'Employees', data: {!! json_encode(array_values($salaryRanges)) !!}, backgroundColor: chartDefaults.palette, borderRadius: 6, borderSkipped: false }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: baseTooltip }, scales: baseScales }
    });
})();
@endif

@if($deductionSummary && ($deductionSummary->tax + $deductionSummary->bpjs_ee + $deductionSummary->bpjs_er + $deductionSummary->late_pen) > 0)
(function () {
    const ctx = document.getElementById('deductionBreakdownChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Tax (PPh21)', 'BPJS Employee', 'BPJS Employer', 'Late Penalty'],
            datasets: [{ data: [{{ $deductionSummary->tax }}, {{ $deductionSummary->bpjs_ee }}, {{ $deductionSummary->bpjs_er }}, {{ $deductionSummary->late_pen }}], backgroundColor: ['rgba(239,68,68,0.85)','rgba(59,130,246,0.85)','rgba(99,102,241,0.85)','rgba(245,158,11,0.85)'], borderWidth: 0 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '70%',
            plugins: { legend: { position: 'bottom', labels: { color: chartDefaults.color, usePointStyle: true, boxWidth: 8, padding: 10, font: { family: 'inherit', size: 11 } } }, tooltip: { ...baseTooltip, callbacks: { label: ctx => ctx.label + ': Rp ' + ctx.parsed.toLocaleString('id-ID') } } }
        }
    });
})();
@endif

@if($recruitmentTrend && $recruitmentTrend->isNotEmpty())
(function () {
    const ctx = document.getElementById('recruitmentTrendChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! $recruitmentTrend->pluck('month')->toJson() !!},
            datasets: [{ label: 'New Hires', data: {!! $recruitmentTrend->pluck('total')->toJson() !!}, borderColor: 'rgb(139,92,246)', backgroundColor: 'rgba(139,92,246,0.08)', fill: true, tension: 0.4, pointRadius: 5 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: baseTooltip }, scales: baseScales }
    });
})();
@endif

@endif {{-- end @else (admin/hr) --}}
</script>
@endpush
