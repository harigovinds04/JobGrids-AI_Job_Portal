@extends('layouts.EmployeeMaster')

@section('content')
<div class="container-fluid py-4">
    <!-- Breadcrumb & Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2" style="padding-top:70px">
        <div>
            <h3 class="fw-bold text-dark mb-1">My Job Applications</h3>
            <p class="text-muted mb-0">Track the real-time status and progress of positions you have applied for.</p>
        </div>
        <div>
            <span class="badge bg-light text-secondary border px-3 py-2 fs-6 fw-semibold">
                Total Applied: {{ $applications->total() ?? $applications->count() }}
            </span>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="lni lni-checkmark-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Applications Table Card -->
    <div class="applications-card">
        <div class="table-responsive">
            <table class="table custom-table">
                <thead>
                    <tr>
                        <th>Job Title & Company</th>
                        <th>Location & Type</th>
                        <th>Salary Offered</th>
                        <th>Applied Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                        <tr>
                            <!-- Job Title & Company -->
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $app->job->employer->logo ? asset('storage/' . $app->job->employer->logo) : asset('assets/images/jobs/default-logo.png') }}" 
                                         alt="Logo" class="company-logo-sm">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $app->job->job_title ?? 'N/A' }}</div>
                                        <div class="text-muted small">
                                            {{ $app->job->employer->company_name ?? 'Company Name' }} 
                                            <span class="badge bg-light text-secondary border ms-1" style="font-size: 0.65rem;">{{ $app->job_id }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Location & Type -->
                            <td>
                                <div class="text-dark"><i class="lni lni-map-marker text-muted me-1"></i>{{ $app->job->location->name ?? 'N/A' }}</div>
                                <span class="badge bg-light text-dark border mt-1" style="font-size: 0.7rem;">{{ $app->job->employment_type ?? 'N/A' }}</span>
                            </td>

                            <!-- Salary -->
                            <td>
                                <div class="fw-semibold text-dark">{{ $app->job->formatted_salary }}</div>
                                <small class="text-muted">Annual package</small>
                            </td>

                            <!-- Applied Date -->
                            <td>
                                <div class="text-dark">{{ \Carbon\Carbon::parse($app->applied_date)->format('M d, Y') }}</div>
                                <div class="text-muted small">{{ \Carbon\Carbon::parse($app->applied_date)->diffForHumans() }}</div>
                            </td>

                            <!-- Application Status -->
                            <td>
                                <span class="badge-status {{ $app->status_badge_class }}">
                                    {{ $app->status_label }}
                                </span>
                                <div class="text-muted small mt-1">
                                    <small class="text-muted">Updated: </small>{{ \Carbon\Carbon::parse($app->updated_at)->format('M d, Y') }}
                                </div>
                            </td>

                            <!-- Action Button -->
                            <td class="text-end">
                                <a href="{{ route('employee.jobs.details', $app->job->id) }}" class="btn-action">
                                    <i class="lni lni-eye"></i> View Job
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="lni lni-briefcase text-secondary display-5 mb-3 d-inline-block"></i>
                                    <h5 class="text-dark fw-semibold mb-1">No Applications Found</h5>
                                    <p class="text-muted small mb-3">You haven't submitted any job applications yet.</p>
                                    <a href="{{ route('employee.profile') }}" class="btn btn-primary btn-sm px-4">Browse Open Jobs</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($applications, 'links') && $applications->hasPages())
            <div class="px-4 py-3 border-top bg-light">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection