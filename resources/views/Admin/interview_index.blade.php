@extends('layouts.AdminMaster') 
@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        
        <div>
            <span class="badge bg-white text-dark border px-3 py-2 fs-6 shadow-sm">
                Total Scheduled: {{ $interviews->total() ?? $interviews->count() }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="lni lni-checkmark-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.interview_index') }}" class="row g-2 align-items-center">
                <div class="col-md-5 col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="lni lni-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Search candidate, job, or employer..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4 col-6">
                    <select name="response" class="form-select bg-light">
                        <option value="">All Candidate Responses</option>
                        <option value="Pending" {{ request('response') == 'Pending' ? 'selected' : '' }}>Awaiting Response</option>
                        <option value="Accepted" {{ request('response') == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="Rejected" {{ request('response') == 'Rejected' ? 'selected' : '' }}>Declined</option>
                    </select>
                </div>
                <div class="col-md-3 col-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1"><i class="lni lni-funnel me-1"></i> Filter</button>
                    @if(request()->hasAny(['search', 'response', 'status']))
                        <a href="{{ route('admin.interview_index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="lni lni-reload"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Interviews Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-uppercase fs-7 text-secondary">
                        <tr>
                            <th class="py-3 px-4">Candidate</th>
                            <th class="py-3 px-3">Job & Employer</th>
                            <th class="py-3 px-3">Schedule Details</th>
                            <th class="py-3 px-3">Mode & Link/Venue</th>
                            <th class="py-3 px-3">Candidate Response</th>
                            <th class="py-3 px-4 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($interviews as $interview)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark">{{ $interview->application->employee->full_name ?? 'N/A' }}</div>
                                    <small class="text-muted d-block">{{ $interview->application->employee->email ?? '' }}</small>
                                    @if(!empty($interview->application->employee->phone))
                                        <small class="text-muted">{{ $interview->application->employee->phone }}</small>
                                    @endif
                                </td>
                                <td class="px-3 py-3">
                                    <div class="fw-semibold text-dark">{{ $interview->application->job->job_title ?? 'N/A' }}</div>
                                    <small class="text-primary fw-medium">{{ $interview->application->job->employer->company_name ?? 'N/A' }}</small>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="fw-medium text-dark"><i class="lni lni-calendar text-primary me-1"></i> {{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y') }}</div>
                                    <small class="text-muted"><i class="lni lni-alarm-clock me-1"></i> {{ \Carbon\Carbon::parse($interview->interview_time)->format('h:i A') }}</small>
                                </td>
                                <td class="px-3 py-3">
                                    <span class="badge bg-secondary mb-1">{{ ucfirst($interview->interview_mode) }}</span>
                                    <div class="small text-truncate" style="max-width: 170px;" title="{{ $interview->interview_link }}">
                                        @if(filter_var($interview->interview_link, FILTER_VALIDATE_URL))
                                            <a href="{{ $interview->interview_link }}" target="_blank" class="text-primary text-decoration-none">
                                                Join Link <i class="lni lni-external-link"></i>
                                            </a>
                                        @else
                                            {{ $interview->interview_link ?? 'No link/venue specified' }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    @if($interview->candidate_response === 'Accepted')
                                        <span class="badge bg-success-subtle text-success border border-success px-2 py-1">
                                            <i class="lni lni-checkmark-circle me-1"></i> Accepted
                                        </span>
                                    @elseif($interview->candidate_response === 'Rejected')
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1">
                                            <i class="lni lni-close me-1"></i> Declined
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border px-2 py-1">
                                            <i class="lni lni-timer me-1"></i> Awaiting Response
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewModal{{ $interview->interview_id }}">
                                        <i class="lni lni-eye me-1"></i> Details
                                    </button>
                                </td>
                            </tr>

                            <!-- View Details Modal -->
                            <div class="modal fade" id="viewModal{{ $interview->interview_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title fw-bold text-dark">
                                                <i class="lni lni-calendar text-primary me-2"></i> Interview Details #INT-{{ $interview->interview_id }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4 text-start">
                                            <div class="row g-3 mb-4">
                                                <div class="col-md-6">
                                                    <div class="p-3 bg-light rounded-3 border h-100">
                                                        <h6 class="text-uppercase text-muted fw-bold small mb-2">Candidate</h6>
                                                        <div class="fw-bold text-dark fs-6">{{ $interview->application->employee->full_name ?? 'N/A' }}</div>
                                                        <div class="text-muted small">{{ $interview->application->employee->email ?? '' }}</div>
                                                        <div class="text-muted small">{{ $interview->application->employee->phone ?? '' }}</div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="p-3 bg-light rounded-3 border h-100">
                                                        <h6 class="text-uppercase text-muted fw-bold small mb-2">Job & Recruiter</h6>
                                                        <div class="fw-bold text-dark fs-6">{{ $interview->application->job->job_title ?? 'N/A' }}</div>
                                                        <div class="text-primary fw-medium">{{ $interview->application->job->employer->company_name ?? '' }}</div>
                                                        <div class="text-muted small">Contact: {{ $interview->application->job->employer->email ?? '' }}</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="p-3 rounded-3 border mb-3">
                                                <h6 class="text-uppercase text-muted fw-bold small mb-3">Schedule Information</h6>
                                                <div class="row g-2">
                                                    <div class="col-sm-6">
                                                        <span class="text-muted d-block small">Interview Date:</span>
                                                        <strong>{{ \Carbon\Carbon::parse($interview->interview_date)->format('F d, Y') }}</strong>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <span class="text-muted d-block small">Interview Time:</span>
                                                        <strong>{{ \Carbon\Carbon::parse($interview->interview_time)->format('h:i A') }}</strong>
                                                    </div>
                                                    <div class="col-sm-6 mt-2">
                                                        <span class="text-muted d-block small">Mode:</span>
                                                        <span class="badge bg-secondary">{{ ucfirst($interview->interview_mode) }}</span>
                                                    </div>
                                                    <div class="col-sm-6 mt-2">
                                                        <span class="text-muted d-block small">Link / Venue:</span>
                                                        @if(filter_var($interview->interview_link, FILTER_VALIDATE_URL))
                                                            <a href="{{ $interview->interview_link }}" target="_blank" class="text-primary fw-medium">
                                                                {{ $interview->interview_link }}
                                                            </a>
                                                        @else
                                                            <span class="text-dark">{{ $interview->interview_link ?? 'Not provided' }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            @if($interview->remarks)
                                                <div class="p-3 rounded-3 bg-light border mb-3">
                                                    <h6 class="text-uppercase text-muted fw-bold small mb-1">Recruiter Instructions</h6>
                                                    <p class="text-dark mb-0 small">{{ $interview->remarks }}</p>
                                                </div>
                                            @endif

                                            <div class="p-3 rounded-3 border mb-3">
                                                <h6 class="text-uppercase text-muted fw-bold small mb-2">Candidate Response Status</h6>
                                                <div>
                                                    @if($interview->candidate_response === 'Accepted')
                                                        <span class="badge bg-success px-3 py-2 fs-6">
                                                            <i class="lni lni-checkmark-circle me-1"></i> Accepted by Candidate
                                                        </span>
                                                    @elseif($interview->candidate_response === 'Rejected')
                                                        <span class="badge bg-danger px-3 py-2 fs-6">
                                                            <i class="lni lni-close me-1"></i> Declined by Candidate
                                                        </span>
                                                    @else
                                                        <span class="badge bg-light text-muted border px-3 py-2 fs-6">
                                                            <i class="lni lni-timer me-1"></i> Awaiting Candidate Response
                                                        </span>
                                                    @endif
                                                </div>

                                                @if($interview->candidate_notes)
                                                    <div class="mt-2 pt-2 border-top">
                                                        <span class="text-muted small fw-bold d-block">Candidate's Message / Reason:</span>
                                                        <p class="text-dark mb-0 small">{{ $interview->candidate_notes }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="lni lni-calendar fs-1 d-block mb-2 text-secondary"></i>
                                    <h5>No scheduled interviews found</h5>
                                    <p class="small text-muted mb-0">Scheduled interviews will appear here automatically when employers invite candidates.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if(method_exists($interviews, 'links') && $interviews->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $interviews->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
