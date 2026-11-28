@extends('layouts.EmployeeMaster')

@section('content')
<style>
    .ats-circle-gauge {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        position: relative;
        background: #fff;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
        border: 8px solid;
    }
    .ats-score-num {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1;
    }
    .ats-score-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        margin-top: 4px;
    }
    .analyzer-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .skill-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin: 3px;
    }
    .skill-badge-tech {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }
    .skill-badge-soft {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .skill-badge-tool {
        background: #faf5ff;
        color: #7e22ce;
        border: 1px solid #e9d5ff;
    }
    .skill-badge-cert {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .missing-keyword-badge {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px dashed #fca5a5;
        font-size: 0.8rem;
        padding: 5px 10px;
        border-radius: 15px;
        margin: 3px;
        display: inline-block;
    }
    .bullet-point-box {
        background: #f8fafc;
        border-left: 4px solid #3b82f6;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 12px;
    }
</style>

<!-- Breadcrumbs Header -->
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">AI Resume Analyzer & ATS Score</h1>
                    <p>Audit your resume against enterprise Applicant Tracking Systems (ATS), identify extracted skills, and get personalized improvement suggestions.</p>
                </div>
                <ul class="breadcrumb-nav">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('employee.profile') }}">Dashboard</a></li>
                    <li>Resume Analyzer</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<div class="py-5" style="background-color: #f1f5f9;">
    <div class="container">

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center" role="alert">
                <div class="rounded-circle bg-success text-white p-2 d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                    <i class="lni lni-checkmark"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-success">Success</h6>
                    <small class="text-dark">{{ session('success') }}</small>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center" role="alert">
                <div class="rounded-circle bg-danger text-white p-2 d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                    <i class="lni lni-warning"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-danger">Notice</h6>
                    <small class="text-dark">{{ session('error') }}</small>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Top Quota & Tier Banner -->
        <div class="analyzer-card p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-3 mb-lg-0">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <h4 class="mb-0 fw-bold text-dark">
                            <i class="lni lni-files text-primary me-2"></i>AI Resume Audit
                        </h4>
                        @if ($quota['plan'] === 'pro')
                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold">
                                <i class="lni lni-crown me-1"></i> PRO PLAN
                            </span>
                        @else
                            <span class="badge bg-secondary text-white px-3 py-1 rounded-pill fw-bold">
                                FREE PLAN
                            </span>
                        @endif
                    </div>
                    <p class="text-muted mb-0 small">
                        @if ($quota['plan'] === 'pro')
                            You have <strong>10 AI Resume Analyses per month</strong>. Evaluate multiple job roles, compare tailored keyword matches, and view deep STAR method rewrites.
                        @else
                            You have <strong>1 AI Resume Analysis per month</strong> on the Free tier. Upgrade to AI Career Pro for 10 analyses/month, role-specific ATS match checks, and deep rewrite advice!
                        @endif
                    </p>
                </div>
                <div class="col-lg-5">
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="small fw-bold text-secondary">Monthly Usage</span>
                            <span class="badge {{ $quota['remaining'] > 0 ? 'bg-primary' : 'bg-danger' }}">
                                {{ $quota['used'] }} / {{ $quota['limit'] }} Used
                            </span>
                        </div>
                        @php
                            $percentage = min(100, round(($quota['used'] / max(1, $quota['limit'])) * 100));
                        @endphp
                        <div class="progress mb-2" style="height: 8px;">
                            <div class="progress-bar {{ $quota['remaining'] > 0 ? 'bg-primary' : 'bg-danger' }}" 
                                 role="progressbar" 
                                 style="width: {{ $percentage }}%;" 
                                 aria-valuenow="{{ $percentage }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted" style="font-size: 0.75rem;">
                                @if ($quota['remaining'] > 0)
                                    <strong>{{ $quota['remaining'] }}</strong> remaining &bull; Resets {{ $quota['resets_at'] }}
                                @else
                                    <strong class="text-danger">Limit reached</strong> &bull; Resets {{ $quota['resets_at'] }}
                                @endif
                            </small>
                            @if ($quota['plan'] === 'free')
                                <a href="{{ route('employee.subscription.index') }}" class="btn btn-sm btn-warning fw-bold py-1 px-3 rounded-pill text-dark" style="font-size: 0.75rem;">
                                    <i class="lni lni-crown me-1"></i> Upgrade to Pro (10/mo)
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Left Column: Actions & Input Form -->
            <div class="col-lg-4 mb-4">
                <div class="analyzer-card p-4">
                    <h5 class="fw-bold mb-3 text-dark">
                        <i class="lni lni-rocket text-primary me-2"></i>Run New Analysis
                    </h5>

                    @if (!$quota['can_analyze'])
                        <div class="alert alert-warning p-3 rounded-3 mb-3 small">
                            <i class="lni lni-lock me-1"></i>
                            <strong>Monthly quota reached.</strong> 
                            @if ($quota['plan'] === 'free')
                                You have used your 1 free analysis for this month. Upgrade to <strong>AI Career Pro</strong> to get 10 monthly scans!
                                <div class="mt-2 text-center">
                                    <a href="{{ route('employee.subscription.index') }}" class="btn btn-warning btn-sm fw-bold w-100 rounded-pill text-dark">
                                        <i class="lni lni-crown me-1"></i> Upgrade Now
                                    </a>
                                </div>
                            @else
                                You have reached your limit of 10 analyses. Your quota resets on <strong>{{ $quota['resets_at'] }}</strong>.
                            @endif
                        </div>
                    @endif

                    <form action="{{ route('employee.resume.analyze') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Resume Source Selection -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-secondary">Choose Resume Source</label>
                            
                            @if ($employee->resume)
                                <div class="form-check p-3 border rounded-3 mb-2 bg-light">
                                    <input class="form-check-input" type="radio" name="resume_source" id="source_existing" value="existing" checked onchange="toggleUploadSection(false)">
                                    <label class="form-check-label d-block ms-1" for="source_existing">
                                        <div class="fw-bold text-dark small">My Saved Profile Resume</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <i class="lni lni-paperclip me-1"></i>{{ basename($employee->resume) }}
                                        </div>
                                    </label>
                                </div>
                            @endif

                            <div class="form-check p-3 border rounded-3 bg-light">
                                <input class="form-check-input" type="radio" name="resume_source" id="source_upload" value="upload" {{ empty($employee->resume) ? 'checked' : '' }} onchange="toggleUploadSection(true)">
                                <label class="form-check-label d-block ms-1" for="source_upload">
                                    <div class="fw-bold text-dark small">Upload New Resume File</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">Supports PDF or DOCX (Max 5MB)</div>
                                </label>
                            </div>
                        </div>

                        <!-- Upload File Input (shown if upload selected or no existing resume) -->
                        <div id="upload_file_wrapper" class="mb-3" style="{{ !empty($employee->resume) ? 'display: none;' : '' }}">
                            <label for="resume_file" class="form-label fw-bold small text-secondary">Select Resume File</label>
                            <input type="file" name="resume_file" id="resume_file" class="form-control" accept=".pdf,.docx,.doc">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="update_profile_resume" id="update_profile_resume" value="1">
                                <label class="form-check-label small text-muted" for="update_profile_resume">
                                    Set as my default profile resume
                                </label>
                            </div>
                        </div>

                        <!-- Target Job Matching (Optional) -->
                        <div class="mb-3">
                            <label for="target_job_id" class="form-label fw-bold small text-secondary">
                                Match Against Target Job <span class="badge bg-light text-muted border">Optional</span>
                            </label>
                            <select name="target_job_id" id="target_job_id" class="form-select form-control">
                                <option value="">-- General ATS Audit (No specific job) --</option>
                                @foreach ($activeJobs as $j)
                                    <option value="{{ $j->job_id }}">
                                        {{ $j->job_title }} @if($j->employer) &bull; {{ $j->employer->company_name }} @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text" style="font-size: 0.72rem;">
                                Select an open vacancy to predict ATS keyword matching and discover missing job requirements.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-bold shadow-sm" {{ !$quota['can_analyze'] ? 'disabled' : '' }}>
                            <i class="lni lni-magnifier me-1"></i> Analyze Resume Now
                        </button>
                    </form>

                    <!-- History List -->
                    @if ($history->count() > 0)
                        <hr class="my-4">
                        <h6 class="fw-bold small text-secondary mb-3">
                            <i class="lni lni-timer me-1"></i>Recent Analyses
                        </h6>
                        <div class="list-group list-group-flush">
                            @foreach ($history as $item)
                                <a href="{{ route('employee.resume.analyzer', ['id' => $item->id]) }}" 
                                   class="list-group-item list-group-item-action p-2 rounded-3 mb-1 border-0 d-flex justify-content-between align-items-center {{ ($currentAnalysis && $currentAnalysis->id === $item->id) ? 'bg-primary-subtle text-primary fw-bold' : '' }}">
                                    <div class="text-truncate me-2" style="font-size: 0.8rem;">
                                        @if ($item->job)
                                            <i class="lni lni-briefcase text-secondary me-1"></i>{{ $item->job->job_title }}
                                        @else
                                            <i class="lni lni-files text-secondary me-1"></i>General Audit
                                        @endif
                                        <div class="text-muted" style="font-size: 0.7rem;">{{ $item->created_at->format('M d, Y') }}</div>
                                    </div>
                                    <span class="badge rounded-pill" style="background-color: {{ $item->score_color }}; color: #fff; font-size: 0.75rem;">
                                        {{ $item->ats_score }}%
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Analysis Report -->
            <div class="col-lg-8">
                @if ($currentAnalysis)
                    <!-- Analysis Header -->
                    <div class="analyzer-card p-4 mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center mb-3 mb-md-0 border-end">
                                <div class="ats-circle-gauge" style="border-color: {{ $currentAnalysis->score_color }};">
                                    <span class="ats-score-num" style="color: {{ $currentAnalysis->score_color }};">
                                        {{ $currentAnalysis->ats_score }}<span style="font-size: 1.2rem;">%</span>
                                    </span>
                                    <span class="ats-score-label text-muted">ATS Score</span>
                                </div>
                                <div class="mt-2 fw-bold" style="color: {{ $currentAnalysis->score_color }}; font-size: 0.95rem;">
                                    {{ $currentAnalysis->score_label }}
                                </div>
                                <div class="text-muted small" style="font-size: 0.72rem;">
                                    Analyzed on {{ $currentAnalysis->created_at->format('M d, Y &bull; h:i A') }}
                                </div>
                            </div>
                            <div class="col-md-8 ps-md-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h5 class="fw-bold mb-1 text-dark">
                                            @if ($currentAnalysis->job)
                                                Target: {{ $currentAnalysis->job->job_title }}
                                            @else
                                                General Industry ATS Compatibility
                                            @endif
                                        </h5>
                                        <div class="text-muted small">
                                            <i class="lni lni-file me-1"></i>{{ $currentAnalysis->resume_name ?? 'Uploaded Document' }} ({{ strtoupper($currentAnalysis->file_type) }})
                                        </div>
                                    </div>
                                </div>

                                <!-- 4 ATS Pillars -->
                                @php
                                    $b = $currentAnalysis->score_breakdown ?? [];
                                    $fmt = $b['formatting'] ?? 75;
                                    $comp = $b['completeness'] ?? 75;
                                    $impact = $b['impact_metrics'] ?? 75;
                                    $kw = $b['keyword_alignment'] ?? 75;
                                @endphp
                                <div class="row g-2 mt-2">
                                    <div class="col-6">
                                        <div class="d-flex justify-content-between small text-secondary">
                                            <span>Formatting:</span>
                                            <strong>{{ $fmt }}%</strong>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-info" style="width: {{ $fmt }}%;"></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex justify-content-between small text-secondary">
                                            <span>Structure:</span>
                                            <strong>{{ $comp }}%</strong>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: {{ $comp }}%;"></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex justify-content-between small text-secondary">
                                            <span>Impact & Metrics:</span>
                                            <strong>{{ $impact }}%</strong>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-warning" style="width: {{ $impact }}%;"></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex justify-content-between small text-secondary">
                                            <span>Keyword Density:</span>
                                            <strong>{{ $kw }}%</strong>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-primary" style="width: {{ $kw }}%;"></div>
                                        </div>
                                    </div>
                                </div>

                                @if ($currentAnalysis->executive_summary)
                                    <div class="mt-3 p-2 bg-light rounded-3 text-secondary small border">
                                        <i class="lni lni-quotation text-primary me-1"></i>
                                        {{ $currentAnalysis->executive_summary }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Skills Identification Card -->
                    <div class="analyzer-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <h5 class="fw-bold mb-0 text-dark">
                                <i class="lni lni-layers text-primary me-2"></i>Identified Skills
                            </h5>
                            <form action="{{ route('employee.resume.sync_skills', ['id' => $currentAnalysis->id]) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-success btn-sm rounded-pill fw-bold" title="Import all identified skills into your portal profile">
                                    <i class="lni lni-reload me-1"></i> Sync Skills to My Profile
                                </button>
                            </form>
                        </div>

                        @php
                            $skills = $currentAnalysis->identified_skills ?? [];
                            $tech = (array) ($skills['technical'] ?? []);
                            $soft = (array) ($skills['soft'] ?? []);
                            $tools = (array) ($skills['tools'] ?? []);
                            $certs = (array) ($skills['certifications'] ?? []);
                        @endphp

                        @if (!empty($tech))
                            <div class="mb-3">
                                <div class="small fw-bold text-secondary mb-1">Technical & Hard Skills</div>
                                <div>
                                    @foreach ($tech as $skill)
                                        <span class="skill-badge skill-badge-tech">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (!empty($tools))
                            <div class="mb-3">
                                <div class="small fw-bold text-secondary mb-1">Tools, Frameworks & Platforms</div>
                                <div>
                                    @foreach ($tools as $tool)
                                        <span class="skill-badge skill-badge-tool">{{ $tool }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (!empty($soft))
                            <div class="mb-3">
                                <div class="small fw-bold text-secondary mb-1">Soft Skills & Competencies</div>
                                <div>
                                    @foreach ($soft as $s)
                                        <span class="skill-badge skill-badge-soft">{{ $s }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (!empty($certs))
                            <div class="mb-2">
                                <div class="small fw-bold text-secondary mb-1">Certifications & Credentials</div>
                                <div>
                                    @foreach ($certs as $c)
                                        <span class="skill-badge skill-badge-cert">{{ $c }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Strengths and Weaknesses Side-by-Side -->
                    <div class="row">
                        <!-- Strengths -->
                        <div class="col-md-6 mb-4">
                            <div class="analyzer-card p-4 h-100">
                                <h6 class="fw-bold text-success mb-3">
                                    <i class="lni lni-checkmark-circle me-1"></i>Key Strengths
                                </h6>
                                @php $strengths = (array) ($currentAnalysis->strengths ?? []); @endphp
                                @if (!empty($strengths))
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($strengths as $item)
                                            <li class="mb-2 small text-secondary d-flex align-items-start">
                                                <i class="lni lni-checkmark text-success me-2 mt-1"></i>
                                                <div>{{ $item }}</div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted small">No specific strengths captured.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Weaknesses -->
                        <div class="col-md-6 mb-4">
                            <div class="analyzer-card p-4 h-100">
                                <h6 class="fw-bold text-danger mb-3">
                                    <i class="lni lni-warning me-1"></i>Weaknesses & Potential Gaps
                                </h6>
                                @php $weaknesses = (array) ($currentAnalysis->weaknesses ?? []); @endphp
                                @if (!empty($weaknesses))
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($weaknesses as $item)
                                            <li class="mb-2 small text-secondary d-flex align-items-start">
                                                <i class="lni lni-cross-circle text-danger me-2 mt-1"></i>
                                                <div>{{ $item }}</div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted small">No major red flags detected.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Improvement Suggestions & STAR Method Rewrites -->
                    <div class="analyzer-card p-4 mb-4">
                        <h5 class="fw-bold mb-3 text-dark">
                            <i class="lni lni-bulb text-warning me-2"></i>Improvement Suggestions & STAR Rewrites
                        </h5>
                        @php $suggestions = (array) ($currentAnalysis->suggestions ?? []); @endphp
                        @if (!empty($suggestions))
                            @foreach ($suggestions as $idx => $sug)
                                <div class="bullet-point-box">
                                    <div class="fw-bold text-dark small mb-1">
                                        <span class="badge bg-primary text-white rounded-circle me-1" style="width: 20px; height: 20px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.7rem;">
                                            {{ $idx + 1 }}
                                        </span>
                                        Recommendation
                                    </div>
                                    <div class="text-secondary small">{{ $sug }}</div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted small mb-0">No specific improvements required.</p>
                        @endif
                    </div>

                    <!-- Missing Keywords Section -->
                    @php $missing = (array) ($currentAnalysis->missing_keywords ?? []); @endphp
                    @if (!empty($missing))
                        <div class="analyzer-card p-4">
                            <h5 class="fw-bold mb-2 text-dark">
                                <i class="lni lni-tag text-danger me-2"></i>Missing ATS Keywords
                            </h5>
                            <p class="text-muted small mb-3">
                                Adding these industry-standard terms to your work history and summary will increase your resume's search visibility in recruiter ATS scans:
                            </p>
                            <div>
                                @foreach ($missing as $kwItem)
                                    <span class="missing-keyword-badge">
                                        <i class="lni lni-plus me-1"></i>{{ $kwItem }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                @else
                    <!-- Empty State -->
                    <div class="analyzer-card p-5 text-center">
                        <div class="rounded-circle bg-light d-inline-flex p-4 mb-3 border">
                            <i class="lni lni-files text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">No Resume Analysis Yet</h4>
                        <p class="text-muted mx-auto mb-4" style="max-width: 500px;">
                            Select your saved profile resume or upload a new file on the left to get your ATS compatibility score, identified skills, strengths, weaknesses, and personalized rewrite suggestions.
                        </p>
                        <div class="d-inline-flex gap-2">
                            <button type="button" class="btn btn-primary px-4 py-2 rounded-pill fw-bold" onclick="document.getElementById('source_upload').click();">
                                <i class="lni lni-upload me-1"></i> Upload Resume
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

<script>
    function toggleUploadSection(show) {
        var wrapper = document.getElementById('upload_file_wrapper');
        if (wrapper) {
            wrapper.style.display = show ? 'block' : 'none';
        }
    }
</script>
@endsection
