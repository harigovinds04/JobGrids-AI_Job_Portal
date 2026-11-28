@extends('layouts.HomeMaster') 

@section('content')
<div class="container mt-2 mb-5 pt-4 pb-4">
    <div class="text-center mb-5" style="margin-top: 80px;">
        <h2 class="font-weight-bold mb-2" style="color: #111827;">Browse Employers</h2>
        <p class="text-muted">Discover top companies looking for talent like you</p>
    </div>
    
    <div class="row">
        @forelse($employers as $employer)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm employer-minimal-card border-0" style="border-radius: 12px; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                <div class="card-body text-center d-flex flex-column align-items-center p-4">
                    
                    <!-- Logo or Fallback -->
                    @if(!empty($employer->logo))
                        <img src="{{ asset('storage/' . $employer->logo) }}" alt="{{ $employer->company_name }}" class="rounded-circle mb-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                        <div class="rounded-circle mb-3 shadow-sm d-flex align-items-center justify-content-center bg-light" style="width: 80px; height: 80px; border: 2px solid #e5e7eb;">
                            <span style="font-size: 1.75rem; font-weight: 800; color: #1e3a8a;">
                                {{ substr($employer->company_name, 0, 1) }}
                            </span>
                        </div>
                    @endif

                    <!-- Minimal Details -->
                    <h5 class="card-title mb-1" style="font-weight: 700; color: #111827;">
                        {{ $employer->company_name }}
                    </h5>
                    
                    @if(!empty($employer->address))
                    <p class="text-muted small mb-2 text-center" style="max-width: 90%;">
                        <i class="lni lni-map-marker text-primary"></i> {{ Str::limit($employer->address, 35) }}
                    </p>
                    @endif

                    @if(!empty($employer->website))
                    <p class="text-muted small mb-2">
                        <i class="lni lni-world text-primary"></i> 
                        <a href="{{ str_starts_with($employer->website, 'http') ? $employer->website : 'https://' . $employer->website }}" target="_blank" rel="noopener noreferrer" class="text-muted text-decoration-none">
                            {{ Str::limit(preg_replace('#^https?://#', '', $employer->website), 28) }}
                        </a>
                    </p>
                    @endif

                    @php
                        $activeJobsCount = $employer->jobs ? $employer->jobs->where('status', 'Active')->count() : 0;
                    @endphp
                    <div class="mb-3">
                        <span class="badge bg-light text-primary border px-2 py-1" style="font-size: 12px; font-weight: 500;">
                            <i class="lni lni-briefcase mr-1"></i> {{ $activeJobsCount }} {{ Str::plural('Job Opening', $activeJobsCount) }}
                        </span>
                    </div>

                    <!-- View Details Button -->
                    <a href="{{ route('Basic.EmpDetails', $employer->id) }}" class="btn btn-outline-primary btn-sm mt-auto w-100 rounded-pill" style="font-weight: 600;">
                        View Employer Details
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="p-5 bg-light rounded-3 shadow-sm d-inline-block" style="max-width: 500px;">
                <i class="lni lni-briefcase text-muted mb-3" style="font-size: 3rem; display: block;"></i>
                <h5 class="text-dark font-weight-bold">No Employers Found</h5>
                <p class="text-muted mb-0">There are currently no approved employers listed. Please check back later!</p>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection