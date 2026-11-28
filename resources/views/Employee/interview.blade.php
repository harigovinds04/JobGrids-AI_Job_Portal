@extends('layouts.EmployeeMaster')

@section('content')

<div class="container py-5">

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4"
             role="alert"
             style="margin-top: 70px;">
            <div class="d-flex align-items-center">
                <i class="lni lni-checkmark-circle fs-4 me-2"></i>
                <div>{{ session('success') }}</div>
            </div>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-4 mb-4 gap-3"
         {{ session('success') ? '' : 'style=padding-top:70px' }}>

        <div>
            <h3 class="fw-bold text-dark mb-1" style="padding-top: 20px;">
                My Scheduled Interviews
            </h3>
            <p class="text-muted mb-0">
                Direct interview invitations from recruiters. You can accept, reject, or request rescheduling.
            </p>
        </div>

        <div>
            <span class="badge bg-light text-dark border px-3 py-2 fs-6">
                Total Scheduled:
                <strong>
                    {{ method_exists($interviews, 'total') ? $interviews->total() : count($interviews) }}
                </strong>
            </span>
        </div>
    </div>

    {{-- Interviews List --}}
    <div class="row g-4">

        @forelse($interviews as $interview)

            @php
                $isOnline = in_array(
                    strtolower(trim($interview->interview_mode)),
                    ['online', 'virtual', 'remote']
                );

                $response = $interview->candidate_response ?? 'Pending';

                $statusBadgeClass = match($response) {
                    'Accepted' => 'bg-success-subtle text-success border-success',
                    'Rejected' => 'bg-danger-subtle text-danger border-danger',
                    default => 'bg-primary-subtle text-primary border-primary'
                };

                $statusLabel = match($response) {
                    'Accepted' => 'Interview Accepted',
                    'Rejected' => 'Invitation Declined',
                    default => 'Action Required: Invitation Received'
                };
            @endphp

            <div class="col-12" id="interview-{{ $interview->interview_id }}">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    {{-- Card Header Accent --}}
                    <div class="px-4 pt-4 pb-0">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">

                            {{-- Job + Company --}}
                            <div>
                                <h4 class="fw-bold text-dark mb-1">
                                    {{ $interview->application->job->job_title ?? 'Untitled Position' }}
                                </h4>

                                <div class="d-flex align-items-center mt-2">
                                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center me-2"
                                         style="width:38px;height:38px;">
                                        <i class="lni lni-apartment"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted text-uppercase fw-semibold" style="font-size:0.68rem;letter-spacing:0.06em;">
                                            Company
                                        </div>
                                        <div class="fw-bold text-primary fs-5">
                                            {{ $interview->application->job->employer->company_name ?? 'Confidential Employer' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2 mb-3">
                                    <span class="badge bg-light text-secondary border">
                                        Reference: #INT-{{ $interview->interview_id }}
                                    </span>
                                </div>
                            </div>

                            {{-- Status Badge --}}
                            <div class="text-md-end">
                                <span class="badge rounded-pill px-3 py-2 border {{ $statusBadgeClass }}">
                                    @if($response === 'Accepted')
                                        <i class="lni lni-checkmark-circle me-1"></i>
                                    @elseif($response === 'Rejected')
                                        <i class="lni lni-close me-1"></i>
                                    @else
                                        <i class="lni lni-envelope me-1"></i>
                                    @endif
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Schedule Section --}}
                    <div class="card-body px-4 py-3">
                        <div class="row g-3 align-items-stretch">

                            {{-- Date --}}
                            <div class="col-md-6 col-lg-3">
                                <div class="border rounded-3 p-3 h-100 bg-light">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-white shadow-sm p-2 me-3 text-primary d-flex align-items-center justify-content-center"
                                             style="width:42px;height:42px;">
                                            <i class="lni lni-calendar"></i>
                                        </div>
                                        <div>
                                            <div class="small text-muted text-uppercase fw-semibold" style="font-size:0.68rem;">
                                                Interview Date
                                            </div>
                                            <div class="fw-bold text-dark">
                                                {{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Time --}}
                            <div class="col-md-6 col-lg-3">
                                <div class="border rounded-3 p-3 h-100 bg-light">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle bg-white shadow-sm p-2 me-3 text-primary d-flex align-items-center justify-content-center"
                                             style="width:42px;height:42px;">
                                            <i class="lni lni-alarm-clock"></i>
                                        </div>
                                        <div>
                                            <div class="small text-muted text-uppercase fw-semibold" style="font-size:0.68rem;">
                                                Interview Time
                                            </div>
                                            <div class="fw-bold text-dark">
                                                {{ \Carbon\Carbon::parse($interview->interview_time)->format('h:i A') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Location / Meeting --}}
                            <div class="col-md-12 col-lg-6">
                                <div class="border rounded-3 p-3 h-100">
                                    @if($isOnline)
                                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                            <div>
                                                <div class="small text-muted text-uppercase fw-semibold mb-1" style="font-size:0.68rem;">
                                                    Interview Method
                                                </div>
                                                <div class="fw-bold text-dark">
                                                    <i class="lni lni-video text-primary me-1"></i> Online Interview
                                                </div>
                                            </div>

                                            @if($interview->interview_link)
                                                <div>
                                                    <a href="{{ $interview->interview_link }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary px-4 shadow-sm">
                                                        <i class="lni lni-video me-1"></i> Join Meeting
                                                    </a>
                                                </div>
                                            @else
                                                <span class="text-muted small">
                                                    <i class="lni lni-hourglass me-1"></i> Meeting link pending
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <div>
                                            <div class="small text-muted text-uppercase fw-semibold mb-1" style="font-size:0.68rem;">
                                                Interview Venue
                                            </div>
                                            @if($interview->interview_link)
                                                <div class="fw-bold text-dark">
                                                    <i class="lni lni-map-marker text-danger me-1"></i> {{ $interview->interview_link }}
                                                </div>
                                            @else
                                                <span class="text-muted small">
                                                    <i class="lni lni-hourglass me-1"></i> Venue address pending
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Instructions from Recruiter --}}
                        @if($interview->remarks)
                            <div class="mt-3">
                                <div class="border rounded-3 overflow-hidden">
                                    <div class="bg-light border-bottom px-3 py-2 d-flex align-items-center">
                                        <i class="lni lni-information text-primary me-2"></i>
                                        <strong class="text-dark small">Instructions from Recruiter</strong>
                                    </div>
                                    <div class="p-3 bg-white text-dark small">
                                        {{ $interview->remarks }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Candidate Response Section (Requirement 4 & 5) --}}
                        <div class="mt-4 pt-3 border-top">
                            @if($response === 'Accepted')
                                <div class="alert alert-success d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-0 rounded-3">
                                    <div>
                                        <div class="fw-bold fs-6">
                                            <i class="lni lni-checkmark-circle me-1"></i> You have accepted this interview invitation.
                                        </div>
                                        <small class="text-success-emphasis d-block mt-1">
                                            The recruiter has received your confirmation. Please make sure to be available on {{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y') }} at {{ \Carbon\Carbon::parse($interview->interview_time)->format('h:i A') }}.
                                        </small>
                                        @if($interview->candidate_notes)
                                            <div class="small mt-1 text-muted"><strong>Your message:</strong> {{ $interview->candidate_notes }}</div>
                                        @endif
                                    </div>
                                    <div class="flex-shrink-0">
                                        <span class="badge bg-success px-3 py-2 text-white fw-semibold">
                                            <i class="lni lni-checkmark-circle me-1"></i> Attendance Confirmed
                                        </span>
                                    </div>
                                </div>
                            @elseif($response === 'Rejected')
                                <div class="alert alert-danger d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-0 rounded-3">
                                    <div>
                                        <div class="fw-bold fs-6">
                                            <i class="lni lni-close me-1"></i> You declined this interview invitation.
                                        </div>
                                        @if($interview->candidate_notes)
                                            <small class="d-block mt-1"><strong>Your reason:</strong> {{ $interview->candidate_notes }}</small>
                                        @endif
                                    </div>
                                    <div class="d-flex gap-2 flex-shrink-0">
                                        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#acceptModal{{ $interview->interview_id }}">
                                            <i class="lni lni-checkmark-circle me-1"></i> Change Mind (Accept)
                                        </button>
                                    </div>
                                </div>
                            @else
                                {{-- Pending: Candidate must respond --}}
                                <div class="p-3 bg-light border rounded-3 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                                    <div>
                                        <div class="fw-bold text-dark fs-6 d-flex align-items-center gap-2">
                                            <span class="badge bg-primary text-white">Action Required</span>
                                            Please confirm your availability for this interview:
                                        </div>
                                        <small class="text-muted">Let the recruiter know whether you can attend or decline this invitation.</small>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn btn-success px-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#acceptModal{{ $interview->interview_id }}">
                                            <i class="lni lni-checkmark-circle me-1"></i> Accept Interview
                                        </button>
                                        <button type="button" class="btn btn-outline-danger px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $interview->interview_id }}">
                                            <i class="lni lni-close me-1"></i> Decline
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal: Accept Interview -->
            <div class="modal fade" id="acceptModal{{ $interview->interview_id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form action="{{ route('employee.interviews.respond', $interview->interview_id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="response" value="Accepted">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title fw-bold"><i class="lni lni-checkmark-circle me-2"></i> Accept Interview Invitation</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <p class="text-dark">
                                    You are confirming your attendance for the <strong>{{ $interview->application->job->job_title ?? 'job' }}</strong> interview with <strong>{{ $interview->application->job->employer->company_name ?? 'the employer' }}</strong>.
                                </p>
                                <div class="p-3 bg-light rounded-3 border mb-3">
                                    <div><strong>Date:</strong> {{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y') }}</div>
                                    <div><strong>Time:</strong> {{ \Carbon\Carbon::parse($interview->interview_time)->format('h:i A') }}</div>
                                    <div><strong>Mode:</strong> {{ ucfirst($interview->interview_mode) }}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted text-uppercase fw-bold">Note for the Recruiter (Optional)</label>
                                    <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Looking forward to the interview!"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success fw-bold px-4">Confirm Acceptance</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal: Decline Interview -->
            <div class="modal fade" id="rejectModal{{ $interview->interview_id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form action="{{ route('employee.interviews.respond', $interview->interview_id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="response" value="Rejected">
                        <div class="modal-content border-0 shadow">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title fw-bold"><i class="lni lni-close me-2"></i> Decline Interview Invitation</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <p class="text-dark">
                                    Are you sure you want to decline this interview for <strong>{{ $interview->application->job->job_title ?? 'this role' }}</strong>?
                                </p>
                                <div class="mb-3">
                                    <label class="form-label small text-muted text-uppercase fw-bold">Reason for declining (Optional)</label>
                                    <textarea name="notes" class="form-control" rows="3" placeholder="Let the recruiter know why you cannot participate..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger fw-bold px-4">Decline Interview</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        @empty

            {{-- Empty State --}}
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 py-5 text-center">
                    <div class="card-body">
                        <div class="mb-3 text-muted">
                            <i class="lni lni-calendar" style="font-size:3rem;"></i>
                        </div>

                        <h5 class="fw-bold text-dark">
                            No Scheduled Interviews
                        </h5>

                        <p class="text-secondary small mb-3">
                            You do not have any scheduled interviews at this time. When recruiters schedule an interview with you, it will show up here directly.
                        </p>

                        <a href="{{ route('Employee.browse_job') }}" class="btn btn-primary btn-sm px-4">
                            Browse Jobs
                        </a>
                    </div>
                </div>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    @if(method_exists($interviews, 'hasPages') && $interviews->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $interviews->links() }}
        </div>
    @endif

</div>

@endsection
