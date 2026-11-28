@extends('layouts.EmployerMaster')

@section('content')
<div class="job-details-section section py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <!-- Top Navigation / Back Button -->
        <div class="row mb-4">
            <div class="col-12">
                <a href="{{ route('employer.jobs') }}" class="text-decoration-none text-muted fw-semibold">
                    <i class="lni lni-arrow-left me-1"></i> Back to My Job Postings
                </a>
            </div>
        </div>

        <!-- Job Header Overview Card -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center">
                    <div class="col-lg-8 col-md-7 col-12">
                        <div class="d-flex align-items-center mb-2">
                            <h2 class="fw-bold text-dark mb-0 me-3">{{ $job->job_title }}</h2>
                            @php
                                $isExpired = $job->is_expired;
                                $statusClass = $isExpired ? 'danger' : 'success';
                                $statusText = $isExpired ? 'Expired' : 'Active';
                            @endphp
                            <span class="badge bg-{{ $statusClass }} px-3 py-2" style="font-size: 0.8rem;">
                                {{ $statusText }}
                            </span>
                        </div>
                        <p class="text-muted mb-3">
                            <i class="lni lni-grid-alt me-1"></i> {{ $job->subcategory?->category?->category_name ?? 'N/A' }}
                            <span class="mx-2">•</span> 
                            <i class="lni lni-map-marker me-1"></i> {{ $job->location->name ?? 'N/A' }}{{ isset($job->location->district) ? ', ' . $job->location->district->name : '' }}
                        </p>
                        <div class="d-flex flex-wrap gap-3 text-secondary small" style="gap: 1.5rem;">
                            <div><i class="lni lni-calendar me-1"></i> Posted: {{ $job->created_at->format('M d, Y') }}</div>
                            <div><i class="lni lni-alarm me-1"></i> Deadline: {{ isset($job->last_apply_date) ? \Carbon\Carbon::parse($job->last_apply_date)->format('M d, Y') : 'N/A' }}</div>
                            <div><i class="lni lni-users me-1"></i> Total Applications: {{ $job->applications->count() }}</div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Detailed Specifications Grid -->
        <div class="row">
            <!-- Left Column: Job Description & Details -->
            <div class="col-lg-8 col-12 mb-4 mb-lg-0">
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 10px;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3" style="color: #111;">Job Description</h4>
                        <div class="text-muted" style="line-height: 1.8;">
                            {!! nl2br(e($job->job_description ?? 'No description provided.')) !!}
                        </div>
                    </div>
                </div>

                <!-- Recent Applicants for this Specific Job -->
                <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3" style="color: #111;">Recent Applications</h4>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light" style="font-size: 0.85rem; text-transform: uppercase;">
                                    <tr>
                                        <th>Candidate Name</th>
                                        <th>Applied Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($job->applications as $application)
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark">{{ $application->employee->name ?? 'Candidate' }}</div>
                                                <small class="text-muted">{{ $application->employee->email ?? '' }}</small>
                                            </td>
                                            <td class="text-muted small">
                                                {{ $application->created_at->format('M d, Y') }}
                                            </td>
                                            <td>
                                                <span class="badge-status {{ $application->status_badge_class }}">
                                                    {{ $application->status_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('Employer.applicationDetails', $application->application_id ?? $application->id) }}" class="btn btn-sm btn-outline-primary">
                                                    Review
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted">
                                                No candidates have applied for this position yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Job Summary Box -->
            <div class="col-lg-4 col-12">
                <div class="card border-0 shadow-sm" style="border-radius: 10px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4 pb-2 border-bottom">Job Overview</h5>
                        <ul class="list-unstyled mb-0" style="font-size: 0.95rem;">
                            <li class="mb-3 d-flex justify-content-between">
                                <span class="text-muted"><i class="lni lni-wallet me-2"></i> Salary:</span>
                                <span class="fw-bold text-dark">{{ $job->formatted_salary }}</span>
                            </li>
                            <li class="mb-3 d-flex justify-content-between">
                                <span class="text-muted"><i class="lni lni-briefcase me-2"></i> Job Type:</span>
                                <span class="fw-bold text-dark">{{ $job->job_type ?? 'Full Time' }}</span>
                            </li>
                            <li class="mb-3 d-flex justify-content-between">
                                <span class="text-muted"><i class="lni lni-graduation me-2"></i> Experience:</span>
                                <span class="fw-bold text-dark">{{ $job->formatted_experience }}</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span class="text-muted"><i class="lni lni-timer me-2"></i> Vacancy:</span>
                                <span class="fw-bold text-dark">{{ $job->vacancy ?? '1' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
