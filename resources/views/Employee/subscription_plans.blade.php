@extends('layouts.EmployeeMaster')

@section('content')
<!-- Custom Modern Styles for Subscription Page -->
<style>
    .sub-hero-section {
        background: radial-gradient(circle at 50% 0%, #eff6ff 0%, #f8fafc 70%);
        padding: 60px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .sub-hero-title {
        font-size: clamp(2rem, 1.2rem + 2.5vw, 3rem);
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.2;
        color: #0f172a;
    }
    .sub-gradient-text {
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .sub-active-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
    }
    .sub-active-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 350px;
        height: 350px;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.15) 0%, transparent 70%);
        pointer-events: none;
    }
    .pricing-card {
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        border: 1px solid #e2e8f0;
        background: #ffffff;
    }
    .pricing-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.12) !important;
    }
    .pricing-card-featured {
        border: 2px solid #3b82f6 !important;
        box-shadow: 0 20px 45px -12px rgba(37, 99, 235, 0.22) !important;
        position: relative;
    }
    .pricing-card-featured:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px -12px rgba(37, 99, 235, 0.3) !important;
    }
    .feature-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .table-sub-history th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        background-color: #f8fafc;
    }
    .comparison-check {
        color: #10b981;
        font-size: 1.15rem;
    }
    .comparison-cross {
        color: #cbd5e1;
        font-size: 1.15rem;
    }
</style>

<!-- Breadcrumbs Header -->
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">AI Career Pro Membership</h1>
                    <p>Upgrade to unlock in-depth AI job recommendations, skill gap analysis, and 90-day roadmaps.</p>
                </div>
                <ul class="breadcrumb-nav">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('employee.recommendations.page') }}">AI Recommendations</a></li>
                    <li>Membership Plans</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<!-- Subscriptions Page Container -->
<div class="sub-hero-section">
    <div class="container">

        <!-- Flash Notifications -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center" role="alert">
                <div class="rounded-circle bg-success text-white p-2 d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px;">
                    <i class="fas fa-check"></i>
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
                <div class="rounded-circle bg-danger text-white p-2 d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-danger">Notification</h6>
                    <small class="text-dark">{{ session('error') }}</small>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Active Pro Member Status Banner (Displayed for active subscribers) -->
        @if ($isPremium && $activeSubscription)
            <div class="card sub-active-banner rounded-4 shadow-lg mb-5 overflow-hidden text-white">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-8">
                            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-warning text-dark fw-bold small mb-3 shadow-sm">
                                <i class="fas fa-crown"></i>
                                <span>ACTIVE PRO SUBSCRIBER</span>
                            </div>
                            <h2 class="text-white fw-bold mb-2">You Have AI Career Pro Activated</h2>
                            <p class="text-white-50 mb-3" style="max-width: 650px;">
                                You currently have unrestricted access to 10+ AI job matches, personalized improvement advice, complete skill gap analyses, and your custom 90-day career roadmap.
                            </p>
                            
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <div class="d-flex flex-column flex-sm-row flex-lg-column gap-2 justify-content-end">
                                <a href="{{ route('employee.recommendations.page') }}" class="btn btn-warning px-4 py-3 rounded-pill fw-bold text-dark shadow-sm">
                                    <i class="fas fa-magic me-2"></i> View AI Recommendations
                                </a>
                                <a href="{{ route('employee.subscription.checkout') }}" class="btn btn-outline-light px-4 py-3 rounded-pill fw-bold">
                                    <i class="fas fa-redo-alt me-2"></i> Extend Membership
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Header Section -->
        <div class="text-center mx-auto mb-5" style="max-width: 760px;">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-primary-subtle text-primary fw-semibold small mb-3">
                <i class="fas fa-sparkles text-primary"></i>
                <span>Invest in Your Career Growth</span>
            </div>
            <h1 class="sub-hero-title mb-3">
                Unlock Your Potential with <span class="sub-gradient-text">AI Career Pro</span>
            </h1>
            <p class="text-muted fs-6 mb-0" style="line-height: 1.6;">
                Choose the single plan built to turn generic job hunts into data-backed interviews. Free basic matching to get you started, or full AI career intelligence to land your next high-paying role.
            </p>
        </div>

        <!-- Pricing Cards Section -->
        <div class="row justify-content-center g-4 mb-5">
            <!-- Free Plan Card -->
            <div class="col-lg-5 col-md-6">
                <div class="card pricing-card h-100 rounded-4 p-4 p-xl-5 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2 rounded-pill fw-bold">STANDARD TIER</span>
                        @if (!$isPremium)
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill small fw-semibold">
                                Current Plan
                            </span>
                        @endif
                    </div>

                    <h3 class="fw-bold text-dark mb-1">Free Seeker</h3>
                    <p class="text-muted small mb-4">Essential tools to search and apply for open opportunities across employers.</p>

                    <div class="d-flex align-items-baseline mb-4 pb-3 border-bottom">
                        <span class="display-5 fw-bold text-dark">₹0</span>
                        <span class="text-muted ms-2">/ forever</span>
                    </div>

                    <ul class="list-unstyled mb-5 d-flex flex-column gap-3 small">
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-success me-3 fs-6"></i>
                            <span>Browse & Apply to all approved vacancies</span>
                        </li>
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-success me-3 fs-6"></i>
                            <span><strong>1 AI Resume Analysis</strong> & ATS score / month</span>
                        </li>
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-success me-3 fs-6"></i>
                            <span>Up to <strong>3 Basic</strong> AI Job Recommendations</span>
                        </li>
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-success me-3 fs-6"></i>
                            <span>Overall Candidate Match Percentage fit</span>
                        </li>
                        <li class="d-flex align-items-center text-muted">
                            <i class="fas fa-times-circle text-danger opacity-50 me-3 fs-6"></i>
                            <span class="text-decoration-line-through">Candidate Improvement Suggestions</span>
                        </li>
                        <li class="d-flex align-items-center text-muted">
                            <i class="fas fa-times-circle text-danger opacity-50 me-3 fs-6"></i>
                            <span class="text-decoration-line-through">Job-Specific Skill Gap Analysis</span>
                        </li>
                        <li class="d-flex align-items-center text-muted">
                            <i class="fas fa-times-circle text-danger opacity-50 me-3 fs-6"></i>
                            <span class="text-decoration-line-through">Advanced AI 90-Day Career Roadmap</span>
                        </li>
                    </ul>

                    <div class="mt-auto">
                        <button class="btn btn-light w-100 py-3 rounded-pill fw-bold text-muted border" disabled>
                            {{ $isPremium ? 'Basic Included' : 'Current Plan' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Pro Plan Card -->
            <div class="col-lg-5 col-md-6">
                <div class="card pricing-card pricing-card-featured h-100 rounded-4 p-4 p-xl-5">
                    <!-- Popular Tag -->
                    <div class="position-absolute top-0 start-50 translate-middle">
                        <span class="badge bg-primary text-white px-4 py-2 rounded-pill fw-bold shadow" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <i class="fas fa-bolt me-1 text-warning"></i> ACCELERATE YOUR SEARCH
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                            <i class="fas fa-crown me-1"></i> PRO MEMBERSHIP
                        </span>
                        @if ($isPremium)
                            <span class="badge bg-success text-white px-3 py-1 rounded-pill small fw-semibold">
                                Active Plan
                            </span>
                        @endif
                    </div>

                    <h3 class="fw-bold text-dark mb-1">AI Career Pro</h3>
                    <p class="text-muted small mb-4">Complete AI intelligence suite: unlimited skill matching, deep gap analysis, and tailored career roadmap.</p>

                    <div class="d-flex align-items-baseline mb-4 pb-3 border-bottom">
                        <span class="display-5 fw-bold text-primary">₹399</span>
                        <span class="text-muted ms-2">/ month</span>
                        <span class="badge bg-primary-subtle text-primary rounded-pill ms-auto small">Billed Monthly</span>
                    </div>

                    <ul class="list-unstyled mb-5 d-flex flex-column gap-3 small">
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-primary me-3 fs-6"></i>
                            <span><strong>10 AI Resume Analyses & ATS Scans</strong> / month</span>
                        </li>
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-primary me-3 fs-6"></i>
                            <span><strong>10+ Deep AI Job Matches</strong> analyzed with Gemini AI</span>
                        </li>
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-primary me-3 fs-6"></i>
                            <span><strong>Step-by-Step Improvement Suggestions</strong> per opening</span>
                        </li>
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-primary me-3 fs-6"></i>
                            <span><strong>Job-Specific Skill Gap Analysis</strong> & missing tools</span>
                        </li>
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-primary me-3 fs-6"></i>
                            <span><strong>90-Day Execution Roadmap</strong> with monthly goals</span>
                        </li>
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-primary me-3 fs-6"></i>
                            <span><strong>Market Salary Benchmarking</strong> & target high-growth roles</span>
                        </li>
                        <li class="d-flex align-items-center text-dark">
                            <i class="fas fa-check-circle text-primary me-3 fs-6"></i>
                            <span>Direct technical resume optimization tips</span>
                        </li>
                    </ul>

                    <div class="mt-auto">
                        @if ($isPremium)
                            <a href="{{ route('employee.subscription.checkout') }}" class="btn btn-outline-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                                <i class="fas fa-sync-alt me-2"></i> Extend Membership for ₹399
                            </a>
                        @else
                            <a href="{{ route('employee.subscription.checkout') }}" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow" style="background: #2563eb; font-size: 1.05rem;">
                                Upgrade to Pro Now <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- 4-Pillar Value Proposition Grid -->
        <div class="my-5 pt-3">
            <div class="text-center mb-5">
                <span class="badge bg-light text-primary border px-3 py-2 rounded-pill fw-semibold small mb-2">Exclusive Capabilities</span>
                <h3 class="fw-bold text-dark">What AI Career Pro Gives You</h3>
                <p class="text-muted small">Designed specifically to give you the competitive edge in modern tech hiring pipelines.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="feature-icon-box bg-primary-subtle text-primary mb-3">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">Deep AI Matching</h6>
                        <p class="text-muted small mb-0">
                            Beyond standard keyword searches. Gemini AI analyzes your skills, qualification, and bio summary to uncover ideal jobs.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="feature-icon-box bg-warning-subtle text-warning mb-3">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">Exact Skill Gap Analysis</h6>
                        <p class="text-muted small mb-0">
                            Never wonder why an application stalled. See exactly which libraries, frameworks, or tools you need to master.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="feature-icon-box bg-success-subtle text-success mb-3">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">90-Day Action Roadmap</h6>
                        <p class="text-muted small mb-0">
                            A structured monthly plan guiding your skill acquisition, portfolio projects, and interview preparation.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="feature-icon-box bg-info-subtle text-info mb-3">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-2">Salary Benchmarking</h6>
                        <p class="text-muted small mb-0">
                            Know your worth. Gain real-world salary ranges for your current tech stack and growth trajectories.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Feature Comparison Table -->
        

        <!-- Subscription & Billing History Table (If user has transactions) -->
        @if ($history->isNotEmpty())
            <div class="card border-0 shadow-sm rounded-4 mt-5 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="fas fa-receipt me-2 text-primary"></i> Your Billing & Subscription Records
                    </h5>
                    <span class="badge bg-light text-muted border px-3 py-1 rounded-pill small">
                        {{ $history->count() }} Transaction(s)
                    </span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-sub-history">
                        <thead>
                            <tr>
                                <th class="ps-4">Plan Name</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Transaction ID</th>
                                <th>Validity Period</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @foreach ($history as $sub)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-warning text-dark p-1 rounded-circle" style="width: 22px; height: 22px; font-size: 10px;">
                                                <i class="fas fa-crown"></i>
                                            </span>
                                            <span>{{ $sub->plan_name }}</span>
                                        </div>
                                    </td>
                                    <td class="fw-semibold text-dark">₹{{ number_format($sub->amount, 2) }}</td>
                                    <td>{{ $sub->payment_method }}</td>
                                    <td><code class="text-primary">{{ $sub->payment_id }}</code></td>
                                    <td class="text-muted">
                                        {{ $sub->starts_at->format('d M Y') }} — {{ $sub->expires_at->format('d M Y') }}
                                        <div class="text-muted" style="font-size: 11px;">
                                            @if ($sub->is_active)
                                                <span class="text-success fw-semibold">Expires {{ $sub->expires_at->diffForHumans() }}</span>
                                            @else
                                                <span>Expired {{ $sub->expires_at->diffForHumans() }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if ($sub->is_active)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill fw-semibold">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill fw-semibold">
                                                Expired
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
