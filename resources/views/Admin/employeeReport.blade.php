@extends('layouts.AdminMaster')

@section('content')
<div class="container">
    <div class="page-inner">

        <!-- Top Header & Breadcrumb -->
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-1">Employee Analytics</h3>
                <p class="text-muted mb-0 small">
                    Visual insights and comprehensive directory of job seekers, qualifications, and account statuses.
                </p>
            </div>
            <div class="ms-md-auto py-2 py-md-0 d-flex gap-2">
                <a href="{{ route('admin.reports.employees.excel') }}" class="btn btn-success btn-round shadow-sm px-3">
                    <i class="fas fa-file-excel me-2"></i> Export to Excel
                </a>
                
            </div>
        </div>

        <!-- KPI Summary Cards Row -->
        <div class="row">
            <!-- Total Candidates -->
            <div class="col-sm-6 col-lg-4">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Total Candidates</p>
                                    <h4 class="card-title fw-bold mb-0 text-dark">{{ number_format($totalEmployees) }}</h4>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        Registered Job Seekers
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active / Verified Candidates -->
            <div class="col-sm-6 col-lg-4">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-user-check"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Active Accounts</p>
                                    <h4 class="card-title fw-bold mb-0 text-success">{{ number_format($activeEmployees) }}</h4>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Applications Submitted -->
            <div class="col-sm-6 col-lg-4">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category text-muted small mb-0">Total Applications</p>
                                    <h4 class="card-title fw-bold mb-0 text-info">{{ number_format($totalApplicationsSubmitted) }}</h4>
                                    <span class="text-muted small" style="font-size: 0.75rem;">
                                        Submissions Generated
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pie Charts Analytics Row -->
        <div class="row mt-2">
            <!-- Pie Chart 1: Candidate Account Status -->
            <div class="col-lg-6 mb-4">
                <div class="card card-round border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Candidate Status Distribution</h5>
                            <small class="text-muted">Proportion of active, pending, and inactive candidate profiles</small>
                        </div>
                        <span class="badge bg-light text-secondary border small px-2 py-1">
                            {{ number_format($totalEmployees) }} Total
                        </span>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-center">
                        @if($totalEmployees == 0)
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-chart-pie fa-3x mb-2 text-secondary opacity-50"></i>
                                <p class="mb-0">No employee records found.</p>
                            </div>
                        @else
                            <div style="height: 250px;" class="position-relative">
                                <canvas id="employeeStatusPieChart"></canvas>
                            </div>

                            <!-- Status breakdown badges -->
                            <div class="d-flex justify-content-around text-center pt-3 border-top mt-3">
                                <div>
                                    <span class="d-inline-block rounded-circle bg-success me-1" style="width: 8px; height: 8px;"></span>
                                    <span class="text-muted small">Active</span>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $statusDistribution['Active'] }}</h6>
                                </div>
                                <div>
                                    <span class="d-inline-block rounded-circle bg-warning me-1" style="width: 8px; height: 8px;"></span>
                                    <span class="text-muted small">Pending</span>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $statusDistribution['Pending'] }}</h6>
                                </div>
                                <div>
                                    <span class="d-inline-block rounded-circle bg-danger me-1" style="width: 8px; height: 8px;"></span>
                                    <span class="text-muted small">Inactive</span>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $statusDistribution['Inactive'] }}</h6>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Pie Chart 2: Education / Highest Qualification Distribution -->
            <div class="col-lg-6 mb-4">
                <div class="card card-round border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title fw-bold mb-0 text-dark">Education & Qualification Breakdown</h5>
                            <small class="text-muted">Academic background distribution among registered talent</small>
                        </div>
                        <span class="badge bg-light text-primary border small px-2 py-1">
                            {{ $qualificationCounts->count() }} Qualifications
                        </span>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-center">
                        @if($qualificationCounts->isEmpty())
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-graduation-cap fa-3x mb-2 text-secondary opacity-50"></i>
                                <p class="mb-0">No qualification details available.</p>
                            </div>
                        @else
                            <div style="height: 250px;" class="position-relative">
                                <canvas id="employeeQualificationPieChart"></canvas>
                            </div>

                            <!-- Top qualifications summary tags -->
                            <div class="d-flex justify-content-center flex-wrap gap-2 pt-3 border-top mt-3">
                                @foreach($qualificationCounts->take(4) as $qual => $count)
                                    <span class="badge bg-light text-dark border px-2 py-1 small">
                                        <strong>{{ $qual }}:</strong> {{ $count }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Card -->
        <div class="row mt-2">
            <div class="col-12">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom pt-3 pb-3">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                            <div>
                                <h5 class="card-title fw-bold mb-0 text-dark">Candidate Directory & Profile Performance</h5>
                                <small class="text-muted">Detailed records of candidate profiles, skill sets, and job search engagement</small>
                            </div>

                            <!-- Search & Filter Controls -->
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <form action="{{ route('admin.employeeReport') }}" method="GET" class="d-flex gap-2">
                                    @if($statusFilter)
                                        <input type="hidden" name="status" value="{{ $statusFilter }}">
                                    @endif
                                    
                                    <div class="input-group input-group-sm" style="width: 240px;">
                                        <input type="text" name="search" class="form-control" 
                                               placeholder="Search candidate, skill, ID..." 
                                               value="{{ $search }}">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if($search)
                                            <a href="{{ route('admin.employeeReport', array_filter(['status' => $statusFilter])) }}" 
                                               class="btn btn-outline-secondary">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Status Filter Pills -->
                        <div class="d-flex align-items-center gap-1 flex-wrap mt-3 pt-2 border-top">
                            <span class="text-muted small fw-bold me-2">Status:</span>
                            <a href="{{ route('admin.employeeReport', array_filter(['search' => $search])) }}" 
                               class="btn btn-xs {{ empty($statusFilter) ? 'btn-primary' : 'btn-outline-secondary' }} btn-round">
                                All ({{ $totalEmployees }})
                            </a>
                            <a href="{{ route('admin.employeeReport', array_filter(['status' => 'active', 'search' => $search])) }}" 
                               class="btn btn-xs {{ $statusFilter === 'active' ? 'btn-success text-white' : 'btn-outline-success' }} btn-round">
                                Active ({{ $activeEmployees }})
                            </a>
                            <a href="{{ route('admin.employeeReport', array_filter(['status' => 'pending', 'search' => $search])) }}" 
                               class="btn btn-xs {{ $statusFilter === 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }} btn-round">
                                Pending ({{ $pendingEmployees }})
                            </a>

                            
                        </div>
                    </div>

                    <div class="card-body p-0">
                        @if($employees->isEmpty())
                            <div class="text-center py-5">
                                <i class="fas fa-user-graduate fa-3x text-muted opacity-50 mb-3"></i>
                                <h6 class="fw-bold text-dark">No Candidate Records Found</h6>
                                <p class="text-muted small mb-0">No candidates match your selected criteria or search term.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light text-muted small">
                                        <tr>
                                            <th class="ps-4">Candidate Profile</th>
                                            <th>Contact Details</th>
                                            <th>Academic & Experience</th>
                                            <th>Key Technical Skills</th>
                                            <th class="text-center">Account Status</th>
                                            <th class="text-center">Applications</th>
                                            <th class="text-center">Registered Date</th>
                                            <th class="text-end pe-4">Resume</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($employees as $emp)
                                            @php
                                                $appCount = $emp->applications ? $emp->applications->count() : 0;
                                            @endphp
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        @if(!empty($emp->profile_image))
                                                            <img src="{{ asset('storage/' . $emp->profile_image) }}" 
                                                                 alt="{{ $emp->full_name }}" 
                                                                 class="avatar-sm rounded-circle me-3 object-fit-cover border"
                                                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($emp->full_name) }}&background=3b82f6&color=fff';">
                                                        @else
                                                            <div class="avatar-sm me-3 bg-light rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold border">
                                                                {{ strtoupper(substr($emp->full_name ?? 'C', 0, 2)) }}
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-bold text-dark">{{ $emp->full_name }}</div>
                                                            
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="small text-dark fw-medium">{{ $emp->email }}</div>
                                                    <div class="small text-muted">
                                                        <i class="fas fa-phone me-1"></i> {{ $emp->phone ?? 'N/A' }}
                                                    </div>
                                                    @if($emp->address)
                                                        <div class="small text-muted text-truncate" style="max-width: 170px;" title="{{ $emp->address }}">
                                                            <i class="fas fa-map-marker-alt me-1"></i> {{ $emp->address }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="small fw-bold text-dark">
                                                        {{ $emp->highest_qualification ?? 'Not Specified' }}
                                                    </div>
                                                    <div class="small text-muted">
                                                        {{ $emp->specialization ?? 'General' }}
                                                    </div>
                                                    <div class="small text-muted">
                                                        <i class="fas fa-briefcase me-1"></i>
                                                        {{ $emp->work_experience > 0 ? $emp->work_experience . ' yrs exp' : 'Fresher (0 yrs)' }}
                                                    </div>
                                                </td>
                                                <td style="max-width: 220px;">
                                                    @if(!empty($emp->skills) && is_array($emp->skills))
                                                        <div class="d-flex flex-wrap gap-1">
                                                            @foreach(array_slice($emp->skills, 0, 4) as $skill)
                                                                <span class="badge bg-light text-primary border small" style="font-size: 0.72rem;">
                                                                    {{ $skill }}
                                                                </span>
                                                            @endforeach
                                                            @if(count($emp->skills) > 4)
                                                                <span class="badge bg-light text-muted border small" style="font-size: 0.72rem;">
                                                                    +{{ count($emp->skills) - 4 }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <span class="text-muted small">No skills listed</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if(strtolower($emp->status ?? '') === 'active')
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 small">
                                                            <i class="fas fa-check-circle me-1"></i> Active
                                                        </span>
                                                    @elseif(strtolower($emp->status ?? '') === 'pending')
                                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1 small">
                                                            <i class="fas fa-clock me-1"></i> Pending
                                                        </span>
                                                    @else
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 small">
                                                            <i class="fas fa-ban me-1"></i> Inactive
                                                        </span>
                                                    @endif
                                                </td>
                                                
                                                <td class="text-center">
                                                    <span class="badge bg-info text-dark rounded-pill px-3 py-1">
                                                        {{ $appCount }}
                                                    </span>
                                                </td>
                                                <td class="text-center small text-muted">
                                                    {{ $emp->reg_date ? \Carbon\Carbon::parse($emp->reg_date)->format('d M, Y') : ($emp->created_at ? $emp->created_at->format('d M, Y') : 'N/A') }}
                                                </td>
                                                <td class="text-end pe-4">
                                                    @if(!empty($emp->resume))
                                                        <a href="{{ asset('storage/' . $emp->resume) }}" 
                                                           target="_blank" 
                                                           class="btn btn-sm btn-outline-primary btn-round" 
                                                           title="View Resume (PDF)">
                                                            <i class="fas fa-file-pdf"></i>
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">None</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-between align-items-center p-3 border-top">
                                <div class="small text-muted">
                                    Showing {{ $employees->firstItem() ?? 0 }} to {{ $employees->lastItem() ?? 0 }} of {{ $employees->total() }} candidates
                                </div>
                                <div>
                                    {{ $employees->links() }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Candidate Status Pie Chart
    const statusPieCtx = document.getElementById('employeeStatusPieChart');
    if (statusPieCtx) {
        new Chart(statusPieCtx.getContext('2d'), {
            type: 'pie',
            data: {
                labels: ['Active', 'Pending', 'Inactive'],
                datasets: [{
                    data: [
                        {{ $statusDistribution['Active'] }},
                        {{ $statusDistribution['Pending'] }},
                        {{ $statusDistribution['Inactive'] }}
                    ],
                    backgroundColor: [
                        '#10b981', // Emerald / Green
                        '#f59e0b', // Amber / Warning
                        '#ef4444'  // Rose / Red
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 14,
                            padding: 15,
                            font: { family: 'inherit', size: 12 }
                        }
                    },
                    tooltip: {
                        padding: 12,
                        callbacks: {
                            label: function (context) {
                                const total = {{ max(1, $totalEmployees) }};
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

    // 2. Candidate Qualification Pie Chart
    const qualPieCtx = document.getElementById('employeeQualificationPieChart');
    if (qualPieCtx) {
        const qualLabels = {!! json_encode($qualificationCounts->keys()) !!};
        const qualValues = {!! json_encode($qualificationCounts->values()) !!};

        const qualColors = [
            '#3b82f6', // Blue
            '#8b5cf6', // Violet
            '#06b6d4', // Cyan
            '#f59e0b', // Amber
            '#ec4899', // Pink
            '#10b981', // Green
            '#64748b'  // Slate
        ];

        new Chart(qualPieCtx.getContext('2d'), {
            type: 'pie',
            data: {
                labels: qualLabels,
                datasets: [{
                    data: qualValues,
                    backgroundColor: qualLabels.map((_, i) => qualColors[i % qualColors.length]),
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 14,
                            padding: 15,
                            font: { family: 'inherit', size: 12 }
                        }
                    },
                    tooltip: {
                        padding: 12,
                        callbacks: {
                            label: function (context) {
                                const total = {{ max(1, $totalEmployees) }};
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
    width: 40px;
    height: 40px;
    font-size: 0.85rem;
}
.bg-success-subtle { background-color: #d1fae5 !important; }
.bg-warning-subtle { background-color: #fef3c7 !important; }
.bg-danger-subtle  { background-color: #fee2e2 !important; }
.btn-xs {
    padding: 0.2rem 0.55rem;
    font-size: 0.75rem;
}
</style>
@endsection
