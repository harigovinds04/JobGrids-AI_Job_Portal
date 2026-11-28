@extends('layouts.EmployeeMaster')

@section('content')
<section class="breadcrumb-area">
    <div class="container">
        <div class="breadcrumb-content">
            <h2>Browse Jobs</h2>
            <div class="breadcrumb-divider"></div>
            <p>Explore a wide range of job opportunities tailored to your skills and interests.</p>
            <div class="breadcrumb-links">
                <a href="{{ route('employee.profile') }}">Home</a>
                <span>|</span>
                <a href="{{ route('Employee.browse_job') }}">Browse Jobs</a>
            </div>
        </div>
    </div>
</section>

<section class="browse-jobs-area">
    <div class="container">
        <div class="search-filter-box">
            <form id="jobSearchForm" class="row align-items-center" onsubmit="event.preventDefault();">
                <div class="col-lg-4 col-md-4 col-12 mb-3 mb-lg-0">
                    <div class="search-input-wrapper">
                        <i class="lni lni-search-alt"></i>
                        <input type="text"
                               id="keywordInput"
                               class="form-control has-icon"
                               placeholder="Job Title, Keywords, or Company...">
                    </div>
                </div>

                <div class="col-lg-3 col-md-3 col-12 mb-3 mb-lg-0">
                    <div class="search-input-wrapper">
                        <i class="lni lni-map-marker"></i>
                        <input type="text"
                               id="locationInput"
                               class="form-control has-icon"
                               placeholder="City, State, or Zip...">
                    </div>
                </div>

                <div class="col-lg-3 col-md-3 col-12 mb-3 mb-lg-0">
                    <div class="search-input-wrapper">
                        <i class="lni lni-briefcase"></i>
                        <select id="typeInput" class="form-control has-icon">
                            <option value="">All Job Types</option>
                            <option value="full time">Full Time</option>
                            <option value="part time">Part Time</option>
                            <option value="internship">Internship</option>
                        </select>
                    </div>
                </div>

                <div class="col-lg-2 col-md-2 col-12 ">
                    <div class="search-input-wrapper">
                        <i class="lni lni-layers"></i>
                        <select id="categoryInput"
                                class="form-control has-icon text-center"
                                style="text-align-last: center;">
                            <option value="" selected disabled hidden>Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ strtolower($category->category_name) }}"
                                        style="text-align: center;">
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <div class="row" id="jobListings">
            @forelse ($jobs as $job)
                <div class="col-lg-6 col-md-6 col-12 job-item" data-category="{{ strtolower($job->subcategory->category->category_name ?? '') }}">
                    <div class="job-card">
                        <div class="job-card-header">
                            <div class="job-title-sec">
                                <div class="job-logo">
                                    <img src="{{ $job->employer->logo ? asset('storage/' . $job->employer->logo) : asset('assets/images/jobs/default-logo.png') }}"
                                         alt="{{ $job->employer->company_name ?? 'Company' }}">
                                </div>
                                <h3 class="job-title">{{ $job->job_title }}</h3>
                            </div>
                            <div class="job-actions">
                                <a href="{{ route('employee.jobs.details', $job->id) }}" class="btn-outline">Details</a>
                                <p class="btn-solid job-type-badge">{{ $job->employment_type }}</p>
                            </div>
                        </div>

                        <p class="job-desc">
                            {{ \Illuminate\Support\Str::limit($job->job_description, 200) }}
                        </p>

                        <div class="job-tags">
                            <span class="job-tag company-name">
                                <i class="lni lni-domain"></i>
                                {{ $job->employer->website }}
                            </span>
                            <span class="job-tag">
                                <i class="lni lni-wallet"></i>
                                {{ $job->formatted_salary }}
                            </span>
                            <span class="job-tag job-location">
                                <i class="lni lni-map-marker"></i>
                                {{ $job->location->name }}
                            </span>
                            <span class="job-tag job-category">
                                <i class="lni lni-layers"></i>
                                {{ $job->subcategory->category->category_name ?? 'Uncategorized' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center w-100 mb-4">
                    <p>No jobs are currently published.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Grab all the input elements
        const keywordInput = document.getElementById('keywordInput');
        const locationInput = document.getElementById('locationInput');
        const typeInput = document.getElementById('typeInput');
        const categoryInput = document.getElementById('categoryInput');
        
        // 2. Grab all job items
        const jobItems = document.querySelectorAll('.job-item');
        
        // 3. Optional: A "No Results" message element (create one in HTML if you don't have it)
        const noResultsMsg = document.getElementById('noResultsMsg');

        function filterJobs() {
            const keywordTerm = keywordInput.value.toLowerCase().trim();
            const locationTerm = locationInput.value.toLowerCase().trim();
            const typeTerm = typeInput.value.toLowerCase().trim();
            const categoryTerm = categoryInput.value.toLowerCase().trim();

            let visibleCount = 0;

            jobItems.forEach(item => {
                const title = item.querySelector('.job-title') ? item.querySelector('.job-title').textContent.toLowerCase() : '';
                const desc = item.querySelector('.job-desc') ? item.querySelector('.job-desc').textContent.toLowerCase() : '';
                const company = item.querySelector('.company-name') ? item.querySelector('.company-name').textContent.toLowerCase() : '';
                const location = item.querySelector('.job-location') ? item.querySelector('.job-location').textContent.toLowerCase() : '';
                const jobType = item.querySelector('.job-type-badge') ? item.querySelector('.job-type-badge').textContent.toLowerCase() : '';
                
                // Get the category from the data attribute we added
                const jobCategory = item.getAttribute('data-category') || '';

                const matchesKeyword = keywordTerm === '' ||
                    title.includes(keywordTerm) ||
                    desc.includes(keywordTerm) ||
                    company.includes(keywordTerm);

                const matchesLocation = locationTerm === '' || location.includes(locationTerm);
                const matchesType = typeTerm === '' || jobType.includes(typeTerm);
                
                // Exact match for category selection
                const matchesCategory = categoryTerm === '' || jobCategory === categoryTerm;

                if (matchesKeyword && matchesLocation && matchesType && matchesCategory) {
                    item.style.display = 'block'; // Show the item
                    visibleCount++;
                } else {
                    item.style.display = 'none'; // Hide the item
                }
            });

            // Handle the "No Results" message
            if (noResultsMsg) {
                if (visibleCount === 0) {
                    noResultsMsg.style.display = 'block';
                } else {
                    noResultsMsg.style.display = 'none';
                }
            }
        }

        // 4. Attach event listeners to trigger the filter on change/input
        keywordInput.addEventListener('input', filterJobs);
        locationInput.addEventListener('input', filterJobs);
        typeInput.addEventListener('change', filterJobs);
        categoryInput.addEventListener('change', filterJobs);
    });
</script>
@endsection