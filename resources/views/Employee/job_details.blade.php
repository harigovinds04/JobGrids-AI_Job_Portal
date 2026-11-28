@extends('layouts.EmployeeMaster')
@section('content')
    <!-- End Header Area -->
    <style>
        .mt-4 { margin-top: 1.5rem; }
        .action-btn-group { display: flex; flex-direction: column; gap: 10px; margin-top: 15px; }
        .action-btn-group a { text-align: center; padding: 10px; border-radius: 5px; text-decoration: none; }
    </style>
    <!-- Start Breadcrumb Area -->
    <section class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <h2>Job Details</h2>
                <div class="breadcrumb-divider"></div>
                <p>Review the complete job description, required qualifications, and application information.</p>
                <div class="breadcrumb-links">
                    <a href="{{ route('employee.profile') }}">Home</a>
                    <span>|</span>
                    <a href="#">Job Details</a>
                </div>
            </div>
        </div>
    </section>
    <!-- End Breadcrumb Area -->
    
    <section class="job-details-section">
      <div class="job-details-container">
        
        <div class="job-left-column">
          <div class="job-main-content">
          <div class="job-header">
            <div class="job-title-group">
              <div class="company-logo">
                <img src="{{ $job->employer->logo ? asset('storage/' . $job->employer->logo) : asset('assets/images/jobs/default-logo.png') }}" alt="{{ $job->employer->company_name ?? 'Company' }}">
              </div>
              <div class="job-title-text">
                <h2>{{ $job->job_title }}</h2> <br>
                <div class="job-meta">
                  <span style="margin-right: 15px;">
                    <i class="lni lni-briefcase" style="font-size: 1.1em; color: #555;"></i> 
                    {{ $job->company_name ?? ($job->employer->company_name ?? 'N/A') }}
                </span>
                 <span>
                    <i class="lni lni-map-marker" style="font-size: 1.1em; color: #555;"></i> 
                    {{ $job->location->name ?? 'N/A' }}{{ isset($job->location->district) ? ', ' . $job->location->district->name : '' }} 
                 </span>
                </div>
              </div>
            </div>
            <div class="job-salary-badge">
              <div class="badge-full-time">{{ $job->employment_type ?? 'N/A' }}</div>
            </div>
          </div>

          <div class="job-section">
            <h3>Job Description</h3>
            @if (!empty($job->job_description))
                <p>{!! nl2br(e($job->job_description)) !!}</p>
            @else
                <p>No job description provided.</p>
            @endif
          </div>

          @if (!empty($job->responsibilities))
          <div class="job-section">
            <h3>Responsibilities</h3>
            <p>{!! nl2br(e($job->responsibilities)) !!}</p>
          </div>
          @endif

          @if (!empty($job->qualification) || !empty($job->skills))
          <div class="job-section">
            <h3>Education & Required Skills</h3>
            <ul>
              @if (!empty($job->qualification))
                  <li><strong>Qualification:</strong> {{ $job->qualification }}</li>
              @endif
              @if (!empty($job->skills))
                <li>
                    <strong>Skills:</strong>

                    <div class="d-flex flex-wrap gap-2 mt-2">
                        @foreach($job->skills as $skill)
                            <span class="badge bg-light text-dark border">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </li>
            @endif
            </ul>
          </div>
          @endif
        </div>

        <!-- Selection Process Area -->
        <x-selection-process :job="$job" />
      </div>

      <div class="job-sidebar">
          <!-- Job Overview Card -->
          <div class="sidebar-card">
            <h4>Job Overview</h4>
            <ul class="overview-list">
              <li><strong>Published on:</strong> {{ $job->created_at ? \Carbon\Carbon::parse($job->created_at)->format('M d, Y') : 'N/A' }}</li>
              <li><strong>Vacancy:</strong> {{ $job->no_of_vacancies ?? 0 }}</li>
              <li><strong>Employment Status:</strong> {{ $job->employment_type ?? 'N/A' }}</li>
              <li>
                <strong>Experience:</strong>
                {{ $job->formatted_experience }}
            </li>
              <li><strong>Job Location:</strong> {{ $job->location->name ?? 'N/A' }}</li>
              <li><strong>Salary:</strong> {{ $job->formatted_salary }}</li>
              <li><strong>Application Deadline:</strong> 
                  @if ($job->last_apply_date)
                      {{ \Carbon\Carbon::parse($job->last_apply_date)->format('M d, Y') }}
                  @else
                      Not specified
                  @endif
              </li>
            </ul>
            
                        <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success" style="padding: 10px; margin-bottom: 15px; border-radius: 5px; background-color: #d4edda; color: #155724;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error') || session('warning'))
                <div class="alert alert-warning" style="padding: 10px; margin-bottom: 15px; border-radius: 5px; background-color: #fff3cd; color: #856404;">
                    {{ session('error') ?? session('warning') }}
                </div>
            @endif

            <div class="job-action-buttons action-btn-group">
                @php
                    $employee = Auth::guard('employee')->user()?->employee ?? (Auth::user()?->role === 'employee' ? (Auth::user()->employee ?? null) : null);
                    $hasApplied = $employee ? \App\Models\Application::where(function($q) use ($employee) {
                        $q->where('employee_id', $employee->login_id)->orWhere('employee_id', $employee->id);
                    })->where('job_id', $job->job_id)->exists() : false;
                    $isExpired = $job->is_expired || ($job->status === 'Expired') || ($job->last_apply_date && now()->startOfDay()->gt($job->last_apply_date));
                    $isProfileComplete = $employee ? $employee->isProfileComplete() : true;
                @endphp

                @if($hasApplied)
                    <button class="btn btn-success" disabled style="width: 100%; padding: 10px; background-color: #28a745; color: #fff; border: none; border-radius: 5px;">
                        <i class="lni lni-checkmark-circle"></i> Applied
                    </button>
                @elseif($isExpired)
                    <button class="btn btn-secondary" disabled style="width: 100%; padding: 10px; background-color: #6c757d; color: #fff; border: none; border-radius: 5px;">
                        <i class="lni lni-close"></i> Application Closed
                    </button>
                @elseif($employee && !$isProfileComplete)
                    <div class="alert alert-warning p-3 border-0 rounded-3 shadow-sm mb-2 text-start">
                        <div class="d-flex align-items-start gap-2">
                            <i class="lni lni-warning fs-4 text-warning mt-1"></i>
                            <div>
                                <strong class="d-block text-dark">Profile Incomplete</strong>
                                <small class="text-muted d-block mb-2">You must complete your profile before applying for this job.</small>
                                <a href="{{ route('employee.profile.edit') }}" class="btn btn-warning btn-sm fw-bold">
                                    <i class="lni lni-pencil-alt me-1"></i> Complete Profile to Apply
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <form action="{{ route('jobs.apply', $job->job_id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm w-100 fw-bold py-3 text-uppercase" style="border: none; cursor: pointer; letter-spacing: 0.5px; transition: all 0.3s ease;">
                        <i class="lni lni-briefcase me-2" style="font-weight: bold;"></i> Apply Now
                    </button>
                </form>
                @endif
            </div>

          <!-- Employer Information Card -->
          <div class="sidebar-card mt-4">
            <h4>Employer Information</h4>
            <div style="margin-bottom: 15px;">
                <strong style="font-size: 1.1em; display: block; margin-bottom: 5px;">
                    {{ $job->company_name ?? ($job->employer->company_name ?? 'N/A') }}
                </strong>
                <span style="color: #666; font-size: 0.9em;">
                    Contact Person: {{ $job->employer->employer_name ?? 'N/A' }}
                </span>
            </div>
            
            <ul class="overview-list" style="border-top: 1px solid #eee; padding-top: 15px;">
                @if (!empty($job->employer->email))
                    <li>
                        <strong>Email:</strong> 
                        <a href="mailto:{{ $job->employer->email }}">{{ $job->employer->email }}</a>
                    </li>
                @endif
                
                @if (!empty($job->employer->phone))
                    <li>
                        <strong>Phone:</strong> {{ $job->employer->phone }}
                    </li>
                @endif
                
                @if (!empty($job->employer->website))
                    <li>
                        <strong>Website:</strong> 
                        <a href="{{ $job->employer->website }}" target="_blank">{{ $job->employer->website }}</a>
                    </li>
                @endif
                
                @if (!empty($job->employer->address))
                    <li>
                        <strong>Address:</strong> {{ $job->employer->address }}
                    </li>
                @endif
            </ul>
          </div>

        </div>

      </div>
    </section>
 
@endsection