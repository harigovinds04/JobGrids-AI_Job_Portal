@extends('layouts.EmployerMaster')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2" style="padding-top: 70px;">
        <div>
            <h3 class="fw-bold text-dark mb-1">Manage Interviews</h3>
            <p class="text-muted mb-0">Overview of candidate interviews and responses scheduled across your job listings.</p>
        </div>
        <div>
            <span class="badge bg-light text-secondary border px-3 py-2 fs-6 fw-semibold shadow-sm">
                Total Interviews: {{ $interviews->total() ?? $interviews->count() }}
            </span>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm border-0 rounded-3 mb-4 p-3 bg-white">
        <form method="GET" action="{{ route('employer.interviewsDetails') }}" class="row g-2 align-items-center">
            <div class="col-md-4 col-12">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="lni lni-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 bg-light" placeholder="Search candidate name or email..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3 col-6">
                <select name="job_id" class="form-select bg-light">
                    <option value="">All Jobs</option>
                    @foreach($jobs as $j)
                        <option value="{{ $j->job_id }}" {{ request('job_id') == $j->job_id ? 'selected' : '' }}>{{ $j->job_title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-6">
                <select name="response" class="form-select bg-light">
                    <option value="">All Candidate Responses</option>
                    <option value="Pending" {{ request('response') == 'Pending' ? 'selected' : '' }}>Awaiting Response</option>
                    <option value="Accepted" {{ request('response') == 'Accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="Rejected" {{ request('response') == 'Rejected' ? 'selected' : '' }}>Declined</option>
                </select>
            </div>
            <div class="col-md-2 col-12 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="lni lni-funnel me-1"></i> Filter</button>
                @if(request()->hasAny(['search', 'job_id', 'response', 'status']))
                    <a href="{{ route('employer.interviewsDetails') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="lni lni-reload"></i></a>
                @endif
            </div>
        </form>
    </div>

    <!-- Interviews Table Card -->
    <div class="card shadow-sm border-0 rounded-3 overflow-hidden applications-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0 custom-table">
                <thead class="table-light text-uppercase fs-7 text-secondary">
                    <tr>
                        <th class="py-3 ps-4">Candidate Profile</th>
                        <th class="py-3">Position Applied</th>
                        <th class="py-3">Date & Time</th>
                        <th class="py-3">Mode & Link</th>
                        <th class="py-3">Candidate Response</th>
                        <th class="py-3 pe-4 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($interviews as $interview)
                        @php
                            $employee = $interview->application->employee ?? null;
                            $employeeName = $employee->name ?? $employee->full_name ?? 'Candidate';
                            $profilePhoto = $employee->profile_image ?? $employee->profile_photo ?? $employee->photo ?? $employee->avatar ?? null;
                        @endphp
                        <tr class="transition-hover">
                            <!-- Candidate Details -->
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-wrapper flex-shrink-0">
                                        @if($profilePhoto)
                                            <img src="{{ asset('storage/' . $profilePhoto) }}" 
                                                 alt="{{ $employeeName }}" class="rounded-circle shadow-sm" style="width: 42px; height: 42px; object-fit: cover;">
                                        @else
                                            <span class="d-inline-flex align-items-center justify-content-center bg-light text-secondary rounded-circle shadow-sm border" style="width: 42px; height: 42px;">
                                                <i class="lni lni-user fs-5"></i>
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $employeeName }}</div>
                                        <div class="text-muted small">
                                            <a href="mailto:{{ $employee->email ?? '' }}" class="text-decoration-none text-muted">{{ $employee->email ?? '' }}</a>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Job Applied For -->
                            <td class="py-3">
                                <div class="fw-semibold text-dark">{{ $interview->application->job->job_title ?? 'N/A' }}</div>
                                <span class="badge bg-light text-secondary border mt-1 font-monospace" style="font-size: 0.65rem;">ID: {{ $interview->application->job_id ?? 'N/A' }}</span>
                            </td>

                            <!-- Date & Time -->
                            <td class="py-3">
                                <div class="text-dark fw-medium">{{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y') }}</div>
                                <div class="text-muted small">🕒 {{ \Carbon\Carbon::parse($interview->interview_time)->format('h:i A') }}</div>
                            </td>

                            <!-- Mode & Link -->
                            <td class="py-3">
                                <div class="text-dark fw-medium">{{ ucfirst($interview->interview_mode) }}</div>
                                @if($interview->interview_link)
                                    <a href="{{ $interview->interview_link }}" target="_blank" class="small text-primary text-decoration-none text-truncate d-inline-block" style="max-width: 160px;" title="{{ $interview->interview_link }}">
                                        Join Link <i class="lni lni-external-link"></i>
                                    </a>
                                @else
                                    <span class="text-muted small fst-italic">No link provided</span>
                                @endif
                            </td>

                            <!-- Candidate Response -->
                            <td class="py-3">
                                @if($interview->candidate_response === 'Accepted')
                                    <span class="badge bg-success-subtle text-success border border-success px-2 py-1">
                                        <i class="lni lni-checkmark-circle me-1"></i> Accepted
                                    </span>
                                    @if($interview->candidate_notes)
                                        <div class="small text-muted mt-1 text-truncate" style="max-width: 170px;" title="{{ $interview->candidate_notes }}">
                                            "{{ $interview->candidate_notes }}"
                                        </div>
                                    @endif
                                @elseif($interview->candidate_response === 'Rejected')
                                    <span class="badge bg-danger-subtle text-danger border border-danger px-2 py-1">
                                        <i class="lni lni-close me-1"></i> Declined
                                    </span>
                                    @if($interview->candidate_notes)
                                        <div class="small text-danger mt-1 text-truncate" style="max-width: 170px;" title="{{ $interview->candidate_notes }}">
                                            Reason: {{ $interview->candidate_notes }}
                                        </div>
                                    @endif
                                @else
                                    <span class="badge bg-light text-muted border px-2 py-1">
                                        <i class="lni lni-timer me-1"></i> Awaiting Response
                                    </span>
                                @endif
                            </td>

                            <!-- Action -->
                            <td class="py-3 pe-4 text-end">
                                <a href="{{ route('Employer.applicationDetails', $interview->application_id) }}" class="btn btn-sm btn-outline-primary fw-medium">
                                    <i class="lni lni-eye me-1"></i> View / Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="lni lni-calendar text-secondary display-5 mb-3 d-inline-block"></i>
                                    <h5 class="text-dark fw-semibold mb-1">No interviews scheduled yet</h5>
                                    <p class="text-muted small mb-0">When you schedule interviews for candidates, they will appear here along with the candidate's response.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($interviews, 'links') && $interviews->hasPages())
            <div class="px-4 py-3 border-top bg-light">
                {{ $interviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
