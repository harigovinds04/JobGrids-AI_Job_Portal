@extends('layouts.EmployeeMaster')
@section('content')

        <main>
        @php
            $currentCandidate = Auth::guard('employee')->user()?->employee ?? (Auth::user()?->role === 'employee' ? Auth::user()->employee : null);
        @endphp

        @if($currentCandidate && !$currentCandidate->isProfileComplete())
            <div class="container pt-4">
                <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 mb-0" role="alert">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center shadow-sm" style="width: 44px; height: 44px; font-size: 1.3rem; flex-shrink: 0;">
                                <i class="lni lni-warning"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-dark">Profile Completion Required to Apply</h5>
                                <p class="mb-0 text-muted small">
                                    Please complete your profile details (resume, skills, qualification, address) to be able to apply for job openings.
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('employee.profile.edit') }}" class="btn btn-warning px-4 py-2 rounded-pill fw-bold text-dark shadow-sm">
                            <i class="lni lni-pencil-alt me-1"></i> Complete Profile Now
                        </a>
                    </div>
                </div>
            </div>
        @endif
        <!-- Hero Area -->
        <section class="hero-area">
            <div class="hero-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 co-12">
                            <div class="inner-content">
                                <div class="hero-text">
                                    <h1 class="wow fadeInUp" data-wow-delay=".3s">Find Your Career <br>to Make a Better Life</h1>
                                    <p class="wow fadeInUp" data-wow-delay=".5s">Discover opportunities that match your skills, passion, and career goals. <br> Our platform makes job searching simple and efficient,<br>connecting you with the right employers so you can take the next step toward a successful and fulfilling career.</p>
                                </div>
                                <div class="job-search-wrap-two mt-50 wow fadeInUp" data-wow-delay=".7s">
                                    <div class="job-search-form">
                                        <form action="{{ route('Employee.browse_job') }}" method="GET">
                                            <div class="single-field-item keyword">
                                                <label for="keyword">What</label>
                                                <input id="keyword" placeholder="What jobs you want?" name="keyword" type="text">
                                            </div>
                                            <div class="single-field-item location">
                                                <label for="location">Where</label>
                                                <input id="location" class="input-field input-field-location" placeholder="Location" name="location" type="text">
                                            </div>
                                            <div class="submit-btn">
                                                <button class="btn" type="submit">Search</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="trending-keywords mt-30">
                                    <div class="keywords style-two">
                                        <span class="title">Popular Keywords:</span>
                                            <ul>
                                                @foreach($popularKeywords as $keyword)
                                                    <li>
                                                        <a href="{{ route('Employee.browse_job', ['keyword' => $keyword]) }}">
                                                            {{ $keyword }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 co-12">
                            <div class="hero-video-head wow fadeInRight" data-wow-delay=".5s">
                                <div class="video-inner">
                                    <img src="{{ asset('assets/images/hero/hero-image.png') }}" alt="#">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Apply Process -->
        <section class="apply-process section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="process-item">
                            <i class="lni lni-user"></i>
                            <h4>Register Your Account</h4>
                            <p>Create your account to get started and enjoy a seamless experience.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="process-item">
                            <i class="lni lni-book"></i>
                            <h4>Upload Your Resume</h4>
                            <p>Upload your latest resume to showcase your skills, qualifications, and experience.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="process-item">
                            <i class="lni lni-briefcase"></i>
                            <h4>Apply for Dream Job</h4>
                            <p>Explore exciting career opportunities and apply for the jobs that match your skills and aspirations.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Job Category -->
        <section class="job-category section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title">
                            <span class="wow fadeInDown" data-wow-delay=".2s">Job Category</span>
                            <h2 class="wow fadeInUp" data-wow-delay=".4s">Choose Your Desire Category</h2>
                            <p class="wow fadeInUp" data-wow-delay=".6s">Browse a wide range of job categories and select the one that best matches your skills, interests, and career goals.</p>
                        </div>
                    </div>
                </div>
                <div class="cat-head">
    <div class="row">
        @php
            // Map your category names to specific LineIcons
            $categoryIcons = [
                'Information Technology' => 'lni-laptop-phone',
                'Finance & Accounting'   => 'lni-calculator',
                'Healthcare & Medical'   => 'lni-heart-monitor',
                'Sales & Marketing'      => 'lni-bullhorn',
                'Design & Creative'      => 'lni-pallet',
                'Engineering Sevices'    => 'lni-cogs', // Make sure this matches your DB spelling exactly
                'Education & Training'   => 'lni-graduation',
                'Human Resources'        => 'lni-users',
            ];
        @endphp

        @foreach($categories as $category)
            <div class="col-lg-3 col-md-6 col-12">
                <a href="{{ route('Employee.browse_job', ['id' => $category->category_id]) }}" class="single-cat wow fadeInUp">
                    <div class="icon">
                        <!-- Matches the category_name to the array, defaults to briefcase if not found -->
                        <i class="lni {{ $categoryIcons[$category->category_name] ?? 'lni-briefcase' }}"></i>
                    </div>
                    <h3>{!! $category->category_name !!}</h3>
                </a>
            </div>
        @endforeach
    </div>
</div>
            </div>
        </section>

        <!-- About Features -->
        <section class="about-features section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12 col-12">
                        <div class="about-image-grid">
                            <div class="dot-pattern"></div>
                            <div class="grid-col grid-col-1">
                                <img src="{{ asset('assets/images/alert/1.jpg') }}" alt="Interview" class="img-top">
                                <img src="{{ asset('assets/images/alert/3.jpg') }}" alt="Woman studying" class="img-bottom">
                            </div>
                            <div class="grid-col grid-col-2">
                                <img src="{{ asset('assets/images/alert/2.jpg') }}" alt="Woman at laptop" class="img-top">
                                <div class="job-alert-box">
                                    <div class="icon"><i class="lni lni-checkmark"></i></div>
                                    <h4>Job alert!</h4>
                                    <p>New jobs are available in this week!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 col-md-12 col-12">
                        <div class="about-text-content">
                            <h2>Find the Perfect Job That Matches Your Skills</h2>
                            <div class="feature-list">
                                <div class="single-feature">
                                    <div class="feature-icon"><i class="lni lni-grid-alt"></i></div>
                                    <div class="feature-text">
                                        <h4>Your Trusted Career Partner</h4>
                                        <p>Discover thousands of opportunities from leading employers and take the next step toward your dream career.</p>
                                    </div>
                                </div>
                                <div class="single-feature">
                                    <div class="feature-icon"><i class="lni lni-search"></i></div>
                                    <div class="feature-text">
                                        <h4>Easy & Smart Job Search</h4>
                                        <p>Browse jobs effortlessly using powerful search and filtering tools to quickly find positions that match your skills, experience, and career goals.</p>
                                    </div>
                                </div>
                                <div class="single-feature">
                                    <div class="feature-icon"><i class="lni lni-bar-chart"></i></div>
                                    <div class="feature-text">
                                        <h4>Get Hired by Top Companies</h4>
                                        <p>Connect with trusted employers, apply with confidence, and unlock exciting career opportunities with some of the industry's leading organizations.</ belp>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to Action -->
        <section class="call-action overlay section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 col-12">
                <div class="inner">
                    <div class="section-title">
                        <span class="wow fadeInDown" data-wow-delay=".2s">TAKE THE NEXT STEP</span>
                        <h2 class="wow fadeInUp" data-wow-delay=".4s">Let top employers come to you.</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Stop endlessly scrolling through job boards. Upload your resume and let recruiters match you with opportunities you’ll actually love.</p>
                        <div class="button wow fadeInUp" data-wow-delay=".8s">
                            <a href="{{ route('Employee.EmpList') }}" class="btn"><i class="lni lni-upload"></i> Get Discovered</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

        
        
        <!-- Featured Jobs -->
<section class="featured-jobs section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <span class="featured-jobs-badge wow fadeInDown" data-wow-delay=".2s">FEATURED JOBS</span>
                    <h2 class="wow fadeInUp" data-wow-delay=".4s">Browse Featured Jobs</h2>
                    <p class="wow fadeInUp" data-wow-delay=".6s">Explore handpicked job opportunities from leading companies across various industries</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            @forelse($jobs as $job)
                @php
                    // Calculates animation delay: 0.2s, 0.4s, 0.6s looping for a 3-column layout
                    $delay = (($loop->index % 3) + 1) * 2; 
                @endphp
                
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="featured-job-card wow fadeInUp" data-wow-delay=".{{ $delay }}s">
                        <div class="card-image">
                            <!-- Employer Logo or Fallback Image -->
                            <img src="{{ optional($job->employer)->logo ? asset('storage/' . $job->employer->logo) : asset('assets/images/jobs/featured-1.jpg') }}" alt="{{ $job->job_title }}">
                            <div class="ribbon">FEATURED</div>
                        </div>
                        <div class="card-content">
                            <h4 class="card-title">{{ $job->job_title }}</h4>
                            <div class="card-meta">
                                <span><i class="lni lni-map-marker"></i> {{ optional($job->location)->name ?? 'Remote' }}</span>
                                <span><i class="lni lni-briefcase"></i> {{ $job->employment_type ?? 'Full-time' }}</span>
                                <span><i class="lni lni-rupee"></i> {{ $job->formatted_salary }}</span>
                            </div>
                            <p class="card-desc">{{ Str::limit($job->job_description, 100, '...') }}</p>
                            <div class="card-actions">
                                <!-- Link to Job Details -->
                                <a href="{{ route('employee.jobs.details', $job->id) }}" class="btn-apply-now">Apply Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Fallback if there are no featured jobs -->
                <div class="col-12 text-center mt-5">
                    <p class="text-muted">No featured jobs available at the moment. Please check back later.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

        <!-- Testimonials -->
        <section class="testimonials section">
            <div class="t-dot-pattern-1"></div>
            <div class="t-dot-pattern-2"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-12 col-12">
                        <div class="testimonial-content-wrapper">
                            <span class="t-badge wow fadeInDown" data-wow-delay=".2s">Hear From Our Clients</span>
                            <h2 class="t-title wow fadeInUp" data-wow-delay=".4s">Client Testimonials</h2>
                            
                            <div class="testimonial-slider-container wow fadeInUp" data-wow-delay=".6s">
                                <div class="quote-icon"><i class="lni lni-quotation"></i></div>
                                
                                <div class="testimonial-slider" id="testimonial-slider">
                                    <div class="single-testimonial">
                                        <p>"This platform made my job search simple and efficient. The interface is clean, the application process is smooth, and I was able to find relevant opportunities quickly"</p>
                                        <div class="author-info">
                                            <img src="{{ asset('assets/images/testimonial/t1.jpg') }}" alt="Musharof Chowdhury">
                                            <div class="author-text">
                                                <h4>John Mathew</h4>
                                                <span>Software Engineer</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="single-testimonial">
                                        <p>"As someone looking for the right career opportunity, this platform was incredibly helpful. The application process was straightforward, and I received timely updates on my applications."</p>
                                        <div class="author-info">
                                            <img src="{{ asset('assets/images/testimonial/t2.jfif') }}" alt="Jane Doe">
                                            <div class="author-text">
                                                <h4>Rahul Nair</h4>
                                                <span>Human Resources Executive</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="single-testimonial">
                                        <p>"I had an excellent experience using this job portal. The search filters helped me find opportunities that matched my skills, and applying for jobs was quick and hassle-free."</p>
                                        <div class="author-info">
                                            <img src="{{ asset('assets/images/testimonial/t3.jfif') }}" alt="John Smith">
                                            <div class="author-text">
                                                <h4>Sarah Williams</h4>
                                                <span>Marketing Executive</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="single-testimonial">
                                        <p>"This job portal exceeded my expectations. The website is easy to navigate, and I found several relevant job opportunities within minutes."</p>
                                        <div class="author-info">
                                            <img src="{{ asset('assets/images/testimonial/t4.jfif') }}" alt="Sarah Williams">
                                            <div class="author-text">
                                                <h4>John Smith</h4>
                                                <span>UI/UX Designer</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="t-slider-controls" id="t-controls">
                                    <button class="prev"><i class="lni lni-arrow-left"></i></button>
                                    <button class="next"><i class="lni lni-arrow-right"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 col-md-12 col-12 d-none d-lg-block">
                        <div class="testimonial-image">
                            <img src="{{ asset('assets/images/testimonial/man-coffee.png') }}" alt="Client with coffee">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Latest News -->
        <section class="latest-news section"> 
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title text-center">
                            <span class="news-badge wow fadeInDown" data-wow-delay=".2s">LATEST NEWS</span>
                            <h2 class="wow fadeInUp" data-wow-delay=".4s">Latest News & Blog</h2>
                            <p class="wow fadeInUp" data-wow-delay=".6s">Stay updated with the latest industry news, career insights, hiring trends, and expert tips.<br></p>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="single-news-card wow fadeInUp" data-wow-delay=".2s">
                            <div class="news-image">
                                <img src="{{ asset('assets/images/blog/blog-1.jpg') }}" alt="The Internet Is A Job Seeker Most Crucial Success">
                            </div>
                            <div class="news-content">
                                <h4 class="news-title"><a href="#">Why Continuous Learning Is Essential for Career Growth</a></h4>
                                <div class="news-meta">
                                    <span><i class="lni lni-tag"></i> Job Skills</span>
                                    <span><i class="lni lni-calendar"></i> 01 Jun 2026</span>
                                </div>
                                <p class="news-excerpt">Employers value candidates who demonstrate a willingness to learn and grow. By investing in your professional development, you can unlock new career opportunities, improve your confidence, and achieve long-term success in your chosen field.</p>
                                <div class="news-button">
                                    <a href="#" class="btn-read-more">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="single-news-card wow fadeInUp" data-wow-delay=".4s">
                            <div class="news-image">
                                <img src="{{ asset('assets/images/blog/blog-2.jpg') }}" alt="Today From Connecting With Potential Employers">
                            </div>
                            <div class="news-content">
                                <h4 class="news-title"><a href="#">How to Build a Resume That Gets Noticed</a></h4>
                                <div class="news-meta">
                                    <span><i class="lni lni-tag"></i> Career Advice</span>
                                    <span><i class="lni lni-calendar"></i>02 Jul 2026</span>
                                </div>
                                <p class="news-excerpt">Use a clean layout with consistent formatting, and avoid unnecessary information. Proofread your resume carefully to eliminate grammar and spelling mistakes. A well-crafted resume can significantly increase your chances of landing an interview.</p>
                                <div class="news-button">
                                    <a href="#" class="btn-read-more">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 offset-md-3 offset-lg-0">
                        <div class="single-news-card wow fadeInUp" data-wow-delay=".6s">
                            <div class="news-image">
                                <img src="{{ asset('assets/images/blog/blog-3.jpg') }}" alt="We've Weeded Through Hundreds Of Job Hunting">
                            </div>
                            <div class="news-content">
                                <h4 class="news-title"><a href="#">Top 5 Tips to Ace Your Next Job Interview</a></h4>
                                <div class="news-meta">
                                    <span><i class="lni lni-tag"></i> Future Plan</span>
                                    <span><i class="lni lni-calendar"></i> 03 Jul 2026</span>
                                </div>
                                <p class="news-excerpt">Dress professionally to make a strong first impression, aim to
                                arrive at least ten minutes early to compose yourself, and maintain positive body
                                language—such as steady eye contact and an attentive posture—throughout the interview. 
                                Additionally, try to actively listen to the interviewer's prompts.</p>
                                <div class="news-button">
                                    <a href="#" class="btn-read-more">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Client Logos -->
        <div class="client-logo-section" style="padding-top: 0; margin-top: 0;">
            <div class="container">
                <div class="client-logo-wrapper">
                    <div class="client-logo-carousel d-flex align-items-center justify-content-between">
                        <div class="client-logo"><a href="https://www.amazon.jobs/en/search?base_query=india"><img src="{{ asset('assets/images/clients/1.png') }}" alt="#"></a></div>
                        <div class="client-logo"><img src="{{ asset('assets/images/clients/2.png') }}" alt="#"></div>
                        <div class="client-logo"><img src="{{ asset('assets/images/clients/3.jfif') }}" alt="#"></div>
                        <div class="client-logo"><img src="{{ asset('assets/images/clients/4.png') }}" alt="#"></div>
                        <div class="client-logo"><img src="{{ asset('assets/images/clients/5.png') }}" alt="#"></div>
                        <div class="client-logo"><img src="{{ asset('assets/images/clients/6.png') }}" alt="#"></div>
                        <div class="client-logo"><img src="{{ asset('assets/images/clients/client2.png') }}" alt="#"></div>
                        <div class="client-logo"><img src="{{ asset('assets/images/clients/client3.png') }}" alt="#"></div>
                        <div class="client-logo"><img src="{{ asset('assets/images/clients/client4.png') }}" alt="#"></div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Login Modal -->
    <div class="modal fade form-modal" id="login" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog max-width-px-840 position-relative">
            <button type="button"
                class="circle-32 btn-reset bg-white pos-abs-tr mt-md-n6 mr-lg-n6 focus-reset z-index-supper"
                data-dismiss="modal">
                <i class="lni lni-close"></i>
            </button>
            <div class="login-modal-main">
                <div class="row no-gutters">
                    <div class="col-12">
                        <div class="row">
                            <h3>Login From Here</h3>
                            <p>Log in to continue your account <br> and explore new jobs.</p>
                        </div>
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="form-group mb-4">
                                <label for="email" class="label">E-mail</label>
                                <input type="email" class="form-control" placeholder="example@gmail.com"
                                    id="email" name="email" value="{{ old('email') }}" required>
                            </div>

                            <div class="form-group mb-4">
                                <label for="login_password" class="label">Password</label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" id="login_password"
                                        name="password" placeholder="Enter password" required>
                                </div>
                            </div>

                            @if ($errors->has('email'))
                                <div class="alert alert-danger">
                                    {{ $errors->first('email') }}
                                </div>
                            @endif

                            <div class="form-group mb-8 button">
                                <button type="submit" class="btn btn-primary w-100">Log in</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Signup Modal -->
    <div class="modal fade form-modal" id="signup" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog max-width-px-840 position-relative">
            <button type="button"
                class="circle-32 btn-reset bg-white pos-abs-tr mt-md-n6 mr-lg-n6 focus-reset z-index-supper"
                data-dismiss="modal">
                <i class="lni lni-close"></i>
            </button>
            <div class="login-modal-main">
                <div class="row no-gutters">
                    <div class="col-12">
                        <div class="row">
                            <div class="heading text-center mb-4">
                                <h3>Create a Free Account</h3>
                                <p class="text-muted">Join today to explore new opportunities.</p>
                            </div>

                            <!-- Role Toggle Tabs -->
                            <div class="signup-role-toggle d-flex">
                                <button type="button" class="btn role-btn active" id="btnCandidate"
                                    onclick="switchSignupCard('candidate')">
                                    <i class="lni lni-user"></i> Candidate
                                </button>
                                <button type="button" class="btn role-btn" id="btnEmployer"
                                    onclick="switchSignupCard('employer')">
                                    <i class="lni lni-briefcase"></i> Employer
                                </button>
                            </div>

                            <!-- ==================== CANDIDATE FORM ==================== -->
                            <div id="candidateCard" class="signup-card">
                                <form action="{{ route('register') }}" method="POST" id="registrationForm">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="full_name" class="label">Full Name</label>
                                        <input type="text" name="full_name" id="full_name" class="form-control"
                                            placeholder="Enter your full name" maxlength="100" autocomplete="name"
                                            required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="signup_email" class="label">E-mail</label>
                                        <input type="email" name="email" id="signup_email" class="form-control"
                                            placeholder="example@gmail.com" autocomplete="email" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="phone" class="label">Phone Number</label>
                                        <input type="tel" name="phone" id="phone" class="form-control"
                                            value="{{ old('phone') }}" placeholder="10-digit mobile number"
                                            pattern="[0-9]{10}" maxlength="10" autocomplete="tel" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="candidate_password" class="label">Password</label>
                                        <div class="position-relative">
                                            <input type="password" name="password" id="candidate_password"
                                                class="form-control pe-5" placeholder="Enter password" required>
                                            <i class="fas fa-eye position-absolute password-toggle-icon" id="togglePassword"></i>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="candidate_password_confirmation" class="label">Confirm Password</label>
                                        <div class="position-relative">
                                            <input type="password" name="password_confirmation" id="candidate_password_confirmation"
                                                class="form-control pe-5" placeholder="Re-enter password" required>
                                            <i class="fas fa-eye position-absolute password-toggle-icon" id="toggleConfirmPassword"></i>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="terms" id="terms" required>
                                            <label class="form-check-label text-muted" for="terms">
                                                I agree to the <a href="#" target="_blank" class="text-primary">Terms & Conditions</a>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary w-100 py-3" id="submitBtn" style="border-radius: 8px;">
                                            <span id="btnText">Sign Up as Candidate</span>
                                            <span id="btnLoader" class="d-none">
                                                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                                Creating Account...
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- ==================== EMPLOYER FORM ==================== -->
                            <div id="employerCard" class="signup-card" style="display: none;">
                                <form action="{{ route('register.employer') }}" method="POST" id="employerRegistrationForm" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="company_name" class="label">Company Name</label>
                                        <input type="text" name="company_name" id="company_name" class="form-control"
                                            placeholder="Enter company name" maxlength="255" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="employer_website" class="label">Website URL</label>
                                        <input type="text" name="website" id="employer_website" class="form-control"
                                            placeholder="e.g. https://example.com or www.example.com" maxlength="255">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="employer_name" class="label">Employer Name</label>
                                        <input type="text" name="employer_name" id="employer_name" class="form-control"
                                            placeholder="Enter your full name" maxlength="255" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="employer_email" class="label">E-mail</label>
                                        <input type="email" name="email" id="employer_email" class="form-control"
                                            placeholder="example@gmail.com" autocomplete="email" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="employer_phone" class="label">Phone Number</label>
                                        <input type="tel" name="phone" id="employer_phone" class="form-control"
                                            placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10"
                                            autocomplete="tel" required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="employer_id_proof" class="label">
                                            ID Card / ID Proof
                                        </label>
                                        <input type="file"
                                            name="id_proof"
                                            id="employer_id_proof"
                                            class="form-control"
                                            accept=".pdf,.jpg,.jpeg,.png"
                                            required>

                                        <small class="text-muted">
                                            Upload a valid government/company ID card.
                                            Accepted formats: PDF, JPG, JPEG, PNG. Maximum size: 5 MB.
                                        </small>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="employer_password" class="label">Password</label>
                                        <div class="position-relative">
                                            <input type="password" name="password" id="employer_password"
                                                class="form-control pe-5" placeholder="Enter password" required>
                                            <i class="fas fa-eye position-absolute password-toggle-icon" id="toggleEmployerPassword"></i>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="employer_password_confirmation" class="label">Confirm Password</label>
                                        <div class="position-relative">
                                            <input type="password" name="password_confirmation" id="employer_password_confirmation"
                                                class="form-control pe-5" placeholder="Re-enter password" required>
                                            <i class="fas fa-eye position-absolute password-toggle-icon" id="toggleEmployerConfirmPassword"></i>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="terms" id="employer_terms" required>
                                            <label class="form-check-label text-muted" for="employer_terms">
                                                I agree to the <a href="#" target="_blank" class="text-primary">Terms & Conditions</a>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary w-100 py-3" id="employerSubmitBtn" style="border-radius: 8px;">
                                            <span id="employerBtnText">Sign Up as Employer</span>
                                            <span id="employerBtnLoader" class="d-none">
                                                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                                Creating Account...
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection