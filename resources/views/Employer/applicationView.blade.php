@extends('layouts.EmployerMaster')

@section('content')

<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2" style="padding-top: 70px;">
        <div>
            <h3 class="fw-bold text-dark mb-1">Job Applications</h3>
            <p class="text-muted mb-0">Overview of all candidate submissions across your job listings.</p>
        </div>
        <div>
            <span class="badge bg-light text-secondary border px-3 py-2 fs-6 fw-semibold">
                Total Submissions: {{ $applications->total() ?? $applications->count() }}
            </span>
        </div>
    </div>
    
    <!-- Filter Section -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body">
            <form method="GET" action="{{ route('Employer.applications.filter') }}" class="row g-3 align-items-end">
                
                <!-- Filter by Job Title -->
                <div class="col-md-3">
                    <label for="job_title" class="form-label fw-semibold text-dark">Job Title</label>
                    <select name="job_title" id="job_title" class="form-select">
                        <option value="">All Job Titles</option>
                        @foreach($jobs as $job)
                            <option value="{{ $job->job_title }}" {{ request('job_title') == $job->job_title ? 'selected' : '' }}>
                                {{ $job->job_title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter by Application Stage -->
                <div class="col-md-3">
                    <label for="status" class="form-label fw-semibold text-dark">Pipeline Stage</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Stages</option>
                        @foreach(\App\Models\Application::getStages() as $key => $stage)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $stage['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter by Created / Submission Date -->
                <div class="col-md-3">
                    <label for="created_date" class="form-label fw-semibold text-dark">Job Created Date</label>
                    <input type="date" name="created_date" id="created_date" class="form-control" value="{{ request('created_date') }}">
                </div>

                <!-- Filter & Reset Buttons -->
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3 flex-grow-1">
                        <i class="lni lni-funnel"></i> Apply Filters
                    </button>
                    <a href="{{ route('Employer.applicationView') }}" class="btn btn-outline-secondary px-3" title="Reset Filters">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Applications Table Card -->
    <div class="applications-card">
        <div class="table-responsive">
            <table class="table custom-table">
                <thead>
                    <tr>
                        <th>Candidate Profile</th>
                        <th>Position Applied</th>
                        <th>Experience & Education</th>
                        <th>Applied Date & Time</th>
                        <th>Status</th>
                        <th>Documents</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                        @php
                            $employee = $app->employee;
                            $employeeName = $employee->name ?? $employee->full_name ?? 'Employee';
                            $profilePhoto = $employee->profile_image ?? $employee->profile_photo ?? $employee->photo ?? $employee->avatar ?? null;
                        @endphp
                        <tr>
                            <!-- Candidate Details -->
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-wrapper">
                                        @if($profilePhoto)
                                            <img src="{{ asset('storage/' . $profilePhoto) }}" 
                                                 alt="{{ $employeeName }}" class="avatar-img" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">
                                        @else
                                            <span class="avatar-icon d-inline-flex align-items-center justify-content-center bg-light text-secondary rounded-circle" style="width: 40px; height: 40px;">
                                                <i class="lni lni-user"></i>
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $employeeName }}</div>
                                        <div class="text-muted small">
                                            <a href="mailto:{{ $employee->email ?? '' }}" class="text-decoration-none text-muted">{{ $employee->email ?? '' }}</a>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Job Applied For -->
                            <td>
                                <div class="fw-semibold text-dark">{{ $app->job->job_title ?? 'N/A' }}</div>
                                <span class="badge bg-light text-secondary border mt-1" style="font-size: 0.7rem;">{{ $app->job_id }}</span>
                            </td>

                            <!-- Experience & Education -->
                            <td>
                                <div class="text-dark fw-medium">
                                    <i class="lni lni-briefcase text-secondary me-1"></i> {{ $employee->work_experience ?? 0 }} Years
                                </div>
                                <div class="text-muted small mt-1">
                                    {{ $employee->highest_qualification ?? 'Not Specified' }}
                                </div>
                            </td>

                            <!-- Submission Date -->
                            <td>
                                <div class="text-dark">{{ \Carbon\Carbon::parse($app->applied_date)->format('M d, Y') }}</div>
                                <div class="text-muted small">{{ \Carbon\Carbon::parse($app->applied_date)->format('h:i A') }}</div>
                            </td>

                            <!-- Status Badge -->
                            <td>
                                <span class="badge-status {{ $app->status_badge_class }}">
                                    {{ $app->status_label }}
                                </span>
                            </td>

                            <!-- Resume Link -->
                            <td>
                                @php
                                    $resumeFile = $app->employee?->resume ?? null;
                                @endphp
                                @if($resumeFile)
                                    <a href="{{ asset('storage/' . $resumeFile) }}" target="_blank" class="btn-action-outline">
                                        <i class="lni lni-download"></i> Resume
                                    </a>
                                @else
                                    <span class="text-muted small fst-italic">Not Provided</span>
                                @endif
                            </td>

                            <!-- Action -->
                            <td class="text-end">
                                <a href="{{ route('Employer.applicationDetails', $app->application_id) }}" class="btn-action-primary">
                                    <i class="lni lni-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-4">
                                    <i class="lni lni-files text-secondary display-5 mb-3 d-inline-block"></i>
                                    <h5 class="text-dark fw-semibold mb-1">No applications submitted yet</h5>
                                    <p class="text-muted small mb-0">When candidates apply for your open listings, they will appear here.</p>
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
