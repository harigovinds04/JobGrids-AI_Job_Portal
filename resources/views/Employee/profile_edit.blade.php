@extends('layouts.EmployeeMaster')

@section('content')
<div class="profile-page" style="padding-top: 3px;">
    <div class="profile-page pt-5 mt-4">
        <div class="profile-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3>Edit Profile</h3>
                        <p>Keep your personal and professional information up to date.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container py-4 py-lg-5">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="lni lni-checkmark-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Warning Message --}}
            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="lni lni-warning me-2"></i>
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="lni lni-close me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Profile Completeness Status Banner --}}
            @if (!$employee->isProfileComplete())
                <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 p-4" role="alert">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px; font-size: 1.3rem; flex-shrink: 0;">
                            <i class="lni lni-warning"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-1 text-dark">Profile Completion Required</h5>
                            <p class="mb-2 text-muted small">
                                You must completely update your profile before submitting job applications. Please fill in the remaining required fields below:
                            </p>
                            <div class="d-flex flex-wrap gap-2 pt-1">
                                @foreach ($employee->missingProfileFields() as $field)
                                    <span class="badge bg-white text-danger border border-danger-subtle px-3 py-2 fw-semibold rounded-pill">
                                        <i class="lni lni-close text-danger me-1"></i> {{ $field }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 p-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px; font-size: 1.2rem; flex-shrink: 0;">
                        <i class="lni lni-checkmark"></i>
                    </div>
                    <div>
                        <strong class="d-block text-success">Profile 100% Complete</strong>
                        <small class="text-muted">Your profile is up to date and eligible to apply for any active job listing.</small>
                    </div>
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <div class="fw-semibold mb-2">
                        <i class="lni lni-warning me-2"></i>
                        Please correct the following errors:
                    </div>
                    <ul class="mb-0 ps-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- AI Subscription Status Card --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                @if ($employee->isPremium && $employee->activeSubscription)
                    <div class="p-4 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center shadow-sm" style="width: 52px; height: 52px; font-size: 1.5rem;">
                                    <i class="lni lni-crown"></i>
                                </div>
                                <div>
                                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-1">
                                        ACTIVE PRO SUBSCRIBER
                                    </span>
                                    <h5 class="fw-bold mb-1 text-white">AI Career Pro Membership</h5>
                                    <p class="mb-0 text-white-50 small">
                                        Valid until <strong class="text-white">{{ $employee->activeSubscription->expires_at->format('d M Y, h:i A') }}</strong>
                                        ({{ $employee->activeSubscription->expires_at->diffForHumans() }})
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('employee.recommendations.page') }}" class="btn btn-warning px-4 py-2 rounded-pill fw-bold text-dark shadow-sm">
                                    <i class="lni lni-rocket me-1"></i> AI Matches & Roadmap
                                </a>
                                <a href="{{ route('employee.subscription.index') }}" class="btn btn-outline-light px-3 py-2 rounded-pill fw-bold">
                                    Billing
                                </a>
                            </div>
                        </div>
                        <div class="row g-2 mt-3 pt-3 border-top border-secondary text-white-50 small">
                            <div class="col-md-4">
                                <i class="lni lni-wallet text-warning me-1"></i> Transaction ID: <span class="text-white"><code>{{ $employee->activeSubscription->payment_id }}</code></span>
                            </div>
                            <div class="col-md-4">
                                <i class="lni lni-credit-cards text-warning me-1"></i> Method: <span class="text-white">{{ $employee->activeSubscription->payment_method }}</span>
                            </div>
                            <div class="col-md-4">
                                <i class="lni lni-tag text-warning me-1"></i> Amount: <span class="text-white">₹{{ number_format($employee->activeSubscription->amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="p-4 bg-white border rounded-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-light text-primary d-flex align-items-center justify-content-center shadow-sm" style="width: 52px; height: 52px; font-size: 1.5rem;">
                                <i class="lni lni-star-filled"></i>
                            </div>
                            <div>
                                <span class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill fw-bold mb-1">
                                    STANDARD FREE PLAN
                                </span>
                                <h5 class="fw-bold mb-1 text-dark">Accelerate Your Job Hunt with AI Career Pro</h5>
                                <p class="mb-0 text-muted small">
                                    Unlock 10+ deep job matches, candidate improvement suggestions, skill gap analyses, and 90-day execution roadmaps for ₹399/mo.
                                </p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('employee.subscription.index') }}" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm" style="background: #2563eb;">
                                <i class="lni lni-crown me-1"></i> Upgrade to Pro
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Profile Form --}}
            <form action="{{ route('employee.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Basic Information --}}
                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-user"></i>
                        </div>
                        <div>
                            <h5>Basic Information</h5>
                            <small>Your basic contact information</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            {{-- Full Name --}}
                            <div class="col-md-6">
                                <label for="full_name" class="form-label">
                                    Full Name
                                    <span class="required">*</span>
                                </label>
                                <input type="text"
                                       id="full_name"
                                       name="full_name"
                                       class="form-control"
                                       value="{{ old('full_name', $employee->full_name) }}"
                                       placeholder="Enter your full name"
                                       required>
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label for="email" class="form-label">
                                    Email Address
                                </label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email', $employee->email) }}"
                                       readonly
                                       required>
                            </div>

                            {{-- Phone --}}
                            <div class="col-md-6">
                                <label for="phone" class="form-label">
                                    Phone Number
                                    <span class="required">*</span>
                                </label>
                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone', $employee->phone) }}"
                                       placeholder="Enter your phone number"
                                       required>
                            </div>

                            
                            {{-- Address --}}
                            <div class="col-12">
                                <label for="address" class="form-label">
                                    Address
                                <span class="required">*</span>
                                </label>
                                <textarea id="address"
                                          name="address"
                                          class="form-control"
                                          rows="3"
                                          required
                                          placeholder="Enter your full address">{{ old('address', $employee->address) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Professional Information --}}
                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-briefcase"></i>
                        </div>
                        <div>
                            <h5>Professional Information</h5>
                            <small>Show employers your experience and skills</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            {{-- Job Title --}}
                            <div class="col-md-6">
                                <label for="title" class="form-label">
                                    Previous Job Title (If any)
                                </label>
                                <input type="text"
                                       id="title"
                                       name="title"
                                       class="form-control {{ old('work_experience', $employee->work_experience) }}"
                                       value="{{ old('title', $employee->title) }}"
                                       placeholder="e.g. Software Developer">
                            </div>

                            {{-- Work Experience --}}
                            <div class="col-md-6">
                                <label for="work_experience" class="form-label">
                                    Work Experience (Years)
                                </label>
                                <input type="number"
                                       id="work_experience"
                                       name="work_experience"
                                       class="form-control"
                                       min="0"
                                       value="{{ old('work_experience', $employee->work_experience) }}"
                                       placeholder="e.g. 2">
                            </div>

                            {{-- Qualification --}}
                            <div class="col-md-6">
                                <label for="highest_qualification" class="form-label">
                                    Highest Qualification
                                <span class="required">*</span>
                                </label>
                                <input type="text"
                                       id="highest_qualification"
                                       name="highest_qualification"
                                       class="form-control" required
                                       value="{{ old('highest_qualification', $employee->highest_qualification) }}"
                                       placeholder="e.g. BCA, B.Tech, MCA">
                            </div>

                            {{-- Specialization --}}
                            <div class="col-md-6">
                                <label for="specialization" class="form-label">
                                    Specialization
                                <span class="required">*</span>
                                </label>
                                <input type="text"
                                       id="specialization"
                                       name="specialization"
                                       class="form-control" required
                                       value="{{ old('specialization', $employee->specialization) }}"
                                       placeholder="e.g. Computer Science">
                            </div>

                            {{-- Professional Summary --}}
                            <div class="col-12">
                                <label for="details" class="form-label">
                                    Professional Summary
                                <span class="required">*</span>
                                </label>
                                <textarea id="details"
                                          name="details"
                                          class="form-control" required
                                          rows="4"
                                          placeholder="Briefly describe your experience, strengths and career goals...">{{ old('details', $employee->details) }}</textarea>
                            </div>

                            {{-- Skills --}}
                            <div class="col-12">
                                <label for="skills" class="form-label">
                                    Skills
                                <span class="required">*</span>
                                </label>
                                <input type="text"
                                id="skills"
                                name="skills"
                                class="form-control"
                                required
                                value="{{ old('skills', implode(', ', $employee->skills ?? [])) }}"
                                placeholder="e.g. PHP, Laravel, MySQL, JavaScript">
                                <div class="form-text">
                                    Separate multiple skills with commas.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                

                {{-- Documents --}}
                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-folder"></i>
                        </div>
                        <div>
                            <h5>Documents</h5>
                            <small>Upload your profile image and resume</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            {{-- Profile Image --}}
                            <div class="col-md-6">
                                <label for="profile_image" class="form-label">
                                    Profile Image
                                <span class="required">*</span>
                                </label>
                                <input type="file"
                                       id="profile_image"
                                       name="profile_image"
                                       class="form-control" 
                                       accept="image/jpeg,image/png,image/jpg">
                                <div class="form-text">
                                    Accepted formats: JPG, JPEG, PNG.
                                </div>

                                @if ($employee->profile_image)
                                    <div class="uploaded-file mt-3">
                                        <img src="{{ asset('storage/' . $employee->profile_image) }}"
                                             alt="Profile Image"
                                             class="profile-preview">
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold small">
                                                Current profile image
                                            </div>
                                            <a href="{{ asset('storage/' . $employee->profile_image) }}"
                                               target="_blank"
                                               class="small text-decoration-none">
                                                View image
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Resume --}}
                            <div class="col-md-6">
                                <label for="resume" class="form-label">
                                    Resume / CV
                                <span class="required">*</span>
                                </label>
                                <input type="file"
                                       id="resume"
                                       name="resume"
                                       class="form-control" 
                                       accept=".pdf,.doc,.docx">
                                <div class="form-text">
                                    Accepted formats: PDF, DOC, DOCX.
                                </div>

                                @if ($employee->resume)
                                    <div class="uploaded-file mt-3">
                                        <div class="file-icon bg-opacity-10 text-danger">
                                            <i class="lni lni-empty-file"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold small">
                                                Current resume
                                            </div>
                                            <a href="{{ asset('storage/' . $employee->resume) }}"
                                               target="_blank"
                                               class="small text-decoration-none">
                                                View
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Form Actions --}}
                <div class="form-actions">
                    <a href="{{ route('employee.profile') }}" class="btn btn-light border">
                        <i class="lni lni-close me-1"></i>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="lni lni-save me-1"></i>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection