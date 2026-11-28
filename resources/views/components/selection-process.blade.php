@php
    $companyName = $job->company_name ?? ($job->employer->company_name ?? 'The employer');
@endphp

<div class="selection-process-card">
    <!-- Header -->
    <div class="selection-header">
        <div class="selection-icon-box">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#06b6d4" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="2"></rect>
                <rect x="14" y="3" width="7" height="7" rx="2"></rect>
                <rect x="14" y="14" width="7" height="7" rx="2"></rect>
                <rect x="3" y="14" width="7" height="7" rx="2"></rect>
            </svg>
        </div>
        <div class="selection-title-group">
            <span class="selection-badge-title">SELECTION</span>
            <h3 class="selection-main-heading">How the process works</h3>
        </div>
    </div>

    <!-- Steps Timeline -->
    <div class="selection-timeline-wrapper">
        <div class="selection-timeline-track"></div>
        <div class="selection-steps-grid">
            
            <!-- Step 1 -->
            <div class="selection-step-item">
                <div class="selection-step-icon-wrap">
                    <div class="selection-step-circle active">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13"></line>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                        </svg>
                    </div>
                </div>
                <div class="selection-step-body">
                    <span class="selection-step-number">STEP 1</span>
                    <h4 class="selection-step-name">Apply</h4>
                    <p class="selection-step-desc">Sign in with your account and submit application.</p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="selection-step-item">
                <div class="selection-step-icon-wrap">
                    <div class="selection-step-circle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4a4768" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                </div>
                <div class="selection-step-body">
                    <span class="selection-step-number">STEP 2</span>
                    <h4 class="selection-step-name">Under review</h4>
                    <p class="selection-step-desc">{{ $companyName }} screens every application directly on the portal.</p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="selection-step-item">
                <div class="selection-step-icon-wrap">
                    <div class="selection-step-circle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4a4768" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <polyline points="16 11 18 13 22 9"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="selection-step-body">
                    <span class="selection-step-number">STEP 3</span>
                    <h4 class="selection-step-name">Shortlisted</h4>
                    <p class="selection-step-desc">You are notified on your dashboard.</p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="selection-step-item">
                <div class="selection-step-icon-wrap">
                    <div class="selection-step-circle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4a4768" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="selection-step-body">
                    <span class="selection-step-number">STEP 4</span>
                    <h4 class="selection-step-name">Interview</h4>
                    <p class="selection-step-desc">A short conversation or take-home task, online where possible.</p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="selection-step-item">
                <div class="selection-step-icon-wrap">
                    <div class="selection-step-circle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4a4768" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                            <path d="M4 22h16"></path>
                            <path d="M10 14.66V17c0 .55-.45 1-1 1H8v4h8v-4h-1c-.55 0-1-.45-1-1v-2.34"></path>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="selection-step-body">
                    <span class="selection-step-number">STEP 5</span>
                    <h4 class="selection-step-name">Selected</h4>
                    <p class="selection-step-desc">Offer letter and joining details arrive in your mail.</p>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
/* Selection Process Component Styles */
.selection-process-card {
    background: #ffffff;
    border: 1px solid #e9ecf2;
    border-radius: 18px;
    padding: 34px 38px 38px 38px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
    margin-top: 30px;
    font-family: inherit;
}

.selection-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 34px;
}

.selection-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background-color: #e0f4f7;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.selection-title-group {
    display: flex;
    flex-direction: column;
}

.selection-badge-title {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.8px;
    text-transform: uppercase;
    color: #6d6a92;
    margin-bottom: 3px;
    line-height: 1;
}

.selection-main-heading {
    font-size: 23px;
    font-weight: 800;
    color: #141138;
    margin: 0;
    line-height: 1.25;
}

.selection-timeline-wrapper {
    position: relative;
    width: 100%;
}

.selection-timeline-track {
    position: absolute;
    top: 21px;
    left: 20px;
    right: 20px;
    height: 1.5px;
    background-color: #e4e7ed;
    z-index: 1;
}

.selection-steps-grid {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
}

.selection-step-item {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.selection-step-icon-wrap {
    position: relative;
    display: inline-flex;
    margin-bottom: 18px;
}

.selection-step-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background-color: #ffffff;
    border: 1.5px solid #d5d8e2;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
    transition: all 0.25s ease;
}

.selection-step-circle.active {
    background-color: #16123a;
    border-color: #16123a;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(22, 18, 58, 0.25);
}

.selection-step-body {
    width: 100%;
}

.selection-step-number {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #6e6b8f;
    margin-bottom: 6px;
    line-height: 1;
}

.selection-step-name {
    font-size: 16.5px;
    font-weight: 800;
    color: #151139;
    margin: 0 0 8px 0;
    line-height: 1.3;
}

.selection-step-desc {
    font-size: 13.5px;
    line-height: 1.55;
    color: #55536e;
    margin: 0;
    word-break: break-word;
}

/* Responsive Styles */
@media (max-width: 991px) {
    .selection-process-card {
        padding: 28px 24px 30px 24px;
    }

    .selection-steps-grid {
        gap: 14px;
    }

    .selection-step-name {
        font-size: 15px;
    }

    .selection-step-desc {
        font-size: 12.5px;
    }
}

@media (max-width: 767px) {
    .selection-timeline-track {
        top: 21px;
        bottom: 21px;
        left: 21px;
        right: auto;
        width: 1.5px;
        height: auto;
    }

    .selection-steps-grid {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .selection-step-item {
        flex-direction: row;
        align-items: flex-start;
        gap: 18px;
    }

    .selection-step-icon-wrap {
        margin-bottom: 0;
        flex-shrink: 0;
    }

    .selection-step-body {
        padding-top: 2px;
    }
}
</style>
