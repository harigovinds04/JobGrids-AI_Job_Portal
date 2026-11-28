@extends('layouts.EmployerMaster')

@section('content')
<div class="profile-page" style="padding-top: 3px;">
    <div class="profile-page pt-5 mt-4">
        
        {{-- Header Section --}}
        <div class="profile-header">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3>Post a New Job</h3>
                        <p>Fill out the details below to publish a new job opening.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container py-4 py-lg-5">
            {{-- Global Alerts matching profile edit style --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="lni lni-checkmark-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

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

            <form action="{{ route('Employer.storeJob') }}" method="POST">
                @csrf

                {{-- Section 1: Job Overview --}}
                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-briefcase"></i>
                        </div>
                        <div>
                            <h5>Job Overview</h5>
                            <small>Basic details and description of the position</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            <div class="col-12">
                                <label for="job_title" class="form-label">
                                    Job Title <span class="required">*</span>
                                </label>
                                <input type="text" name="job_title" id="job_title" class="form-control @error('job_title') is-invalid @enderror" value="{{ old('job_title') }}" placeholder="e.g. Senior Laravel Developer" required>
                                @error('job_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="category_id" class="form-label">
                                    Job Category <span class="required">*</span>
                                </label>
                                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                    <option value="" selected disabled>Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->category_id }}" @selected(old('category_id') == $category->category_id)>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="subcategory_id" class="form-label">
                                   Job Subcategory <span class="required">*</span>
                                </label>
                                <select name="subcategory_id" id="subcategory_id" class="form-select @error('subcategory_id') is-invalid @enderror" required>
                                    <option value="" selected disabled>Select Subcategory</option>
                                    @foreach ($subcategories as $subcategory)
                                        <option value="{{ $subcategory->subcategory_id }}" data-category="{{ $subcategory->category_id }}" @selected(old('subcategory_id') == $subcategory->subcategory_id)>
                                            {{ $subcategory->subcategory_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('subcategory_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="district_id" class="form-label">
                                    District <span class="required">*</span>
                                </label>
                                <select name="district_id" id="district_id" class="form-select @error('district_id') is-invalid @enderror" required>
                                    <option value="" selected disabled>Select District</option>
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}" @selected(old('district_id') == $district->id)>
                                            {{ $district->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('district_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="location_id" class="form-label">
                                    Location / Area <span class="required">*</span>
                                </label>
                                <select name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror" required>
                                    <option value="" selected disabled>Select District first</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}" data-district="{{ $location->district_id }}" @selected(old('location_id') == $location->id)>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="employment_type" class="form-label">
                                    Employment Type <span class="required">*</span>
                                </label>
                                <select name="employment_type" id="employment_type" class="form-select @error('employment_type') is-invalid @enderror" required>
                                    <option value="" selected disabled>Select Type</option>
                                    <option value="Full Time" @selected(old('employment_type') == 'Full Time')>Full Time</option>
                                    <option value="Part Time" @selected(old('employment_type') == 'Part Time')>Part Time</option>
                                    <option value="Internship" @selected(old('employment_type') == 'Internship')>Internship</option>
                                    
                                </select>
                                @error('employment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="job_description" class="form-label">
                                    Job Description <span class="required">*</span>
                                </label>
                                <textarea name="job_description" id="job_description" rows="6" class="form-control @error('job_description') is-invalid @enderror" placeholder="Outline the daily responsibilities, role expectations, and company culture..." required>{{ old('job_description') }}</textarea>
                                @error('job_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 2: Requirements --}}
                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-graduation"></i>
                        </div>
                        <div>
                            <h5>Candidate Requirements</h5>
                            <small>Experience, qualifications, and skills needed</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="experience_required" class="form-label">
                                    Experience Required <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" name="experience_required" id="experience_required" min="0" class="form-control @error('experience_required') is-invalid @enderror" value="{{ old('experience_required') }}" placeholder="e.g. 0 for freshers or 2" required>
                                    <span class="input-group-text bg-light">Years</span>
                                </div>
                                <div class="form-text">Enter 0 for freshers.</div>
                                @error('experience_required')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="qualification" class="form-label">
                                    Minimum Qualification <span class="required">*</span>
                                </label>
                                <input type="text" name="qualification" id="qualification" class="form-control @error('qualification') is-invalid @enderror" value="{{ old('qualification') }}" placeholder="e.g. Bachelor's in Computer Science" required>
                                @error('qualification')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="skills" class="form-label">
                                    Required Skills <span class="required">*</span>
                                </label>
                                <textarea name="skills" id="skills" rows="3" class="form-control @error('skills') is-invalid @enderror" placeholder="e.g. PHP, Laravel, MySQL, JavaScript, API Integration" required>{{ is_array(old('skills')) ? implode(', ', old('skills')) : old('skills') }}</textarea>
                                <div class="form-text">Separate multiple skills with commas.</div>
                                @error('skills')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 3: Compensation & Timeline --}}
                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-coin"></i>
                        </div>
                        <div>
                            <h5>Compensation & Timeline</h5>
                            <small>Salary details and application deadlines</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">
                                    Salary Range (LPA) <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">₹</span>
                                    <input type="number" step="0.01" min="0" max="999.99" name="salary" id="salary" class="form-control @error('salary') is-invalid @enderror" value="{{ old('salary') }}" placeholder="Min (e.g. 3.5)" required>
                                    <span class="input-group-text bg-light">to</span>
                                    <input type="number" step="0.01" min="0" max="999.99" name="max_salary" id="max_salary" class="form-control @error('max_salary') is-invalid @enderror" value="{{ old('max_salary') }}" placeholder="Max (e.g. 4.5)">
                                    <span class="input-group-text bg-light">LPA</span>
                                </div>
                                <div class="form-text text-muted">Example: 3.5 to 4.5 LPA (will display as <strong>3.5 - 4.5 LPA</strong>)</div>
                                @error('salary')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @error('max_salary')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="no_of_vacancies" class="form-label">
                                    Total Vacancies <span class="required">*</span>
                                </label>
                                <input type="number" name="no_of_vacancies" id="no_of_vacancies" min="1" class="form-control @error('no_of_vacancies') is-invalid @enderror" value="{{ old('no_of_vacancies') }}" placeholder="e.g. 3" required>
                                @error('no_of_vacancies')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="last_apply_date" class="form-label">
                                    Application Deadline <span class="required">*</span>
                                </label>
                                <input type="date" name="last_apply_date" id="last_apply_date" class="form-control @error('last_apply_date') is-invalid @enderror" value="{{ old('last_apply_date') }}" min="{{ date('Y-m-d') }}" required>
                                @error('last_apply_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Actions matching profile edit style --}}
                <div class="form-actions d-flex justify-content-start gap-2">
                    <a href="{{ route ('employer.profile') }}" class="btn btn-light border">
                        <i class="lni lni-close me-1"></i>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="lni lni-checkmark-circle me-1"></i>
                        Publish Job
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ==========================================
    // 1. District -> Location Cascading Filter
    // ==========================================
    const districtSelect = document.getElementById('district_id');
    const locationSelect = document.getElementById('location_id');
    const allLocationOptions = Array.from(locationSelect.querySelectorAll('option[data-district]'));
    const initialLocationVal = "{{ old('location_id') }}";

    function filterLocations(selectedDistrictId, preserveInitial = false) {
        const targetVal = preserveInitial ? initialLocationVal : locationSelect.value;
        locationSelect.innerHTML = '';

        if (!selectedDistrictId) {
            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = 'Select District first';
            defaultOpt.disabled = true;
            defaultOpt.selected = true;
            locationSelect.appendChild(defaultOpt);
            locationSelect.disabled = true;
            return;
        }

        locationSelect.disabled = false;
        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = 'Select Location';
        defaultOpt.disabled = true;
        defaultOpt.selected = true;
        locationSelect.appendChild(defaultOpt);

        const matchingOptions = allLocationOptions.filter(opt => opt.getAttribute('data-district') === String(selectedDistrictId));

        if (matchingOptions.length === 0) {
            defaultOpt.textContent = 'No locations found for this district';
        } else {
            matchingOptions.forEach(opt => {
                const clone = opt.cloneNode(true);
                if (targetVal && clone.value === String(targetVal)) {
                    clone.selected = true;
                    defaultOpt.selected = false;
                }
                locationSelect.appendChild(clone);
            });
        }
    }

    if (districtSelect) {
        districtSelect.addEventListener('change', function () {
            filterLocations(this.value, false);
        });

        if (districtSelect.value) {
            filterLocations(districtSelect.value, true);
        } else {
            filterLocations('', false);
        }
    }

    // ==========================================
    // 2. Category -> Subcategory Cascading Filter
    // ==========================================
    const categorySelect = document.getElementById('category_id');
    const subcategorySelect = document.getElementById('subcategory_id');
    const allSubcategoryOptions = Array.from(subcategorySelect.querySelectorAll('option[data-category]'));
    const initialSubcategoryVal = "{{ old('subcategory_id') }}";

    function filterSubcategories(selectedCategoryId, preserveInitial = false) {
        const targetVal = preserveInitial ? initialSubcategoryVal : subcategorySelect.value;
        subcategorySelect.innerHTML = '';

        if (!selectedCategoryId) {
            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = 'Select Category first';
            defaultOpt.disabled = true;
            defaultOpt.selected = true;
            subcategorySelect.appendChild(defaultOpt);
            subcategorySelect.disabled = true;
            return;
        }

        subcategorySelect.disabled = false;
        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = 'Select Subcategory';
        defaultOpt.disabled = true;
        defaultOpt.selected = true;
        subcategorySelect.appendChild(defaultOpt);

        const matchingOptions = allSubcategoryOptions.filter(opt => opt.getAttribute('data-category') === String(selectedCategoryId));

        if (matchingOptions.length === 0) {
            defaultOpt.textContent = 'No subcategories found for this category';
        } else {
            matchingOptions.forEach(opt => {
                const clone = opt.cloneNode(true);
                if (targetVal && clone.value === String(targetVal)) {
                    clone.selected = true;
                    defaultOpt.selected = false;
                }
                subcategorySelect.appendChild(clone);
            });
        }
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', function () {
            filterSubcategories(this.value, false);
        });

        if (categorySelect.value) {
            filterSubcategories(categorySelect.value, true);
        } else {
            filterSubcategories('', false);
        }
    }
});
</script>
@endsection