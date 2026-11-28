@extends('layouts.HomeMaster')
@section('content')
    <!-- End Header Area -->
    <style>
        .mt-4 { margin-top: 1.5rem; }
    </style>
    <!-- Start Breadcrumb Area -->
    <section class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <h2>Job Details</h2>
                <div class="breadcrumb-divider"></div>
                <p>Review the complete job description, required qualifications, and application information.</p>
                <div class="breadcrumb-links">
                    <a href="{{ route('home') }}">Home</a>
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
            
            <div class="job-action-buttons">
            
            <!-- <button class="btn btn-apply">
                <i class="lni lni-briefcase" style="margin-right: 6px; font-weight: bold;"></i> Apply Now
            </button> -->
            </div>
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