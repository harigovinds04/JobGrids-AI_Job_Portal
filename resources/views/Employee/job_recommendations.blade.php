@extends('layouts.EmployeeMaster')

@section('content')
<style>
    
</style>

<!-- Breadcrumbs Header -->
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Personalized AI Job Matches</h1>
                    <p>Intelligent career matches generated from your skills, qualifications, work history, and profile summary.</p>
                </div>
                <ul class="breadcrumb-nav">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('employee.profile') }}">Dashboard</a></li>
                    <li>AI Recommendations</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<div class="rec-page-wrapper py-4">
    <div class="container">

        <!-- Flash Success Notification -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center" role="alert">
                <div class="rounded-circle bg-success text-white p-2 d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-success">Success</h6>
                    <small class="text-dark">{{ session('success') }}</small>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Top Header & Action Controls -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <h2 class="rec-header-title mb-0">
                        Recommended Jobs
                    </h2>
                    @if ($isPremium)
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold shadow-xs">
                            <i class="fas fa-crown me-1"></i> PRO ACTIVE
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill fw-bold border">
                            FREE TIER
                        </span>
                    @endif
                </div>
                <p class="text-muted mb-0 small">
                    Every position is strictly verified against your technical competencies.
                </p>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if (!$isPremium)
                    <a href="{{ route('employee.subscription.index') }}" class="btn btn-warning px-3 py-2 rounded-pill fw-bold text-dark shadow-sm">
                        <i class="fas fa-crown me-1"></i> Upgrade to AI Pro (₹399)
                    </a>
                @endif
                <a href="{{ route('employee.recommendations.page', ['refresh' => 1]) }}" class="btn btn-outline-primary px-3 py-2 rounded-pill shadow-sm" title="Refresh Recommendations">
                    <i class="fas fa-sync-alt me-1"></i> Re-Analyze
                </a>
                <a href="{{ route('Employee.browse_job') }}" class="btn btn-primary px-3 py-2 rounded-pill shadow-sm" style="background: #2563eb;">
                    <i class="fas fa-search me-1"></i> Browse All Vacancies
                </a>
            </div>
        </div>

        <!-- Candidate Profile Snapshot Bar -->
        

        <!-- Upgrade Banner (For Free Users) -->
        @if (!$isPremium)
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                <div class="card-body p-4 p-md-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; font-size: 1.35rem; flex-shrink: 0;">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-white">Unlock Full AI Intelligence & 90-Day Action Roadmap</h5>
                            <p class="mb-0 text-white-50 small" style="max-width: 680px;">
                                Free tier includes 3 basic recommendations. Upgrade to <strong>AI Career Pro (₹399/mo)</strong> to unlock 10+ matching vacancies, in-depth candidate improvement tips, job-specific skill gap analysis, and your custom career roadmap.
                            </p>
                        </div>
                    </div>
                    <div>
                        <a href="{{ route('employee.subscription.checkout') }}" class="btn btn-warning px-4 py-2 rounded-pill fw-bold text-dark shadow-sm">
                            Upgrade Now for ₹399 <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Advanced AI Career Guidance & 90-Day Roadmap (Exclusive for Pro Subscribers) -->
        @if ($isPremium && isset($careerGuidance['guidance']))
            @php $cg = $careerGuidance['guidance']; @endphp
            <div class="card border-0 shadow-sm rounded-4 mb-5 overflow-hidden border-top border-4 border-primary bg-white">
                <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning text-dark px-2 py-1 rounded-pill fw-bold"><i class="fas fa-crown"></i> PRO EXCLUSIVE</span>
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="fas fa-compass text-primary me-2"></i>Advanced AI Career Guidance & 90-Day Action Roadmap
                        </h5>
                    </div>
                    <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill small">
                        <i class="fas fa-robot me-1"></i> Personalized for {{ $employee->full_name }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <!-- Executive AI Summary -->
                    <div class="p-3 bg-light rounded-3 mb-4 border-start border-4 border-primary">
                        <span class="text-muted small fw-bold text-uppercase d-block mb-1" style="letter-spacing: 0.5px;">Executive Assessment</span>
                        <p class="mb-0 text-dark fw-medium" style="line-height: 1.6;">
                            {{ $cg['summary'] ?? 'Your profile demonstrates strong alignment with high-growth technology roles.' }}
                        </p>
                    </div>

                    <div class="row g-4 mb-4">
                        <!-- Target Next-Level Roles -->
                        <div class="col-lg-6">
                            <div class="p-3 border rounded-3 h-100 bg-white">
                                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-bullseye me-2"></i>Target High-Growth Roles</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($cg['target_roles'] ?? [] as $role)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fs-6 fw-semibold">
                                            {{ $role }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Market Salary Benchmark -->
                        <div class="col-lg-6">
                            <div class="p-3 border rounded-3 h-100 bg-white">
                                <h6 class="fw-bold text-success mb-3"><i class="fas fa-chart-line me-2"></i>Market Compensation Benchmark</h6>
                                <div class="row g-2 text-center">
                                    <div class="col-6">
                                        <div class="bg-light p-2 rounded-3 border">
                                            <small class="text-muted d-block">Current Role Band</small>
                                            <strong class="text-dark fs-6">{{ $cg['salary_benchmark']['current_range'] ?? '₹6.0 - ₹10.0 LPA' }}</strong>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="bg-success-subtle p-2 rounded-3 border border-success-subtle">
                                            <small class="text-success d-block fw-semibold">Target Post-Upskill Band</small>
                                            <strong class="text-success fs-6">{{ $cg['salary_benchmark']['projection_with_upskill'] ?? '₹12.0 - ₹18.0 LPA' }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 90-Day Execution Roadmap -->
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-calendar-alt text-warning me-2"></i>Your 90-Day Milestone Execution Plan</h6>
                    <div class="row g-3 mb-4">
                        @foreach($cg['roadmap_90_days'] ?? [] as $milestone)
                            <div class="col-md-4">
                                <div class="roadmap-phase-card h-100 p-3 shadow-none">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-dark text-white rounded-pill px-2 py-1 small">{{ $milestone['month'] ?? 'Phase' }}</span>
                                        <i class="fas fa-check-circle text-primary opacity-50"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-2 small">{{ $milestone['focus'] ?? 'Skill Foundation' }}</h6>
                                    <ul class="list-unstyled mb-0 small text-muted">
                                        @foreach($milestone['tasks'] ?? [] as $task)
                                            <li class="mb-1 d-flex align-items-start">
                                                <i class="fas fa-chevron-right text-primary me-2 mt-1" style="font-size: 10px;"></i>
                                                <span>{{ $task }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Priority Skills -->
                    @if(!empty($cg['priority_skills']))
                        <h6 class="fw-bold text-dark mb-2"><i class="fas fa-star text-warning me-2"></i>Priority High-ROI Skills to Learn Next</h6>
                        <div class="row g-2">
                            @foreach($cg['priority_skills'] as $ps)
                                <div class="col-md-4">
                                    <div class="p-2 border rounded-3 bg-light small h-100">
                                        <strong class="text-dark d-block mb-1">{{ $ps['name'] }}</strong>
                                        <span class="text-muted">{{ $ps['reason'] }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @elseif (!$isPremium)
            <!-- Locked Career Guidance Teaser for Free Users -->
            <div class="card border-0 shadow-sm rounded-4 mb-5 overflow-hidden position-relative bg-white">
                <div class="card-body p-4 text-center py-5">
                    <div class="rounded-circle bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center p-3 mb-3" style="width: 64px; height: 64px;">
                        <i class="fas fa-lock fa-2x"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Advanced AI Career Guidance & 90-Day Roadmap</h4>
                    <p class="text-muted mx-auto mb-4" style="max-width: 640px;">
                        Receive an executive AI evaluation of your profile: optimal target engineering roles, compensation growth benchmarks, priority high-ROI technical skills, and a structured month-by-month career advancement roadmap.
                    </p>
                    <div class="d-inline-flex flex-wrap gap-2 justify-content-center">
                        <a href="{{ route('employee.subscription.checkout') }}" class="btn btn-warning px-4 py-2 rounded-pill fw-bold text-dark shadow-sm">
                            <i class="fas fa-crown me-1"></i> Unlock with AI Career Pro (₹399/mo)
                        </a>
                        <a href="{{ route('employee.subscription.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill fw-semibold">
                            View Plan Details
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Filter / Counter Bar -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold text-dark mb-0">
                Matching Positions ({{ count($jobs) }})
                @if (!$isPremium)
                    <span class="badge bg-secondary-subtle text-secondary small ms-2 fw-normal">Basic Tier (Top 3)</span>
                @else
                    <span class="badge bg-primary-subtle text-primary small ms-2 fw-normal">Pro Tier (Up to 10)</span>
                @endif
            </h5>
            <div>
                @if($source === 'ai')
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill border border-primary-subtle">
                        <i class="fas fa-robot me-1"></i> Re-Ranked by Gemini AI
                    </span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill border">
                        <i class="fas fa-sliders-h me-1"></i> Smart Skill Matching
                    </span>
                @endif
            </div>
        </div>

        <!-- Job Recommendations List -->
        @forelse($jobs as $job)
            @php
                $matchScore = $job['match_score'] ?? 50;
                if ($matchScore >= 75) {
                    $scoreBadgeClass = 'bg-success text-white';
                    $scoreBorderClass = 'border-success';
                } elseif ($matchScore >= 55) {
                    $scoreBadgeClass = 'bg-primary text-white';
                    $scoreBorderClass = 'border-primary';
                } else {
                    $scoreBadgeClass = 'bg-warning text-dark';
                    $scoreBorderClass = 'border-warning';
                }
                $initial = strtoupper(substr($job['employer_name'] ?? 'C', 0, 1));
            @endphp

            <div class="job-card-wrapper mb-4">
                <div class="card job-rec-card overflow-hidden">
                    <div class="card-body p-4 p-md-4">
                        <!-- Top Header: Logo/Monogram, Title, Meta, Match Score -->
                        <div class="job-card-header-flex gap-3 mb-3">
                            <div class="d-flex align-items-start gap-3">
                                <!-- Company Monogram Avatar -->
                                <div class="employer-avatar flex-shrink-0">
                                    {{ $initial }}
                                </div>

                                <div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                        <h4 class="fw-bold mb-0">
                                            <a href="{{ $job['url'] }}" class="text-dark text-decoration-none hover-primary">
                                                {{ $job['title'] }}
                                            </a>
                                        </h4>
                                        <span class="badge bg-light text-dark border px-2 py-1 small">
                                            {{ $job['employment_type'] }}
                                        </span>
                                    </div>

                                    <div class="text-muted small d-flex flex-wrap align-items-center gap-2 mt-1">
                                        <span class="fw-semibold text-primary">
                                            <i class="fas fa-building me-1"></i>{{ $job['employer_name'] }}
                                        </span>
                                        <span>•</span>
                                        <span>
                                            <i class="fas fa-map-marker-alt me-1"></i>{{ $job['location'] }}
                                        </span>
                                        <span>•</span>
                                        <span class="fw-bold text-dark">
                                            <i class="fas fa-rupee-sign me-1 text-muted"></i>{{ $job['salary_formatted'] }}
                                        </span>
                                        <span>•</span>
                                        <span><i class="fas fa-users me-1 text-muted"></i>{{ $job['vacancies'] }} Opening(s)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Match Score Pill -->
                            <div class="text-md-end mt-3 mt-md-0 flex-shrink-0">
                                <span class="badge {{ $scoreBadgeClass }} px-3 py-2 rounded-pill fs-6 fw-bold shadow-xs">
                                    {{ $matchScore }}% Match • {{ $job['match_level'] }}
                                </span>
                                <small class="d-block text-muted mt-1" style="font-size: 11px;">
                                    Candidate Profile Alignment
                                </small>
                            </div>
                        </div>

                        <hr class="text-muted opacity-25 my-3">

                        <!-- Why Recommended vs What to Improve Side-by-Side -->
                        <div class="row g-3 mb-3">
                            <!-- Why Recommended -->
                            <div class="col-lg-6">
                                <div class="rec-box-why p-3 h-100">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fas fa-check-circle text-primary"></i>
                                        <strong class="text-primary small" style="letter-spacing: 0.5px;">WHY THIS ROLE WAS RECOMMENDED</strong>
                                    </div>
                                    <p class="small text-dark mb-0" style="line-height: 1.6;">
                                        {{ $job['why_recommended'] }}
                                    </p>
                                </div>
                            </div>

                            <!-- What to Improve (Gated for Free, Unlocked for Pro) -->
                            <div class="col-lg-6">
                                @if ($job['is_premium_unlocked'] && !empty($job['what_to_improve']))
                                    <div class="rec-box-improve p-3 h-100">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="fas fa-lightbulb text-warning"></i>
                                                <strong class="text-dark small" style="letter-spacing: 0.5px;">WHAT YOU NEED TO IMPROVE</strong>
                                            </div>
                                            <span class="badge bg-warning text-dark small py-1 px-2 rounded-pill fw-bold" style="font-size: 10px;">PRO UNLOCKED</span>
                                        </div>
                                        <p class="small text-dark mb-0" style="line-height: 1.6;">
                                            {{ $job['what_to_improve'] }}
                                        </p>
                                    </div>
                                @else
                                    <div class="rec-box-locked p-3 h-100">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="fas fa-lock text-warning"></i>
                                                <strong class="text-dark small" style="letter-spacing: 0.5px;">IMPROVEMENT SUGGESTIONS</strong>
                                            </div>
                                            <span class="badge bg-secondary-subtle text-secondary small py-1 px-2 rounded-pill fw-semibold" style="font-size: 10px;">PRO FEATURE</span>
                                        </div>
                                        <p class="small text-muted mb-2" style="line-height: 1.5;">
                                            Actionable recommendations on how to tailor your technical projects and experience to maximize interview shortlists for this specific role.
                                        </p>
                                        <a href="{{ route('employee.subscription.checkout') }}" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark px-3 shadow-none">
                                            <i class="fas fa-crown me-1"></i> Unlock with Pro
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Skills Alignment & Skill Gap Analysis Grid -->
                        <div class="row g-3 mb-3">
                            <!-- Matched Skills -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <span class="text-muted small fw-bold d-block mb-2">
                                        <i class="fas fa-check-double text-success me-1"></i>Verified Matching Skills:
                                    </span>
                                    <div class="d-flex flex-wrap gap-1">
                                        @if(!empty($job['matched_skills']))
                                            @foreach($job['matched_skills'] as $skill)
                                                <span class="skill-badge-matched">
                                                    ✓ {{ $skill }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-muted small">None listed</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Job-Specific Skill Gap Analysis -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-white h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted small fw-bold">
                                            <i class="fas fa-exclamation-triangle text-warning me-1"></i>Job-Specific Skill Gap Analysis:
                                        </span>
                                        @if (!$job['is_premium_unlocked'])
                                            <span class="badge bg-secondary-subtle text-secondary small py-0 px-2 rounded-pill" style="font-size: 10px;">LOCKED</span>
                                        @endif
                                    </div>

                                    @if ($job['is_premium_unlocked'])
                                        <div>
                                            @if(!empty($job['missing_skills']))
                                                <div class="d-flex flex-wrap gap-1 mb-2">
                                                    @foreach($job['missing_skills'] as $skill)
                                                        <span class="skill-badge-missing">
                                                            + {{ $skill }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                                @if(isset($job['skill_gap_analysis']['gap_summary']))
                                                    <p class="small text-muted mb-0 bg-light p-2 rounded-2">
                                                        <i class="fas fa-info-circle text-primary me-1"></i>{{ $job['skill_gap_analysis']['gap_summary'] }}
                                                    </p>
                                                @endif
                                            @else
                                                <span class="text-success small fw-semibold">
                                                    <i class="fas fa-star me-1"></i>You meet 100% of required skills for this role!
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="bg-light p-2 rounded-3 text-muted small border">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <span>
                                                    <i class="fas fa-lock text-warning me-1"></i>
                                                    <strong>{{ $job['missing_skills_count'] }} missing skill(s)</strong> identified for this opening.
                                                </span>
                                                <a href="{{ route('employee.subscription.checkout') }}" class="btn btn-outline-warning btn-sm py-0 px-2 rounded-pill text-dark fw-bold">
                                                    Reveal
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer: Prerequisites & Apply CTA -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 border-top">
                            <div class="small text-muted d-flex flex-wrap align-items-center gap-3">
                                <span>
                                    <strong>Education:</strong> {{ $job['qualification_required'] }}
                                </span>
                                <span>•</span>
                                <span>
                                    <strong>Experience:</strong> {{ $job['experience_required'] }}
                                </span>
                                <span>•</span>
                                <span>
                                    <strong>Apply By:</strong> {{ $job['last_apply_date'] }}
                                </span>
                            </div>

                            <div>
                                <a href="{{ $job['url'] }}" class="btn btn-primary px-4 py-2 fw-semibold rounded-pill shadow-sm" style="background: #2563eb;">
                                    View Details & Apply <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <!-- Modern Empty State -->
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center my-4 bg-white">
                <div class="rounded-circle bg-light text-muted d-inline-flex align-items-center justify-content-center p-4 mb-3 mx-auto" style="width: 80px; height: 80px;">
                    <i class="fas fa-search-minus fa-2x text-primary opacity-75"></i>
                </div>
                <h4 class="fw-bold text-dark mb-2">No Matching Jobs Found for Your Skills</h4>
                <p class="text-muted mx-auto mb-4" style="max-width: 620px; line-height: 1.6;">
                    Our AI recommendation engine strictly requires <strong>at least 3 matching skills</strong> between your profile and a vacancy.
                    @if(!empty($employee->skills))
                        Currently, none of the active vacancies share at least 3 matching skills with your listed profile skills (<strong>{{ is_array($employee->skills) ? implode(', ', $employee->skills) : $employee->skills }}</strong>).
                    @else
                        You haven't listed any skills in your profile yet. Add at least 3 technical competencies to unlock personalized job recommendations.
                    @endif
                </p>
                <div class="d-flex justify-content-center flex-wrap gap-2">
                    <a href="{{ route('employee.profile.edit') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" style="background: #2563eb;">
                        <i class="fas fa-edit me-1"></i> Update Skills in Profile
                    </a>
                    <a href="{{ route('Employee.browse_job') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        <i class="fas fa-briefcase me-1"></i> Browse All Vacancies
                    </a>
                </div>
            </div>
        @endforelse

        <!-- Upgrade Teaser at the end of basic recommendations for Free users -->
        @if (!$isPremium && count($jobs) > 0)
            <div class="card border-0 shadow-sm rounded-4 text-center p-5 mt-4" style="background: linear-gradient(135deg, #f0f7ff 0%, #e0e7ff 100%); border: 2px dashed #6366f1 !important;">
                <div class="mx-auto" style="max-width: 620px;">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center p-3 mb-3 shadow-sm" style="width: 56px; height: 56px;">
                        <i class="fas fa-layer-group fa-lg"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Want to see more recommendations?</h4>
                    <p class="text-muted small mb-4" style="line-height: 1.6;">
                        You've reached the free tier limit of 3 basic recommendations. <strong>AI Career Pro</strong> unlocks up to 10+ matching vacancies, in-depth candidate improvement tips, job-specific skill gap analysis, and your personalized 90-day execution roadmap.
                    </p>
                    <a href="{{ route('employee.subscription.checkout') }}" class="btn btn-primary px-5 py-3 rounded-pill fw-bold shadow" style="background: #2563eb;">
                        <i class="fas fa-crown me-1 text-warning"></i> Upgrade to AI Career Pro for ₹399/mo
                    </a>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
