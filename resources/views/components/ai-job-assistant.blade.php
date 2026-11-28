<div id="ai-assistant-widget" style="position: fixed; bottom: 25px; right: 25px; z-index: 1050;">
    <button id="ai-toggle-btn" class="btn btn-primary rounded-pill shadow-lg px-4 py-2 d-flex align-items-center gap-2" style="background: linear-gradient(135deg, #2042e3 0%, #1532be 100%); border: none; font-weight: 600; font-size: 14px;">
        <i class="fas fa-magic"></i> AI Job Recommendations <span id="ai-badge" class="badge bg-light text-primary ms-1" style="display:none;">New</span>
    </button>
</div>

<!-- Modal -->
<div class="modal fade" id="aiAssistantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #2042e3 0%, #1532be 100%); padding: 18px 24px;">
                <div>
                    <h5 class="modal-title fw-bold mb-0">✨ AI Job Recommendations</h5>
                    <small class="text-white-50">Personalized matching based on your skills, education, experience & summary</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Profile Summary Strip -->
            <div id="ai-profile-strip" class="bg-white border-bottom px-4 py-3" style="display: none;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <span class="text-muted small fw-semibold">Matched using your profile:</span>
                        <div id="ai-profile-details" class="d-flex flex-wrap gap-2 mt-1"></div>
                    </div>
                    <div>
                        <a href="{{ route('employee.profile.edit') }}" class="btn btn-outline-secondary btn-sm" style="font-size: 12px;">
                            <i class="fas fa-edit me-1"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>

            <div class="modal-body bg-light p-4" id="ai-recommendations-container">
                <div class="text-center py-5" id="ai-loader">
                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"></div>
                    <h6 class="fw-bold mt-3 text-dark">Analyzing your career profile...</h6>
                    <p class="text-muted small mb-0">Evaluating your skills, education, experience, and profile summary with Gemini AI.</p>
                </div>
            </div>

            <div class="modal-footer bg-white justify-content-between px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="ai-refresh-btn" class="btn btn-outline-primary btn-sm px-3">
                        <i class="fas fa-sync-alt me-1"></i> Refresh Recommendations
                    </button>
                    <a href="{{ route('employee.recommendations.page') }}" class="btn btn-link btn-sm text-decoration-none">
                        View Full Page <i class="fas fa-external-link-alt ms-1"></i>
                    </a>
                </div>
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
    .ai-rec-card {
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .ai-rec-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
    }
    .ai-why-box {
        background-color: #eff6ff;
        border-left: 4px solid #3b82f6;
        border-radius: 6px;
        padding: 12px 14px;
    }
    .ai-improve-box {
        background-color: #fffbeb;
        border-left: 4px solid #f59e0b;
        border-radius: 6px;
        padding: 12px 14px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('ai-toggle-btn');
    const modalElement = document.getElementById('aiAssistantModal');
    const modal = new bootstrap.Modal(modalElement);
    const container = document.getElementById('ai-recommendations-container');
    const profileStrip = document.getElementById('ai-profile-strip');
    const profileDetails = document.getElementById('ai-profile-details');
    const badge = document.getElementById('ai-badge');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            modal.show();
            fetchRecommendations();
        });
    }

    const refreshBtn = document.getElementById('ai-refresh-btn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            fetchRecommendations(true);
        });
    }

    function fetchRecommendations(refresh = false) {
        if (refresh || !sessionStorage.getItem('ai_recs_fetched')) {
            container.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"></div>
                    <h6 class="fw-bold mt-3 text-dark">Analyzing your career profile...</h6>
                    <p class="text-muted small mb-0">Evaluating skills, education, experience, and summary with AI.</p>
                </div>`;
        }

        fetch('{{ route("employee.ai.recommendations") }}' + (refresh ? '?refresh=1' : ''), {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(async response => {
            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                throw new Error('Server returned an unexpected response. Please refresh and try again.');
            }

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Unable to fetch recommendations.');
            }
            return data;
        })
        .then(data => {
            if (!data.jobs || data.jobs.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-5">
                        <div class="mb-3 text-muted"><i class="fas fa-briefcase fa-3x"></i></div>
                        <h6 class="fw-bold">No Matching Approved Jobs Found</h6>
                        <p class="text-muted small">No vacancies currently match your profile. Keep your skills, qualification, and experience updated to discover new opportunities!</p>
                        <a href="{{ route('employee.profile.edit') }}" class="btn btn-primary btn-sm mt-2">Update Profile</a>
                    </div>`;
                return;
            }

            sessionStorage.setItem('ai_recs_fetched', 'true');
            if (badge) badge.style.display = 'inline-block';

            // Show candidate profile snapshot
            if (data.employee) {
                const emp = data.employee;
                let skillsText = Array.isArray(emp.skills) && emp.skills.length > 0 ? emp.skills.slice(0, 4).join(', ') : 'Not listed';
                profileDetails.innerHTML = `
                    <span class="badge bg-light text-dark border">🎓 ${escapeHtml(emp.highest_qualification)}${emp.specialization ? ' (' + escapeHtml(emp.specialization) + ')' : ''}</span>
                    <span class="badge bg-light text-dark border">⏳ ${emp.work_experience > 0 ? emp.work_experience + ' Yrs Exp' : 'Fresher'}</span>
                    <span class="badge bg-light text-dark border">🛠 ${escapeHtml(skillsText)}</span>
                `;
                profileStrip.style.display = 'block';
            }

            let html = '';
            data.jobs.forEach(job => {
                let matchedSkills = Array.isArray(job.matched_skills) ? job.matched_skills : [];
                let missingSkills = Array.isArray(job.missing_skills) ? job.missing_skills : [];

                let scoreClass = 'bg-primary';
                if (job.match_score >= 80) scoreClass = 'bg-success';
                else if (job.match_score >= 60) scoreClass = 'bg-info text-dark';
                else scoreClass = 'bg-warning text-dark';

                let matchedHtml = matchedSkills.length > 0
                    ? matchedSkills.map(s => `<span class="badge bg-success-subtle text-success border border-success me-1 mb-1" style="font-size: 11px;">✓ ${escapeHtml(s)}</span>`).join('')
                    : '<span class="text-muted small">None listed</span>';

                let missingHtml = missingSkills.length > 0
                    ? missingSkills.map(s => `<span class="badge bg-warning-subtle text-dark border border-warning me-1 mb-1" style="font-size: 11px;">+ ${escapeHtml(s)}</span>`).join('')
                    : '<span class="text-success small fw-semibold">All required skills met!</span>';

                html += `
                    <div class="card mb-4 shadow-sm border-0 ai-rec-card">
                        <div class="card-body p-4">
                            <!-- Job Header -->
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                <div>
                                    <h5 class="fw-bold mb-1">
                                        <a href="${job.url || '#'}" class="text-dark text-decoration-none hover-primary">
                                            ${escapeHtml(job.title)}
                                        </a>
                                    </h5>
                                    <div class="text-muted small">
                                        <span class="fw-semibold text-primary"><i class="fas fa-building me-1"></i>${escapeHtml(job.employer_name)}</span>
                                        <span class="mx-2">•</span>
                                        <span><i class="fas fa-map-marker-alt me-1"></i>${escapeHtml(job.location)}</span>
                                        <span class="mx-2">•</span>
                                        <span class="badge bg-secondary-subtle text-secondary">${escapeHtml(job.employment_type || 'Full Time')}</span>
                                        <span class="mx-2">•</span>
                                        <span class="fw-semibold text-dark">${escapeHtml(job.salary_formatted || 'Competitive')}</span>
                                    </div>
                                </div>
                                <div>
                                    <span class="badge ${scoreClass} rounded-pill px-3 py-2 fw-bold" style="font-size: 13px;">
                                        ${job.match_score}% Match • ${escapeHtml(job.match_level || 'Good Fit')}
                                    </span>
                                </div>
                            </div>

                            <hr class="my-3 text-muted opacity-25">

                            <!-- Why Recommended Section -->
                            <div class="ai-why-box mb-3">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <i class="fas fa-check-circle text-primary"></i>
                                    <strong class="text-primary small" style="letter-spacing: 0.3px;">WHY THIS JOB WAS RECOMMENDED FOR YOU</strong>
                                </div>
                                <p class="small text-dark mb-0" style="line-height: 1.55;">
                                    ${escapeHtml(job.why_recommended)}
                                </p>
                            </div>

                            <!-- What to Improve Section -->
                            <div class="ai-improve-box mb-3">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <i class="fas fa-lightbulb text-warning"></i>
                                    <strong class="text-dark small" style="letter-spacing: 0.3px;">WHAT YOU NEED TO IMPROVE TO LAND THIS ROLE</strong>
                                </div>
                                <p class="small text-dark mb-0" style="line-height: 1.55;">
                                    ${escapeHtml(job.what_to_improve)}
                                </p>
                            </div>

                            <!-- Skills Breakdown -->
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <div class="p-2 border rounded bg-white">
                                        <span class="text-muted small d-block fw-semibold mb-1">Matching Skills:</span>
                                        <div>${matchedHtml}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 border rounded bg-white">
                                        <span class="text-muted small d-block fw-semibold mb-1">Skills to Learn / Improve:</span>
                                        <div>${missingHtml}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action -->
                            <div class="d-flex justify-content-between align-items-center pt-2">
                                <small class="text-muted">Deadline: ${escapeHtml(job.last_apply_date || 'Ongoing')}</small>
                                <a href="${job.url || '#'}" class="btn btn-primary btn-sm px-4 fw-semibold" style="border-radius: 8px;">
                                    View Job Details & Apply <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        })
        .catch(err => {
            container.innerHTML = `<div class="alert alert-danger mb-0">${escapeHtml(err.message || 'An error occurred while fetching recommendations.')}</div>`;
        });
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }
});
</script>
