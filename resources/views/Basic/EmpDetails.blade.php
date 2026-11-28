@extends('layouts.HomeMaster') 

@section('content')

<div class="container mt-2 mb-5 pt-4 pb-4">
    
    <!-- Main Card -->
    <div class="card employer-profile-card bg-white shadow" style="margin-top: 80px;">
        <!-- Top Header Section (Logo & Basic Info) -->
        <div class="profile-header-bg d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center">
                @if(!empty($jobs->logo))
                    <img src="{{ asset('storage/' . $jobs->logo) }}" alt="Logo" class="company-logo-img mr-4">
                @else
                    <!-- Fallback if no logo exists -->
                    <div class="company-logo-img mr-4 d-flex align-items-center justify-content-center bg-white shadow-sm">
                        <span style="font-size: 2rem; font-weight: 800; color: #1e3a8a;">
                            {{ substr($jobs->company_name, 0, 1) }}
                        </span>
                    </div>
                @endif
                <div>
                    <h3 class="mb-1" style="font-weight: 700; font-size: 1.8rem; color: #111827;">
                        {{ $jobs->company_name }}
                    </h3>
                    
                </div>
            </div>
            
        </div>

        <!-- Card Body with 3 Columns -->
        <div class="card-body p-4 p-lg-5">
            <div class="row">
                <!-- Column 1: Key Contact & Description -->
                <div class="col-lg-4 col-md-6 mb-4 info-section">
                    <h5>Key Contact</h5>
                    <div class="d-flex align-items-center mb-4 pb-2">
                        <div class="icon-avatar">
                            <i class="lni lni-user"></i>
                        </div>
                        <div>
                            <h6 class="mb-0" style="font-weight: 600; font-size: 16px;">{{ $jobs->employer_name }}</h6>
                            <span class="text-muted" style="font-size: 14px;">Contact Person</span>
                        </div>
                    </div>

                    <h5>Company Description</h5>
                    <p class="text-muted pr-3" style="font-size: 14px; line-height: 1.7;">
                        {{ $jobs->description }}
                    </p>
                </div>

                <!-- Column 2: Contact Info & Address -->
                <div class="col-lg-4 col-md-6 mb-4 info-section">
                    <h5>Contact Information</h5>
                    <div class="info-item">
                        <i class="lni lni-envelope"></i>
                        <div>
                            <strong>Email:</strong> <span class="text-muted">{{ $jobs->email }}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="lni lni-phone"></i>
                        <div>
                            <strong>Phone:</strong> <span class="text-muted">{{ $jobs->phone }}</span>
                        </div>
                    </div>
                    <div class="info-item mb-4 pb-2">
                        <i class="lni lni-world"></i>
                        <div>
                            <strong>Website:</strong> 
                            @if(!empty($jobs->website))
                            <a href="{{ str_starts_with($jobs->website, 'http') ? $jobs->website : 'https://' . $jobs->website }}" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-none">
                                {{ $jobs->website }}
                            </a>
                            @else
                            <span class="text-muted">Not specified</span>
                            @endif
                        </div>
                    </div>

                    <h5>Address</h5>
                    <div class="info-item">
                        <i class="lni lni-map-marker"></i>
                        <div>
                            <span class="text-muted">{{ $jobs->address ?? 'Not specified' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Column 3: System Info & Credentials -->
                <div class="col-lg-4 col-md-12 mb-4 info-section">
                    <h5>System Information</h5>
                    
                    <div class="info-item mb-4 pb-2">
                        <i class="lni lni-calendar"></i>
                        <div>
                            <strong>Registration Date:</strong> 
                            <span class="text-muted">
                                {{ $jobs->reg_date ? \Carbon\Carbon::parse($jobs->reg_date)->format('M d, Y') : ($jobs->created_at ? $jobs->created_at->format('M d, Y') : 'N/A') }}
                            </span>
                        </div>
                    </div>

                    
                    
                </div>
            </div>

            @if($jobs->jobs && $jobs->jobs->count() > 0)
            <div class="mt-5 pt-4 border-top">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0" style="font-weight: 700; color: #111827;">Open Positions at {{ $jobs->company_name }}</h4>
                    <span class="badge bg-primary text-white px-3 py-2" style="font-size: 13px; border-radius: 20px;">
                        {{ $jobs->jobs->where('status', 'Active')->count() }} Active {{ Str::plural('Listing', $jobs->jobs->where('status', 'Active')->count()) }}
                    </span>
                </div>
                <div class="row">
                    @forelse($jobs->jobs as $job)
                    <div class="col-lg-6 col-md-12 mb-3">
                        <div class="card h-100 border p-3 rounded shadow-sm">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-1" style="font-weight: 600;">
                                    <a href="{{ route('job_details', $job->id) }}" class="text-dark text-decoration-none">
                                        {{ $job->job_title }}
                                    </a>
                                </h6>
                                <span class="badge bg-{{ $job->status === 'Active' ? 'success' : 'secondary' }} small text-white px-2 py-1">
                                    {{ $job->status }}
                                </span>
                            </div>
                            <p class="text-muted small mb-3">
                                <i class="lni lni-map-marker text-primary"></i> {{ $job->location->district->district_title ?? 'Kerala' }} 
                                &bull; <i class="lni lni-briefcase text-primary"></i> {{ $job->job_type ?? 'Full Time' }}
                                @if(!empty($job->salary_range))
                                &bull; <i class="lni lni-coin text-primary"></i> {{ $job->salary_range }}
                                @endif
                            </p>
                            <div class="mt-auto">
                                <a href="{{ route('job_details', $job->id) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                    View Job <i class="lni lni-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <p class="text-muted">No active job listings currently available.</p>
                    </div>
                    @endforelse
                </div>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection