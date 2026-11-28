@extends('layouts.EmployerMaster')

@section('content')
<div class="profile-page" style="padding-top: 3px;">
    <div class="profile-page pt-5 mt-4">
        <div class="profile-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3>Edit Employer Profile</h3>
                        <p>Keep your company and contact information up to date.</p>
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

            {{-- Profile Completeness Status Banner --}}
            @if (!$employer->isProfileComplete())
                <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 p-4" role="alert">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px; font-size: 1.3rem; flex-shrink: 0;">
                            <i class="lni lni-warning"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-1 text-dark">Company Profile Completion Required to Post Jobs</h5>
                            <p class="mb-2 text-muted small">
                                Employers must completely update their profile before posting new jobs. Please fill in the remaining required fields below:
                            </p>
                            <div class="d-flex flex-wrap gap-2 pt-1">
                                @foreach ($employer->missingProfileFields() as $field)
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
                        <strong class="d-block text-success">Company Profile 100% Complete</strong>
                        <small class="text-muted">Your company profile is completely filled out and eligible to create new job listings.</small>
                    </div>
                </div>
            @endif

            <form action="{{ route('employer.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-apartment"></i>
                        </div>
                        <div>
                            <h5>Company Information</h5>
                            <small>Your company and contact information</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="company_name" class="form-label">
                                    Company Name
                                    <span class="required">*</span>
                                </label>
                                <input type="text"
                                       id="company_name"
                                       name="company_name"
                                       class="form-control"
                                       value="{{ old('company_name', $employer->company_name) }}"
                                       placeholder="Enter company name"
                                       readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="employer_name" class="form-label">
                                    Employer / Contact Person Name
                                    <span class="required">*</span>
                                </label>
                                <input type="text"
                                       id="employer_name"
                                       name="employer_name"
                                       class="form-control"
                                       value="{{ old('employer_name', $employer->employer_name) }}"
                                       placeholder="Enter employer name"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">
                                    Email Address
                                </label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email', $employer->email) }}"
                                       readonly
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">
                                    Phone Number
                                    <span class="required">*</span>
                                </label>
                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone', $employer->phone) }}"
                                       placeholder="Enter phone number"
                                       required>
                            </div>

                            <div class="col-12">
                                <label for="address" class="form-label">
                                    Company Address
                                    <span class="required">*</span>
                                </label>
                                <textarea id="address"
                                          name="address"
                                          class="form-control"
                                          rows="3"
                                          required
                                          placeholder="Enter complete company address">{{ old('address', $employer->address) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-briefcase"></i>
                        </div>
                        <div>
                            <h5>Company Details</h5>
                            <small>Tell employees about your organization</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            <div class="col-12">
                                <label for="description" class="form-label">
                                    Company Description
                                    <span class="required">*</span>
                                </label>
                                <textarea id="description"
                                          name="description"
                                          class="form-control"
                                          rows="6"
                                          required
                                          placeholder="Describe your company, services, work environment and other relevant information...">{{ old('description', $employer->description) }}</textarea>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="website" class="form-label">
                                    Company Website
                                </label>
                                <input type="text"
                                       id="website"
                                       name="website"
                                       class="form-control"
                                       value="{{ old('website', $employer->website) }}"
                                       placeholder="www.example.com">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-folder"></i>
                        </div>
                        <div>
                            <h5>Company Documents & Branding</h5>
                            <small>Update your company logo and view identification proof</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="logo" class="form-label">
                                    Company Logo
                                    @if (!$employer->logo)
                                        <span class="required">*</span>
                                    @endif
                                </label>
                                <input type="file"
                                       id="logo"
                                       name="logo"
                                       class="form-control"
                                       accept="image/jpeg,image/png,image/jpg"
                                       {{ !$employer->logo ? 'required' : '' }}>
                                <div class="form-text">
                                    Accepted formats: JPG, JPEG, PNG.
                                </div>

                                @if ($employer->logo)
                                    <div class="uploaded-file mt-3">
                                        <img src="{{ asset('storage/' . $employer->logo) }}"
                                             alt="Company Logo"
                                             class="profile-preview">
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold small">
                                                Current company logo
                                            </div>
                                            <a href="{{ asset('storage/' . $employer->logo) }}"
                                               target="_blank"
                                               class="small text-decoration-none">
                                                View logo
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    ID Proof
                                </label>
                                @if ($employer->id_proof)
                                    <div class="uploaded-file mt-1">
                                        <div class="file-icon bg-opacity-10 text-danger">
                                            <i class="lni lni-empty-file"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold small">
                                                Submitted ID Proof
                                            </div>
                                            <a href="{{ asset('storage/' . $employer->id_proof) }}"
                                               target="_blank"
                                               class="small text-decoration-none">
                                                View ID proof
                                            </a>
                                        </div>
                                    </div>
                                    <div class="form-text text-muted mt-2">
                                        <i class="lni lni-lock"></i> Submitted during registration and cannot be modified.
                                    </div>
                                @else
                                    <div class="text-muted small mt-2">
                                        No ID proof on file.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions d-flex justify-content-start gap-2">
                    <a href="{{ route('employer.profile') }}" class="btn btn-light border">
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
