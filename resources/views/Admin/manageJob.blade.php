@extends('layouts.AdminMaster')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 text-gray-800 mb-1">
                Job Postings Management
            </h2>
            <p class="text-muted mb-0 small">
                Monitor and manage all active live postings and expired listings.
            </p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge badge-success px-3 py-2 mr-2" style="font-size: 0.9rem;">
                <i class="fas fa-check-circle mr-1"></i> Active: {{ $totalActive ?? 0 }}
            </span>
            <span class="badge badge-danger px-3 py-2" style="font-size: 0.9rem;">
                <i class="fas fa-clock mr-1"></i> Expired: {{ $totalExpired ?? 0 }}
            </span>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Status Filter Navigation Tabs -->
    <div class="mb-3">
        <div class="btn-group" role="group" aria-label="Job Status Filter">
            <a href="{{ route('admin.manageJob') }}" 
               class="btn btn-sm {{ empty($status) ? 'btn-primary' : 'btn-outline-primary' }}">
                All Jobs ({{ $totalAll ?? 0 }})
            </a>
            <a href="{{ route('admin.manageJob', ['status' => 'Active']) }}" 
               class="btn btn-sm {{ ($status === 'Active') ? 'btn-success text-white' : 'btn-outline-success' }}">
                <i class="fas fa-check-circle mr-1"></i> Active Live ({{ $totalActive ?? 0 }})
            </a>
            <a href="{{ route('admin.manageJob', ['status' => 'Expired']) }}" 
               class="btn btn-sm {{ ($status === 'Expired') ? 'btn-danger text-white' : 'btn-outline-danger' }}">
                <i class="fas fa-clock mr-1"></i> Expired ({{ $totalExpired ?? 0 }})
            </a>
        </div>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-briefcase mr-1"></i> 
                @if($status === 'Active')
                    Active Live Job Listings
                @elseif($status === 'Expired')
                    Expired Job Listings
                @else
                    All Job Listings
                @endif
            </h6>
            <span class="text-muted small">Showing {{ $jobs->firstItem() ?? 0 }}-{{ $jobs->lastItem() ?? 0 }} of {{ $jobs->total() }}</span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover w-100 align-middle">
                    <thead class="thead-dark">
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th>Job ID</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Salary (LPA)</th>
                            <th>Type</th>
                            <th>Deadline</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 100px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($jobs as $job)
                            @php
                                $isExpired = $job->is_expired || ($job->status === 'Expired');
                            @endphp
                            <tr class="{{ $isExpired ? 'table-light' : '' }}">
                                <td class="align-middle text-center text-muted">
                                    {{ $loop->iteration + ($jobs->currentPage() - 1) * $jobs->perPage() }}
                                </td>
                                
                                <td class="align-middle font-monospace text-primary fw-bold">
                                    #{{ $job->job_id ?? 'N/A' }}
                                </td>

                                <td class="align-middle">
                                    <strong>{{ $job->job_title }}</strong>
                                    <div class="text-muted small">
                                        {{ $job->subcategory->category->category_name ?? 'Category N/A' }}
                                    </div>
                                </td>

                                <td class="align-middle">
                                    <strong>{{ $job->company_name ?? ($job->employer->company_name ?? 'N/A') }}</strong>
                                </td>

                                <td class="align-middle">
                                    <i class="fas fa-map-marker-alt text-muted mr-1"></i>
                                    {{ $job->location->name ?? 'N/A' }}
                                </td>

                                <td class="align-middle text-nowrap">
                                    <span class="badge badge-light border text-dark">
                                        {{ $job->formatted_salary }}
                                    </span>
                                </td>

                                <td class="align-middle">
                                    <span class="badge badge-info text-white">
                                        {{ $job->employment_type ?? 'Full-time' }}
                                    </span>
                                </td>

                                <td class="align-middle text-nowrap">
                                    @if ($job->last_apply_date)
                                        @if($isExpired)
                                            <span class="text-danger fw-bold" title="Application deadline has passed">
                                                <i class="far fa-calendar-times mr-1"></i>
                                                {{ \Carbon\Carbon::parse($job->last_apply_date)->format('d M Y') }}
                                            </span>
                                        @else
                                            <span class="text-dark">
                                                <i class="far fa-calendar-alt text-muted mr-1"></i>
                                                {{ \Carbon\Carbon::parse($job->last_apply_date)->format('d M Y') }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">No deadline</span>
                                    @endif
                                </td>

                                <td class="align-middle text-center">
                                    @if ($isExpired)
                                        <span class="badge badge-danger px-2 py-1">
                                            <i class="fas fa-clock mr-1"></i> Expired
                                        </span>
                                    @else
                                        <span class="badge badge-success px-2 py-1">
                                            <i class="fas fa-check-circle mr-1"></i> Active
                                        </span>
                                    @endif
                                </td>

                                <td class="align-middle text-center">
                                    <a href="{{ route('admin.jobs.view', ['job_id' => $job->job_id]) }}" class="btn btn-sm btn-primary" title="View Job Details">
                                        <i class="fas fa-eye mr-1"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fas fa-briefcase fa-3x mb-3 text-secondary opacity-50"></i>
                                    <h5 class="fw-bold">No Job Postings Found</h5>
                                    <p class="mb-0">There are currently no {{ $status ? strtolower($status) : '' }} jobs matching this criteria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $jobs->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
@endsection
