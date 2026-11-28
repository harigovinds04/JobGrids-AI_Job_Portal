@extends('layouts.EmployerMaster')

@section('content')

<div class="container-fluid py-4">
    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" style="padding-top: 80px;">
        <div>
            <h3 class="fw-bold text-dark mb-0">Candidate Review & Job Match</h3>
            <div class="text-muted small mt-1">
                <span>Application ID: <strong>#{{ $application->application_id }}</strong></span>
                <span class="mx-2">•</span>
                <span>Submitted {{ \Carbon\Carbon::parse($application->applied_date)->format('M d, Y \a\t h:i A') }}</span>
            </div>
        </div>
        
        
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
            <i class="lni lni-checkmark-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Visual ATS Recruitment Pipeline Stepper -->
    @php
        $currentStageKey = strtolower($application->application_status);
        $currentStep = $application->status_step; // 1 to 4 or null if rejected
        $allStages = \App\Models\Application::getStages();
        $isRejected = ($currentStageKey === 'rejected');
    @endphp

    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden pipeline-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <span class="text-uppercase text-muted fw-bold small tracking-wider">Hiring Progress</span>
                    <h5 class="fw-bold text-dark mb-0 mt-1">Current Stage: <span class="text-primary">{{ $application->status_label }}</span></h5>
                </div>
                <div>
                    
                </div>
            </div>

            @if($isRejected)
                <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                        <i class="lni lni-lock fs-5"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-danger">Application Closed (Rejected)</div>
                        <div class="text-muted small">This application has been formally closed and rejected. The hiring stage is final and cannot be changed anymore.</div>
                    </div>
                </div>
            @else
                <div class="pipeline-stepper mt-3">
                    @php
                        $progressionStages = [
                            'pending'   => $allStages['pending'],
                            'reviewed'  => $allStages['reviewed'],
                            'interview' => $allStages['interview'],
                            'accepted'  => $allStages['accepted'],
                        ];
                    @endphp

                    <div class="stepper-track">
                        @foreach($progressionStages as $key => $stageInfo)
                            @php
                                $stepNum = $stageInfo['step'];
                                $isCompleted = ($currentStep > $stepNum);
                                $isActive = ($currentStep === $stepNum);
                            @endphp
                            <div class="stepper-item {{ $isCompleted ? 'completed' : '' }} {{ $isActive ? 'active' : '' }}">
                                <div class="stepper-indicator">
                                    @if($isCompleted)
                                        <i class="lni lni-checkmark"></i>
                                    @else
                                        <span>{{ $stepNum }}</span>
                                    @endif
                                </div>
                                <div class="stepper-label">
                                    <div class="stepper-title">{{ $stageInfo['label'] }}</div>
                                    <div class="stepper-sub">{{ $stageInfo['short_label'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Candidate Profile & Actions (Left Column) -->
        <div class="col-xl-4 col-lg-5">
            <!-- Profile Overview Card -->
            <div class="detail-card text-center">
                <div class="detail-card-body pt-4">
                    <div class="avatar-wrapper-lg">
                        <img src="{{ $application->employee->profile_image ? asset('storage/' . $application->employee->profile_image) : asset('assets/images/default-avatar.png') }}" 
                             alt="{{ $application->employee->full_name }}" class="avatar-lg-img">
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ $application->employee->full_name }}</h5>
                    <div class="badge bg-light text-secondary border px-3 py-1 mb-3">
                        <i class="lni lni-map-marker me-1"></i> {{ $application->employee->address ?? 'Location not provided' }}
                    </div>

                    @php
                        $candidateResume = $application->employee?->resume;
                    @endphp

                    <div class="d-grid gap-2 mt-2">
                        @if($candidateResume)
                            <a href="{{ asset('storage/' . $candidateResume) }}" target="_blank" class="btn btn-primary fw-medium py-2">
                                <i class="lni lni-download me-1"></i> View / Download Resume
                            </a>
                        @else
                            <button class="btn btn-light text-muted border py-2" disabled>
                                <i class="lni lni-empty-file me-1"></i> No Resume Attached
                            </button>
                        @endif
                        <a href="mailto:{{ $application->employee->email }}" class="btn btn-outline-dark fw-medium py-2">
                            <i class="lni lni-envelope me-1"></i> Send Email
                        </a>
                    </div>
                </div>
            </div>

            <!-- Application Status Controller -->
            <div class="detail-card">
                <div class="detail-card-header d-flex justify-content-between align-items-center">
                    <h6 class="detail-card-title mb-0">Hiring Stage</h6>
                    @if($isRejected)
                        <span class="badge bg-danger text-white small px-2 py-1">
                            <i class="lni lni-lock me-1"></i> Locked
                        </span>
                    @endif
                </div>
                <div class="detail-card-body">
                    @if($isRejected)
                        <div class="p-3 mb-3 rounded-3 border border-danger-subtle bg-danger-subtle text-danger small">
                            <div class="d-flex align-items-start gap-2">
                                <i class="lni lni-lock fs-5 mt-1 flex-shrink-0"></i>
                                <div>
                                    <strong class="d-block fw-bold mb-1">Stage Permanently Closed</strong>
                                    <span>This application has been closed/rejected. The hiring stage is final and can no longer be modified.</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small text-muted text-uppercase fw-bold">Current Stage</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-danger border-end-0">
                                    <i class="lni lni-lock"></i>
                                </span>
                                <input type="text" class="form-control form-control-lg bg-light text-dark fw-bold border-start-0" value="{{ $application->status_label }}" readonly disabled>
                            </div>
                        </div>
                    @else
                        <form action="{{ route('applications.updateStatus', $application->application_id) }}" method="POST" id="stageForm">
                            @csrf
                            @method('PATCH')
                            
                            <div class="mb-3">
                                <label class="form-label small text-muted text-uppercase fw-bold">Update Stage</label>
                                <select name="application_status" id="applicationStatusSelect" class="form-select form-select-lg fw-semibold" required>
                                    @if($application->application_status === 'pending')
                                        <option value="" disabled selected>-- Select Options --</option>
                                    @endif
                                    @foreach($stages as $key => $stage)
                                        <option value="{{ $key }}" 
                                                data-desc="{{ $stage['description'] }}"
                                                data-badge="{{ $stage['badge_class'] }}"
                                                {{ $application->application_status == $key ? 'selected' : '' }}>
                                            {{ $stage['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Dynamic Stage Description Box -->
                            <div id="stageInfoNotice" class="p-3 mb-3 rounded-3 border bg-light small text-secondary">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="lni lni-information text-primary mt-1 flex-shrink-0"></i>
                                    <div>
                                        <strong class="d-block text-dark fw-semibold" id="stageInfoTitle">{{ $application->status_label }}</strong>
                                        <span id="stageInfoDesc">{{ $application->status_description }}</span>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-dark w-100 fw-medium py-2">
                                <i class="lni lni-checkmark-circle me-1"></i> Update Stage
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Interview Scheduler Card (Shown if application_status is 'interview') -->
            @if(!$isRejected)
            <div class="detail-card {{ $application->application_status == 'interview' ? '' : 'd-none' }}" id="interviewSchedulerCard">
                <div class="detail-card-header d-flex justify-content-between align-items-center">
                    <h6 class="detail-card-title mb-0">Schedule Interview</h6>
                    @if($application->interview)
                        @php
                            $badgeStatusClass = match($application->interview->candidate_response) {
                                'Accepted' => 'bg-success text-white',
                                'Rejected' => 'bg-danger text-white',
                                default => 'bg-info-subtle text-info border border-info-subtle'
                            };
                            $badgeStatusText = match($application->interview->candidate_response) {
                                'Accepted' => 'Candidate Accepted',
                                'Rejected' => 'Candidate Declined',
                                default => 'Awaiting Candidate Response'
                            };
                        @endphp
                        <span class="badge {{ $badgeStatusClass }} small">
                            {{ $badgeStatusText }}
                        </span>
                    @endif
                </div>
                <div class="detail-card-body">
                    @if($application->interview)
                        <div class="p-3 bg-light rounded-3 border mb-3 small">
                            <div class="fw-semibold text-dark mb-2 d-flex align-items-center gap-1">
                                <i class="lni lni-calendar text-primary"></i> Current Scheduled Interview
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Date & Time:</span>
                                <span class="fw-medium text-dark">{{ \Carbon\Carbon::parse($application->interview->interview_date)->format('M d, Y') }} at {{ \Carbon\Carbon::parse($application->interview->interview_time)->format('h:i A') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Mode:</span>
                                <span class="fw-medium text-dark">{{ $application->interview->interview_mode }}</span>
                            </div>
                            @if($application->interview->interview_link)
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Venue / Link:</span>
                                    <span class="text-truncate text-end ms-2" style="max-width: 170px;">
                                        @if(filter_var($application->interview->interview_link, FILTER_VALIDATE_URL))
                                            <a href="{{ $application->interview->interview_link }}" target="_blank" class="text-primary text-decoration-none">Open Link</a>
                                        @else
                                            <span class="text-dark">{{ $application->interview->interview_link }}</span>
                                        @endif
                                    </span>
                                </div>
                            @endif
                            <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top">
                                <span class="text-muted">Candidate Response:</span>
                                <div>
                                    @if($application->interview->candidate_response === 'Accepted')
                                        <span class="badge bg-success-subtle text-success border border-success">
                                            <i class="lni lni-checkmark-circle me-1"></i> Accepted
                                        </span>
                                    @elseif($application->interview->candidate_response === 'Rejected')
                                        <span class="badge bg-danger-subtle text-danger border border-danger">
                                            <i class="lni lni-close me-1"></i> Declined
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border">
                                            <i class="lni lni-timer me-1"></i> Awaiting Response
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if($application->interview->candidate_notes)
                                <div class="mt-2 p-2 rounded bg-white border">
                                    <strong class="text-muted d-block" style="font-size: 0.72rem;">CANDIDATE'S MESSAGE:</strong>
                                    <span class="text-dark">{{ $application->interview->candidate_notes }}</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <form action="{{ route('employer.schedule.interview', $application->application_id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Interview Date <span class="text-danger">*</span></label>
                            <input type="date" name="interview_date" class="form-control @error('interview_date') is-invalid @enderror" value="{{ old('interview_date', $application->interview->interview_date ?? '') }}" required>
                            @error('interview_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Interview Time <span class="text-danger">*</span></label>
                            <input type="time" name="interview_time" class="form-control @error('interview_time') is-invalid @enderror" value="{{ old('interview_time', $application->interview->interview_time ?? '') }}" required>
                            @error('interview_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Interview Mode <span class="text-danger">*</span></label>
                            <select name="interview_mode" id="interview_mode_select" class="form-select @error('interview_mode') is-invalid @enderror" required>
                                <option value="Online" {{ old('interview_mode', $application->interview->interview_mode ?? '') == 'Online' ? 'selected' : '' }}>Online</option>
                                <option value="Offline" {{ old('interview_mode', $application->interview->interview_mode ?? '') == 'Offline' ? 'selected' : '' }}>Offline</option>
                            </select>
                            @error('interview_mode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold" id="interview_link_label">
                                Meeting Link / Venue <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="interview_link" id="interview_link_input" class="form-control @error('interview_link') is-invalid @enderror" placeholder="e.g. Google Meet / Zoom link or physical address" value="{{ old('interview_link', $application->interview->interview_link ?? '') }}" required>
                            <small class="text-muted d-block mt-1" id="interview_link_hint">Please provide the meeting link (for online) or office venue address (for offline).</small>
                            @error('interview_link')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Remarks / Instructions for Candidate</label>
                            <textarea name="remarks" class="form-control" rows="2" placeholder="Instructions for candidate...">{{ old('remarks', $application->interview->remarks ?? '') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-medium">
                            <i class="lni lni-calendar me-1"></i> {{ $application->interview ? 'Update Interview Details' : 'Schedule Interview' }}
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <!-- Candidate Metadata -->
            <div class="detail-card">
                <div class="detail-card-header">
                    <h6 class="detail-card-title">Candidate Details</h6>
                </div>
                <div class="detail-card-body py-2">
                    <div class="info-list-item">
                        <span class="text-muted">Email</span>
                        <span class="fw-semibold text-dark">{{ $application->employee->email }}</span>
                    </div>
                    <div class="info-list-item">
                        <span class="text-muted">Phone</span>
                        <span class="fw-semibold text-dark">{{ $application->employee->phone }}</span>
                    </div>
                    <div class="info-list-item">
                        <span class="text-muted">Registered</span>
                        <span class="text-dark">{{ \Carbon\Carbon::parse($application->employee->reg_date)->format('M Y') }}</span>
                    </div>
                    <div class="info-list-item">
                        <span class="text-muted">Account Status</span>
                        <span class="badge bg-light text-dark border">{{ ucfirst($application->employee->status) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Position & Match Details (Right Column) -->
        <div class="col-xl-8 col-lg-7">
            <!-- Job Match Header -->
            <div class="detail-card" >
                <div class="detail-card-body">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <span class="badge bg-light text-primary border mb-1 fw-semibold">Target Position</span>
                            <h4 class="fw-bold text-dark mb-1">{{ $application->job->job_title }}</h4>
                            <div class="text-muted small">
                                <span>Ref: <strong>{{ $application->job->job_id }}</strong></span>
                                <span class="mx-2">•</span>
                                <span><i class="lni lni-map-marker me-1"></i>{{ $application->job->location->name ?? 'Location N/A' }}</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary text-white mb-1">{{ $application->job->employment_type }}</span>
                            <div class="fw-bold fs-5 text-dark">{{ $application->job->formatted_salary }}</div>
                        </div>
                    </div>

                    <!-- Comparison Metrics Matrix -->
                    <div class="row g-3 mt-1">
                        <!-- Experience Match -->
                        <div class="col-md-6">
                            <div class="comparison-metric">
                                <div class="metric-label">Experience Requirement</div>
                                <div class="metric-value">
                                  {{ $application->job->formatted_experience }}
                                </div>
                                <hr class="my-2 border-slate-200">
                                <div class="metric-label">Candidate Experience</div>
                                <div class="metric-value d-flex align-items-center gap-2">
                                    <span>{{ (int)$application->employee->work_experience === 0 ? 'Fresher (0 Years)' : $application->employee->work_experience . ' Years' }}</span>
                                    @if((int)$application->employee->work_experience >= (int)$application->job->experience_required)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small">
                                            <i class="lni lni-checkmark me-1"></i>  Meets Requirement
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 small">
                                            Under Requirement
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Qualification Match -->
                        <div class="col-md-6">
                            <div class="comparison-metric">
                                <div class="metric-label">Required Education</div>
                                <div class="metric-value">
                                 {{ $application->job->qualification }}
                                </div>
                                <hr class="my-2 border-slate-200">
                                <div class="metric-label">Candidate Qualification</div>
                                <div class="metric-value">
                                    <span>{{ $application->employee->highest_qualification ?? 'N/A' }}</span>
                                    @if($application->employee->specialization)
                                        <small class="text-muted d-block fw-normal">{{ $application->employee->specialization }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Skills Comparison -->
                    <div class="mt-4">
                        <div class="metric-label mb-2">Required Skills Profile</div>
                        <div class="p-3 bg-light rounded-3 text-dark small border">
                            @if(is_array($application->job->skills))
                                {{ implode(', ', $application->job->skills) }}
                            @else
                                {!! nl2br(e($application->job->skills)) !!}
                            @endif
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="metric-label mb-2">Candidate Declared Skills</div>
                        <div>
                            @if($application->employee->skills)
                                @php
                                    $skills = $application->employee->skills ?? [];
                                @endphp
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($skills as $skill)
                                        <span class="skill-tag">
                                            <i class="lni lni-tag text-muted"></i> {{ trim($skill) }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted small fst-italic">No specific skills declared on profile.</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Professional Summary Card -->
            <div class="detail-card">
                <div class="detail-card-header">
                    <h6 class="detail-card-title">Candidate Summary & Bio</h6>
                </div>
                <div class="detail-card-body">
                    <p class="text-secondary mb-0 leading-relaxed">
                        {{ $application->employee->details ? nl2br(e($application->employee->details)) : 'No professional summary provided by candidate.' }}
                    </p>
                </div>
            </div>

            <!-- Job Description Reference Card -->
            <div class="detail-card">
                <div class="detail-card-header">
                    <h6 class="detail-card-title">Job Description Reference</h6>
                </div>
                <div class="detail-card-body text-secondary small leading-relaxed">
                    {!! nl2br(e($application->job->job_description)) !!}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Modern Hiring Pipeline Stepper */
.pipeline-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
}
.pipeline-stepper {
    position: relative;
    padding: 10px 0;
}
.stepper-track {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
    gap: 12px;
}
.stepper-track::before {
    content: '';
    position: absolute;
    top: 21px;
    left: 45px;
    right: 45px;
    height: 3px;
    background: #e2e8f0;
    z-index: 1;
}
.stepper-item {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    text-align: center;
}
.stepper-indicator {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    color: #64748b;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
}
.stepper-item.completed .stepper-indicator {
    background: #10b981;
    border-color: #10b981;
    color: #ffffff;
}
.stepper-item.active .stepper-indicator {
    background: #3b82f6;
    border-color: #3b82f6;
    color: #ffffff;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
}
.stepper-label {
    margin-top: 10px;
}
.stepper-title {
    font-weight: 600;
    font-size: 0.85rem;
    color: #334155;
}
.stepper-item.active .stepper-title {
    color: #1d4ed8;
    font-weight: 700;
}
.stepper-sub {
    font-size: 0.725rem;
    color: #94a3b8;
}
@media (max-width: 768px) {
    .stepper-track {
        flex-direction: column;
        gap: 16px;
    }
    .stepper-track::before {
        display: none;
    }
    .stepper-item {
        flex-direction: row;
        align-items: center;
        gap: 12px;
        text-align: left;
    }
    .stepper-label {
        margin-top: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.getElementById('applicationStatusSelect');
    const descTitle = document.getElementById('stageInfoTitle');
    const descText = document.getElementById('stageInfoDesc');
    const interviewCard = document.getElementById('interviewSchedulerCard');

    if (statusSelect) {
        statusSelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const desc = selectedOption.getAttribute('data-desc');
            const label = selectedOption.text.trim();
            const val = this.value;

            if (descTitle) descTitle.textContent = label;
            if (descText) descText.textContent = desc;

            // Automatically reveal the interview scheduler card if interview stage is selected
            if (interviewCard) {
                if (val === 'interview') {
                    interviewCard.classList.remove('d-none');
                    interviewCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }
        });
    }

    const modeSelect = document.getElementById('interview_mode_select');
    const linkInput = document.getElementById('interview_link_input');
    const linkLabel = document.getElementById('interview_link_label');
    const linkHint = document.getElementById('interview_link_hint');

    if (modeSelect && linkInput && linkLabel) {
        function updateLinkRequirements() {
            if (modeSelect.value === 'Online') {
                linkLabel.innerHTML = 'Meeting Link <span class="text-danger">*</span>';
                linkInput.placeholder = 'e.g. https://meet.google.com/xyz or Zoom URL';
                if (linkHint) linkHint.textContent = 'Please provide a valid online meeting link (Google Meet, Zoom, MS Teams, etc.).';
            } else {
                linkLabel.innerHTML = 'Interview Venue / Address <span class="text-danger">*</span>';
                linkInput.placeholder = 'e.g. Office address, Floor 3, Conference Room B';
                if (linkHint) linkHint.textContent = 'Please provide the physical location/office address for the in-person interview.';
            }
        }
        modeSelect.addEventListener('change', updateLinkRequirements);
        updateLinkRequirements();
    }
});
</script>

@endsection
