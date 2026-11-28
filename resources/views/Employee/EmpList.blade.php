@extends('layouts.EmployeeMaster') 

@section('content')
<div class="container mt-2 mb-5 pt-4 pb-4">
    <div class="text-center mb-5" style="margin-top: 80px;">
    <h2 class="font-weight-bold mb-2" style="color: #111827;">Browse Employers</h2>
    <p class="text-muted">Discover top companies looking for talent like you</p>
</div>
    
    <div class="row">
        <!-- Assuming you pass a collection of employers as $employers from your route/controller -->
        @foreach($employers as $employer)
        <div class="col-lg-4 col-md-6 mb-4">
            <!-- Card linking to the displayEmp blade -->
            <div class="card h-100 shadow-sm employer-minimal-card">
                <div class="card-body text-center d-flex flex-column align-items-center">
                    
                    <!-- Logo or Fallback (matching displayEmp style) -->
                    @if(!empty($employer->logo))
                        <img src="{{ asset('storage/' . $employer->logo) }}" alt="Logo" class="rounded-circle mb-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                        <div class="rounded-circle mb-3 shadow-sm d-flex align-items-center justify-content-center bg-light" style="width: 80px; height: 80px;">
                            <span style="font-size: 1.5rem; font-weight: 800; color: #1e3a8a;">
                                {{ substr($employer->company_name, 0, 1) }}
                            </span>
                        </div>
                    @endif

                    <!-- Minimal Details -->
                    <h5 class="card-title mb-1" style="font-weight: 700; color: #111827;">
                        {{ $employer->company_name }}
                    </h5>
                    
                    <p class="text-muted small mb-2">
                        <i class="lni lni-map-marker"></i> {{ Str::limit($employer->address, 30) }}
                    </p>

                    <!-- View Details Button -->
                    <!-- This links to the displayEmp route, passing the employer's ID -->
                    <a href="{{ route('Employee.EmpDetails', $employer->id) }}" class="btn btn-outline-primary btn-sm mt-auto w-100 rounded-pill">
                        View Employer Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection