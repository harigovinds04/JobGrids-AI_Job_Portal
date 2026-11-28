@extends('layouts.EmployerMaster')

@section('content')
<div class="job-boards-archive section py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <!-- Page Header -->
        <div class="row align-items-center mb-4" style="padding-top: 70px;">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="breadcrumbs-content">
                    <h2 class="page-title mb-1" style="font-weight: 700; color: #111;">My Job Postings</h2>
                    <p style="color: #6c757d; margin-bottom: 0;">Manage and track all the positions you have published.</p>
                </div>
            </div>
           
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                <i class="lni lni-checkmark-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Main Content Card -->
        <div class="card border-0 shadow-sm" style="border-radius: 10px; overflow: hidden;">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="white-space: nowrap;">
                        <thead style="background-color: #f1f4f8; color: #333; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                            <tr>
                                <th class="py-3 px-4">Job Title</th>
                                <th class="py-3 px-3">Category</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3">Posted Date</th>
                                <th class="py-3 px-3">Deadline</th>
                                <th class="py-3 px-4 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jobs as $job)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $job->job_title }}</div>
                                        <small class="text-muted">ID: {{ $job->job_id ?? $job->id }}</small>
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="text-secondary">{{ $job->subcategory?->category?->category_name ?? 'N/A' }}</span>
                                    </td>
                                    <td class="px-3 py-3">
                                        @php
                                            $isExpired = $job->is_expired;
                                            $badgeClass = $isExpired ? 'danger' : 'success';
                                            $displayStatus = $isExpired ? 'Expired' : 'Active';
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }} px-2.5 py-2" style="font-weight: 500; font-size: 0.75rem;">
                                            {{ $displayStatus }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-3 py-3 text-muted" style="font-size: 0.9rem;">
                                        {{ $job->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-3 py-3 text-muted" style="font-size: 0.9rem;">
                                        {{ isset($job->last_apply_date) ? \Carbon\Carbon::parse($job->last_apply_date)->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('employer.jobs.show', $job->id ?? $job->job_id) }}" class="btn btn-sm btn-outline-primary" title="View Job">
                                                <i class="lni lni-eye"></i> View
                                            </a>
                                            <a href="{{ route('Employer.applicationView', ['job_id' => $job->job_id]) }}" class="btn btn-sm btn-outline-secondary" title="View Applications">
                                                <i class="lni lni-users"></i> Applications
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty-cart-text py-4">
                                            <i class="lni lni-briefcase" style="font-size: 3rem; color: #cbd5e1;"></i>
                                            <p class="text-muted mt-3 mb-2" style="font-size: 1rem;">You haven't posted any jobs yet.</p>
                                            <a href="{{ route('Employer.createJob') }}" class="btn btn-sm btn-primary mt-2">Create Your First Job Listing</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                @if($jobs->hasPages())
                    <div class="card-footer bg-white py-3 px-4 border-top">
                        <div class="d-flex justify-content-center justify-content-md-between align-items-center flex-wrap">
                            <div class="text-muted small mb-2 mb-md-0">
                                Showing {{ $jobs->firstItem() ?? 0 }} to {{ $jobs->lastItem() ?? 0 }} of {{ $jobs->total() }} entries
                            </div>
                            <div>
                                {{ $jobs->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
