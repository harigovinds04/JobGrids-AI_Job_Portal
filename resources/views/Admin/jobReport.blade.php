@extends('layouts.AdminMaster')

@section('content')
<div class="container">
    <div class="page-inner">

        <!-- Top Header & Breadcrumb -->
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Job Postings Analytics</h3>
                <p class="text-muted mb-0 small">
                    Real-time visual insights on job postings, industry category demands, approval pipeline, and candidate volume.
                </p>
            </div>
            
        </div>

        <!-- KPI Summary Cards Row -->
        <div class="row">
            <!-- Total Jobs -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Total Job Postings</p>
                                    <h4 class="card-title fw-bold mb-0 text-dark">{{ number_format($totalJobs) }}</h4>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        {{ number_format($totalVacancies) }} Total Vacancies
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Approved Jobs -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Approved & Live</p>
                                    <h4 class="card-title fw-bold mb-0 text-success">{{ number_format($approvedJobs) }}</h4>
                                    <span class="text-success small fw-medium" style="font-size: 0.75rem;">
                                        {{ $totalJobs > 0 ? round(($approvedJobs / $totalJobs) * 100) : 0 }}% of Total Listings
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Review Jobs -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-warning bubble-shadow-small">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Pending Approval</p>
                                    <h4 class="card-title fw-bold mb-0 text-warning">{{ number_format($pendingJobs) }}</h4>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        {{ $pendingJobs > 0 ? 'Requires Verification' : 'Queue Clear' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Applications Received -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Total Applications</p>
                                    <h4 class="card-title fw-bold mb-0 text-info">{{ number_format($totalApplications) }}</h4>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        Candidate Submissions
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Grid Row -->
        <div class="row mt-2">
            <!-- Category Distribution Bar Chart -->
            <div class="col-lg-7">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Jobs by Industry Category</h5>
                            <small class="text-muted">Demand volume across industry sectors</small>
                        </div>
                        <span class="badge bg-light text-primary border small px-2 py-1">
                            {{ $jobsByCategory->count() }} Categories
                        </span>
                    </div>
                    <div class="card-body p-4">
                        @if($jobsByCategory->isEmpty())
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-chart-bar fa-3x mb-2 text-secondary opacity-50"></i>
                                <p class="mb-0">No job category distribution data available.</p>
                            </div>
                        @else
                            <div style="height: 330px;">
                                <canvas id="jobCategoryChart"></canvas>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status Pipeline Doughnut Chart -->
            <div class="col-lg-5">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Job Approval Pipeline</h5>
                            <small class="text-muted">Proportion of listing statuses</small>
                        </div>
                        <span class="badge bg-light text-secondary border small px-2 py-1">
                            {{ number_format($totalJobs) }} Total
                        </span>
                    </div>
                    <div class="card-body p-4">
                        @if($jobsByStatus->isEmpty())
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-chart-pie fa-3x mb-2 text-secondary opacity-50"></i>
                                <p class="mb-0">No job status records found.</p>
                            </div>
                        @else
                            <div style="height: 250px;" class="position-relative">
                                <canvas id="jobStatusChart"></canvas>
                            </div>

                            <!-- Status breakdown badges -->
                            <div class="d-flex justify-content-around text-center pt-3 border-top mt-3">
                                <div>
                                    <div class="small text-muted">Active / Live</div>
                                    <div class="fw-bold text-success fs-6">{{ number_format($activeJobs ?? $approvedJobs) }}</div>
                                </div>
                                <div class="border-start"></div>
                                <div>
                                    <div class="small text-muted">Expired</div>
                                    <div class="fw-bold text-danger fs-6">{{ number_format($expiredJobs ?? $rejectedJobs) }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Employment Type Distribution Pill Card -->
                @if($jobsByEmploymentType->isNotEmpty())
                    <div class="card card-round border-0 shadow-sm mt-3">
                        <div class="card-body py-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold text-dark small text-uppercase tracking-wider">Employment Types</span>
                                <span class="text-muted small">{{ $jobsByEmploymentType->sum() }} Jobs</span>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($jobsByEmploymentType as $type => $count)
                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill small">
                                        <i class="fas fa-briefcase text-primary me-1"></i> {{ $type }}: <strong>{{ $count }}</strong>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Job Postings Overview Table Card -->
        <div class="row mt-3">
            <div class="col-12">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Recent Job Postings & Demand Matrix</h5>
                            <small class="text-muted">Latest jobs submitted by registered employers</small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.reports.jobs.excel') }}" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-download me-1"></i> Excel Export
                            </a>
                            <a href="{{ route('admin.manageJob') }}" class="btn btn-sm btn-primary">
                                View All Listings <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0 table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Job Info</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Company & Location</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Openings & Salary</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Applications</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Approval Status</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Posted Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentJobs as $job)
                                        <tr>
                                            <!-- Job Title & ID -->
                                            <td class="ps-4">
                                                <div class="d-flex flex-column">
                                                    <span class="text-dark fw-bold mb-0">{{ $job->job_title }}</span>
                                                    <div class="text-muted small">
                                                        <span class="badge bg-light text-secondary border px-1" style="font-size: 0.7rem;">{{ $job->job_id }}</span>
                                                        <span class="mx-1">•</span>
                                                        <span>{{ $job->employment_type ?? 'Full Time' }}</span>
                                                        <span class="mx-1">•</span>
                                                        <span class="text-primary">{{ optional($job->subcategory)->subcategory_name }}</span>
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- Company & Location -->
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-semibold text-dark">{{ $job->employer->company_name ?? 'N/A' }}</span>
                                                    <span class="text-muted small">
                                                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                                        {{ $job->location->name ?? 'N/A' }}{{ $job->district ? ', ' . $job->district->name : '' }}
                                                    </span>
                                                </div>
                                            </td>

                                            <!-- Vacancies & Salary -->
                                            <td class="text-center align-middle">
                                                <div class="fw-bold text-dark">{{ $job->no_of_vacancies ?? 1 }} Openings</div>
                                                <span class="text-muted small">{{ $job->formatted_salary }}</span>
                                            </td>

                                            <!-- Applications Received -->
                                            <td class="text-center align-middle">
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-bold">
                                                    <i class="fas fa-user-check me-1"></i> {{ $job->applications_count }}
                                                </span>
                                            </td>

                                            <!-- Approval Status -->
                                            <td class="text-center align-middle">
                                                @php
                                                    $st = strtolower($job->status);
                                                @endphp
                                                @if($st === 'approved')
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill">
                                                        <i class="fas fa-check-circle me-1"></i> Approved
                                                    </span>
                                                @elseif($st === 'pending')
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1 rounded-pill text-dark">
                                                        <i class="fas fa-clock me-1"></i> Pending
                                                    </span>
                                                @elseif($st === 'rejected')
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 rounded-pill">
                                                        <i class="fas fa-times-circle me-1"></i> Rejected
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-dark border px-2 py-1 rounded-pill">
                                                        {{ ucfirst($job->status) }}
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- Date -->
                                            <td class="text-center align-middle text-muted small">
                                                <div>{{ $job->created_at ? $job->created_at->format('M d, Y') : 'N/A' }}</div>
                                                <div class="text-xxs">{{ $job->created_at ? $job->created_at->format('h:i A') : '' }}</div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">
                                                <i class="fas fa-inbox fa-2x mb-2 text-secondary opacity-50"></i>
                                                <p class="mb-0">No job listings found.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ----------------------------------------------------
    // 1. Job Approval Status Doughnut Chart
    // ----------------------------------------------------
    const statusCtx = document.getElementById('jobStatusChart');
    if (statusCtx) {
        const rawStatusLabels = {!! json_encode($jobsByStatus->keys()) !!};
        const rawStatusValues = {!! json_encode($jobsByStatus->values()) !!};

        const statusColorMap = {
            'active':   { bg: '#10b981', border: '#059669' }, // Emerald / Green
            'expired':  { bg: '#ef4444', border: '#dc2626' }, // Red
            'approved': { bg: '#10b981', border: '#059669' },
            'pending':  { bg: '#f59e0b', border: '#d97706' },
            'rejected': { bg: '#ef4444', border: '#dc2626' }
        };

        const bgColors = rawStatusLabels.map(label => {
            const key = label.toLowerCase();
            return statusColorMap[key] ? statusColorMap[key].bg : '#64748b';
        });

        new Chart(statusCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: rawStatusLabels.map(l => l.charAt(0).toUpperCase() + l.slice(1)),
                datasets: [{
                    data: rawStatusValues,
                    backgroundColor: bgColors,
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 16,
                            font: { family: 'inherit', size: 12, weight: '500' }
                        }
                    },
                    tooltip: {
                        padding: 12,
                        callbacks: {
                            label: function (context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const value = context.parsed;
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return ` ${context.label}: ${value} jobs (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }

    // ----------------------------------------------------
    // 2. Jobs by Industry Category Bar Chart
    // ----------------------------------------------------
    const categoryCtx = document.getElementById('jobCategoryChart');
    if (categoryCtx) {
        const categoryLabels = {!! json_encode($jobsByCategory->keys()) !!};
        const categoryValues = {!! json_encode($jobsByCategory->values()) !!};

        // Elegant gradient/palette for category bars
        const palette = [
            'rgba(59, 130, 246, 0.85)',  // Blue
            'rgba(16, 185, 129, 0.85)',  // Emerald
            'rgba(139, 92, 246, 0.85)',  // Purple
            'rgba(245, 158, 11, 0.85)',  // Amber
            'rgba(236, 72, 153, 0.85)',  // Pink
            'rgba(14, 165, 233, 0.85)',  // Cyan
            'rgba(100, 116, 139, 0.85)'  // Slate
        ];

        const barColors = categoryLabels.map((_, i) => palette[i % palette.length]);

        new Chart(categoryCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: categoryLabels,
                datasets: [{
                    label: 'Active Postings',
                    data: categoryValues,
                    backgroundColor: barColors,
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 45
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        padding: 12,
                        callbacks: {
                            label: function (context) {
                                return ` Postings: ${context.parsed.y}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { family: 'inherit', size: 12 },
                            maxRotation: 25,
                            minRotation: 0
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: { family: 'inherit', size: 12 }
                        },
                        grid: {
                            color: 'rgba(226, 232, 240, 0.6)'
                        }
                    }
                }
            }
        });
    }
});
</script>

<style>
.icon-primary { background: #3b82f6 !important; color: #ffffff !important; }
.icon-success { background: #10b981 !important; color: #ffffff !important; }
.icon-warning { background: #f59e0b !important; color: #ffffff !important; }
.icon-info    { background: #06b6d4 !important; color: #ffffff !important; }
.bubble-shadow-small {
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    border-radius: 50%;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}
.card-round {
    border-radius: 12px;
}
</style>
@endsection