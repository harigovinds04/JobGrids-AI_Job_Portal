@extends('layouts.AdminMaster')

@section('content')
<div class="container">
    <div class="page-inner">

        <!-- Top Header & Breadcrumb -->
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Employer Analytics & Report</h3>
                <p class="text-muted mb-0 small">
                    Comprehensive overview of registered companies, account verification status, hiring volume, and candidate pipeline.
                </p>
            </div>
            <div class="ms-md-auto py-2 py-md-0 d-flex gap-2">
                <a href="{{ route('admin.reports.employers.excel') }}" class="btn btn-success btn-round shadow-sm px-3">
                    <i class="fas fa-file-excel me-2"></i> Export to Excel
                </a>
            </div>
        </div>

        <!-- KPI Summary Cards Row -->
        <div class="row">
            <!-- Total Employers -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-building"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Total Employers</p>
                                    <h4 class="card-title fw-bold mb-0 text-dark">{{ number_format($totalEmployers) }}</h4>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        Registered Companies
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Approved Employers -->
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
                                    <p class="card-category text-muted small mb-0">Verified & Active</p>
                                    <h4 class="card-title fw-bold mb-0 text-success">{{ number_format($approvedEmployers) }}</h4>
                                    <span class="text-success small fw-medium" style="font-size: 0.75rem;">
                                        {{ $totalEmployers > 0 ? round(($approvedEmployers / $totalEmployers) * 100) : 0 }}% of Total Directory
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Review Employers -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-warning bubble-shadow-small">
                                    <i class="fas fa-user-clock"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Pending</p>
                                    <h4 class="card-title fw-bold mb-0 text-warning">{{ number_format($pendingEmployers) }}</h4>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        {{ $pendingEmployers > 0 ? 'Awaiting KYC Approval' : 'Verification Clear' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Jobs & Applications Generated -->
            <div class="col-sm-6 col-lg-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Total Job Postings</p>
                                    <h4 class="card-title fw-bold mb-0 text-info">{{ number_format($totalJobsPosted) }}</h4>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        {{ number_format($totalApplicationsReceived) }} Applications Generated
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visual Analytics Row -->
        <div class="row mt-2">
            <!-- Status Pipeline Doughnut Chart -->
            <div class="col-lg-5">
                <div class="card card-round border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Verification Status</h5>
                            <small class="text-muted">Account verification breakdown</small>
                        </div>
                        <span class="badge bg-light text-secondary border small px-2 py-1">
                            {{ number_format($totalEmployers) }} Total
                        </span>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-center">
                        @if($totalEmployers == 0)
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-chart-pie fa-3x mb-2 text-secondary opacity-50"></i>
                                <p class="mb-0">No employer data available.</p>
                            </div>
                        @else
                            <div style="height: 230px;" class="position-relative">
                                <canvas id="employerStatusChart"></canvas>
                            </div>

                            <!-- Status breakdown badges -->
                            <div class="d-flex justify-content-around text-center pt-3 border-top mt-3">
                                <div>
                                    <span class="d-inline-block rounded-circle bg-success me-1" style="width: 8px; height: 8px;"></span>
                                    <span class="text-muted small">Approved</span>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $statusCounts['approved'] }}</h6>
                                </div>
                                <div>
                                    <span class="d-inline-block rounded-circle bg-warning me-1" style="width: 8px; height: 8px;"></span>
                                    <span class="text-muted small">Pending</span>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $statusCounts['pending'] }}</h6>
                                </div>
                                <div>
                                    <span class="d-inline-block rounded-circle bg-danger me-1" style="width: 8px; height: 8px;"></span>
                                    <span class="text-muted small">Rejected</span>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $statusCounts['rejected'] }}</h6>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Top Hiring Employers by Job Listings -->
            <div class="col-lg-7">
                <div class="card card-round border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Top Hiring Companies</h5>
                            <small class="text-muted">Employers with the highest recruitment activity</small>
                        </div>
                        <span class="badge bg-light text-primary border small px-2 py-1">
                            Top 5
                        </span>
                    </div>
                    <div class="card-body p-3">
                        @if($topEmployersByJobs->isEmpty())
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-building fa-3x mb-2 text-secondary opacity-50"></i>
                                <p class="mb-0">No active employers found.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted small">
                                        <tr>
                                            <th>Company</th>
                                            <th>Description</th>
                                            <th class="text-center">Jobs Posted</th>
                                            <th class="text-center">Applications</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($topEmployersByJobs as $topEmp)
                                            @php
                                                $jobCount = $topEmp->jobs->count();
                                                $appCount = $topEmp->jobs->sum(fn($j) => $j->applications->count());
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm me-2 bg-light rounded d-flex align-items-center justify-content-center text-primary fw-bold border">
                                                            {{ strtoupper(substr($topEmp->company_name ?? 'C', 0, 2)) }}
                                                        </div>
                                                        <div>
                                                            <div class="fw-bold text-dark text-truncate" style="max-width: 170px;">
                                                                {{ $topEmp->company_name }}
                                                            </div>
                                                            <small class="text-muted">{{ $topEmp->employer_name ?? 'N/A' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <small class="text-muted" title="{{ $topEmp->address }}">{{ Str::limit($topEmp->address ?? 'N/A', 25) }}</small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary text-white rounded-pill px-2">
                                                        {{ $jobCount }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info text-dark rounded-pill px-2">
                                                        {{ $appCount }}
                                                    </span>
                                                </td>
                                                
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Employers Full Directory & Report Table -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom pt-3 pb-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Employers Directory & Performance Breakdown</h5>
                            <small class="text-muted">Detailed view of all registered employer accounts and recruitment pipeline</small>
                        </div>
                        
                        <!-- Filter Tabs -->
                        <div class="d-flex align-items-center gap-1 flex-wrap">
                            <a href="{{ route('admin.employerReport') }}" 
                               class="btn btn-sm {{ empty($statusFilter) ? 'btn-primary' : 'btn-outline-secondary' }} btn-round">
                                All ({{ $totalEmployers }})
                            </a>
                            <a href="{{ route('admin.employerReport', ['status' => 'approved']) }}" 
                               class="btn btn-sm {{ $statusFilter === 'approved' ? 'btn-success text-white' : 'btn-outline-success' }} btn-round">
                                Approved ({{ $approvedEmployers }})
                            </a>
                            <a href="{{ route('admin.employerReport', ['status' => 'pending']) }}" 
                               class="btn btn-sm {{ $statusFilter === 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }} btn-round">
                                Pending ({{ $pendingEmployers }})
                            </a>
                            <a href="{{ route('admin.employerReport', ['status' => 'rejected']) }}" 
                               class="btn btn-sm {{ $statusFilter === 'rejected' ? 'btn-danger text-white' : 'btn-outline-danger' }} btn-round">
                                Rejected ({{ $rejectedEmployers }})
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        @if($employers->isEmpty())
                            <div class="text-center py-5">
                                <i class="fas fa-building fa-3x text-muted opacity-50 mb-3"></i>
                                <h6 class="fw-bold text-dark">No Employers Found</h6>
                                <p class="text-muted small mb-0">No employer accounts match your selected filter criteria.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted small">
                                        <tr>
                                            <th class="ps-4">Company<br>Details</th>
                                            <th>Contact Information</th>
                                            <th>Location</th>
                                           
                                            <th class="text-center">Jobs Posted</th>
                                            <th class="text-center">Applications</th>
                                            <th class="text-center">Registered Date</th>
                                           
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($employers as $emp)
                                            @php
                                                $jobCount = $emp->jobs->count();
                                                $appCount = $emp->jobs->sum(fn($j) => $j->applications->count());
                                            @endphp
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        
                                                        <div>
                                                            <div class="fw-bold text-dark">{{ $emp->company_name }}</div>
                                                            <div class="small text-muted">
                                                                </i> {{ $emp->employer_name ?? 'Not Specified' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="small text-dark fw-medium">{{ $emp->email }}</div>
                                                    <div class="small text-muted">
                                                        <i class="fas fa-phone me-1"></i> {{ $emp->phone ?? 'N/A' }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="small text-dark" title="{{ $emp->address }}">{{ Str::limit($emp->address ?? 'N/A', 35) }}</div>
                                                    @if($emp->website)
                                                        <div class="small">
                                                            <a href="{{ Str::startsWith($emp->website, ['http://', 'https://']) ? $emp->website : 'https://' . $emp->website }}" 
                                                               target="_blank" class="text-primary text-decoration-none">
                                                                <i class="fas fa-globe me-1"></i> Website
                                                            </a>
                                                        </div>
                                                    @endif
                                                </td>
                                                
                                                <td class="text-center">
                                                    <span class="badge bg-primary text-white rounded-pill px-3 py-1">
                                                        {{ $jobCount }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info text-dark rounded-pill px-3 py-1">
                                                        {{ $appCount }}
                                                    </span>
                                                </td>
                                                <td class="text-center small text-muted">
                                                    {{ $emp->created_at ? $emp->created_at->format('d M, Y') : 'N/A' }}
                                                </td>
                                                
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-between align-items-center p-3 border-top">
                                <div class="small text-muted">
                                    Showing {{ $employers->firstItem() ?? 0 }} to {{ $employers->lastItem() ?? 0 }} of {{ $employers->total() }} employers
                                </div>
                                <div>
                                    {{ $employers->links() }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Chart.js Configuration -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Status Pipeline Chart
    const statusCtx = document.getElementById('employerStatusChart');
    if (statusCtx) {
        new Chart(statusCtx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Approved', 'Pending', 'Rejected'],
                datasets: [{
                    data: [
                        {{ $statusCounts['approved'] }},
                        {{ $statusCounts['pending'] }},
                        {{ $statusCounts['rejected'] }}
                    ],
                    backgroundColor: [
                        '#10b981', // Emerald / Green
                        '#f59e0b', // Amber / Warning
                        '#ef4444'  // Red / Danger
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const total = {{ max(1, $totalEmployers) }};
                                const value = context.parsed;
                                const percentage = Math.round((value / total) * 100);
                                return ` ${context.label}: ${value} (${percentage}%)`;
                            }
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
.avatar-sm {
    width: 38px;
    height: 38px;
    font-size: 0.85rem;
}
.bg-success-subtle { background-color: #d1fae5 !important; }
.bg-warning-subtle { background-color: #fef3c7 !important; }
.bg-danger-subtle  { background-color: #fee2e2 !important; }
</style>
@endsection
