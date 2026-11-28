@extends('layouts.EmployeeMaster') 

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
                            <a href="{{ $jobs->website }}" class="text-muted text-decoration-none">
                                {{ $jobs->website }}
                            </a>
                        </div>
                    </div>

                    <h5>Address</h5>
                    <div class="info-item">
                        <i class="lni lni-map-marker"></i>
                        <div>
                            <span class="text-muted">{{ $jobs->address }}</span>
                        </div>
                    </div>
                </div>

                <!-- Column 3: System Info & Credentials -->
                <div class="col-lg-4 col-md-12 mb-4 info-section">
                    <h5>System Information</h5>
                    <div class="info-item">
                        
                        
                    </div>
                    <div class="info-item mb-4 pb-2">
                        <i class="lni lni-calendar"></i>
                        <div>
                            <strong>Registration Date:</strong> 
                            <span class="text-muted">
                                {{ \Carbon\Carbon::parse($jobs->reg_date)->format('M d, Y') }}
                            </span>
                        </div>
                    </div>

                    
                    
                </div>
            </div>
        </div>

    </div>
</div>
@endsection