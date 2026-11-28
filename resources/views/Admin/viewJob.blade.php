@extends('layouts.AdminMaster')

@section('content')
<div class="page-inner pt-5 mt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 text-gray-800 mb-1 pt-3">
                <b>Live Job Details</b>
            </h2>
            <p class="text-muted mb-0">
                Viewing live and published job listing details.
            </p>
        </div>
        <a href="{{ route('admin.manageJob') }}" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to Live Jobs
        </a>
    </div>

    <!-- Status Alert -->
    @php
        $isExpired = $job->is_expired || ($job->status === 'Expired');
    @endphp
    @if($isExpired)
        <div class="alert alert-danger shadow-sm border-left-danger d-flex align-items-center">
            <i class="fas fa-clock text-danger mr-3 fa-lg"></i>
            <div>
                <strong>Job Expired:</strong> The application deadline for this job posting has passed ({{ $job->last_apply_date ? \Carbon\Carbon::parse($job->last_apply_date)->format('d M Y') : 'N/A' }}). The posting is closed for candidate applications.
            </div>
        </div>
    @else
        <div class="alert alert-success shadow-sm border-left-success d-flex align-items-center">
            <i class="fas fa-broadcast-tower text-success mr-3 fa-lg"></i>
            <div>
                <strong>Active Live Job:</strong> This job posting is live and accepting applications.
            </div>
        </div>
    @endif

    <div class="row">
        <!-- Left Column: Job Details -->
        <div class="col-lg-8">
            <!-- Job Information Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-briefcase mr-2"></i> Job Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-4 border-bottom pb-3">
                        <small class="text-uppercase text-muted font-weight-bold">Job Title</small>
                        <h3 class="font-weight-bold text-dark mt-1 mb-1">
                            {{ $job->job_title }}
                        </h3>
                        <p class="text-muted mb-0">
                            Job ID: <strong>#{{ $job->job_id }}</strong>
                        </p>
                    </div>
                
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">Employment Type</small>
                            <span class="badge badge-info px-2 py-1">
                                {{ $job->employment_type ?? 'N/A' }}
                            </span>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">Salary (Annual Package)</small>
                            <strong class="text-success h5 mb-0">
                                {{ $job->formatted_salary }}
                            </strong>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">Job Category / Subcategory</small>
                            <strong class="text-dark">
                                {{ $job->subcategory->category->category_name ?? 'N/A' }} / 
                                {{ $job->subcategory->subcategory_name ?? 'N/A' }}
                            </strong>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">Experience Required</small>
                            <strong class="text-dark">
                                {{ $job->formatted_experience }}
                            </strong>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">Qualification</small>
                            <strong class="text-dark">
                                {{ $job->qualification ?? 'Not specified' }}
                            </strong>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">Vacancies</small>
                            <strong class="text-dark">
                                {{ $job->no_of_vacancies ?? 0 }}
                            </strong>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">Application Deadline</small>
                            <strong class="text-dark">
                                @if ($job->last_apply_date)
                                    {{ \Carbon\Carbon::parse($job->last_apply_date)->format('d M Y') }}
                                @else
                                    Not specified
                                @endif
                            </strong>
                        </div>

                        <div class="col-md-6 mb-4">
                            <small class="text-muted d-block mb-1">Location / District</small>
                            <strong class="text-dark">
                                {{ $job->location->name ?? 'N/A' }}{{ isset($job->location->district) ? ', ' . $job->location->district->name : '' }}
                            </strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Job Description Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-file-alt mr-2"></i> Job Description
                    </h6>
                </div>
                <div class="card-body text-dark">
                    @if (!empty($job->job_description))
                        {!! nl2br(e($job->job_description)) !!}
                    @else
                        <p class="text-muted font-italic mb-0">No job description provided.</p>
                    @endif
                </div>
            </div>

            <!-- Responsibilities Card -->
            @if (!empty($job->responsibilities))
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-white">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-tasks mr-2"></i> Responsibilities
                        </h6>
                    </div>
                    <div class="card-body text-dark">
                        {!! nl2br(e($job->responsibilities)) !!}
                    </div>
                </div>
            @endif

            <!-- Skills Required Card -->
            @if (!empty($job->skills_required))
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-white">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-tools mr-2"></i> Required Skills
                        </h6>
                    </div>
                    <div class="card-body text-dark">
                        {!! nl2br(e($job->skills_required)) !!}
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Sidebar -->
        <div class="col-lg-4">
            <!-- Employer Information Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-building mr-2"></i> Employer Information
                    </h6>
                </div>
                <div class="card-body">
                    <h5 class="font-weight-bold text-dark mb-1">
                        <b>{{ $job->company_name ?? ($job->employer->company_name ?? 'N/A') }}</b>
                    </h5>
                    <p class="text-muted mb-3">
                        Employer Name: {{ $job->employer->employer_name ?? 'N/A' }}
                    </p>
                    <hr>
                    <ul class="list-unstyled mb-0">
                        @if (!empty($job->employer->email))
                            <li class="mb-3">
                                <i class="fas fa-envelope text-muted mr-2 w-20px text-center"></i>
                                <a href="mailto:{{ $job->employer->email }}" class="text-dark">{{ $job->employer->email }}</a>
                            </li>
                        @endif

                        @if (!empty($job->employer->phone))
                            <li class="mb-3">
                                <i class="fas fa-phone text-muted mr-2 w-20px text-center"></i>
                                <span class="text-dark">{{ $job->employer->phone }}</span>
                            </li>
                        @endif

                        @if (!empty($job->employer->website))
                            <li class="mb-3">
                                <i class="fas fa-globe text-muted mr-2 w-20px text-center"></i>
                                    {{ $job->employer->website }}
                            </li>
                        @endif

                        @if (!empty($job->employer->address))
                            <li>
                                <i class="fas fa-map-marker-alt text-muted mr-2 w-20px text-center"></i>
                                <span class="text-dark">{{ $job->employer->address }}</span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Live Job Status Card -->
            <div class="card shadow mb-4 {{ ($job->is_expired || $job->status === 'Expired') ? 'border-left-danger' : 'border-left-success' }}">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-{{ ($job->is_expired || $job->status === 'Expired') ? 'danger' : 'success' }}">
                        <i class="fas fa-info-circle mr-2"></i> Listing Status
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        @if($job->is_expired)
                            <span class="badge badge-danger px-3 py-2 font-weight-bold">
                                <i class="fas fa-clock mr-1"></i> Expired
                            </span>
                        @else
                            <span class="badge badge-success px-3 py-2 font-weight-bold">
                                <i class="fas fa-check-circle mr-1"></i> Active
                            </span>
                        @endif
                    </div>
                    <ul class="list-unstyled mb-0" style="font-size: 0.95rem;">
                        <li class="mb-2 d-flex justify-content-between">
                            <span class="text-muted">Posted On:</span>
                            <strong>{{ $job->created_at->format('d M Y') }}</strong>
                        </li>
                        <li class="mb-2 d-flex justify-content-between">
                            <span class="text-muted">Deadline:</span>
                            <strong>{{ $job->last_apply_date ? \Carbon\Carbon::parse($job->last_apply_date)->format('d M Y') : 'No deadline' }}</strong>
                        </li>
                        <li class="mb-3 d-flex justify-content-between">
                            <span class="text-muted">Applications:</span>
                            <span class="badge badge-primary px-2 py-1">{{ $job->applications()->count() }} Received</span>
                        </li>
                    </ul>
                    <div class="pt-3 border-top">
                        <a href="{{ route('admin.manageJob') }}" class="btn btn-outline-primary btn-block shadow-sm">
                            <i class="fas fa-list mr-1"></i> View All Live Jobs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection