@extends('layouts.EmployerMaster')
@section('content')

        <main>
        @php
            $currentEmployer = Auth::guard('employer')->user()?->employer ?? (Auth::user()?->role === 'employer' ? Auth::user()->employer : null);
        @endphp
        <!-- Hero Area -->
        <section class="hero-area">
            <div class="hero-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 co-12">
                            <div class="inner-content">
                                <div class="hero-text">
                                    <h1 class="wow fadeInUp" data-wow-delay=".3s">
                                        Find Top Talent <br>to Grow Your Business
                                    </h1>
                                    <p class="wow fadeInUp" data-wow-delay=".5s">
                                        Discover qualified professionals who match your company's needs and culture.
                                        <br> Our platform makes hiring simple and efficient,<br>
                                        connecting you with the right candidates so you can build a
                                        successful and thriving team.
                                    </p>
                                </div>
                                <div class="job-search-wrap-two mt-50 wow fadeInUp" data-wow-delay=".7s">
                                    <div class="job-search-form">
                                        <form action="#" method="GET">
                                            <div class="single-field-item keyword">
                                                <label for="keyword">Who</label>
                                                <input id="keyword" placeholder="What skills or roles are you looking for?" name="keyword"
                                                    type="text">
                                            </div>
                                            <div class="single-field-item location">
                                                <label for="location">Where</label>
                                                <input id="location" class="input-field input-field-location"
                                                    placeholder="Location" name="location" type="text">
                                            </div>
                                            <div class="submit-btn">
                                                <button class="btn" type="submit">Search</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="trending-keywords mt-30">
                                        <div class="keywords style-two">
                                            <span class="title">Popular Skills:</span>
                                            <ul>
                                                <li>
                                                    <a href="#">React Developer</a>
                                                </li>
                                                <li>
                                                    <a href="#">Product Manager</a>
                                                </li>
                                                <li>
                                                    <a href="#">SEO Expert</a>
                                                </li>
                                                <li>
                                                    <a href="#">Data Analyst</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 co-12">
                            <div class="hero-video-head wow fadeInRight" data-wow-delay=".5s">
                                <div class="video-inner">
                                    <img src="{{ asset('assets/images/hero/hero-image.png') }}" alt="Employer dashboard preview">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

       <!-- Hiring Process -->
        <section class="apply-process section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="process-item">
                            <i class="lni lni-apartment"></i>
                            <h4>Create Employer Account</h4>
                            <p>Set up your company profile to start building your team and managing your job postings.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="process-item">
                            <i class="lni lni-bullhorn"></i>
                            <h4>Post a Job</h4>
                            <p>Create a detailed job listing to attract the best talent that fits your company's specific needs.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="process-item">
                            <i class="lni lni-users"></i>
                            <h4>Hire Top Talent</h4>
                            <p>
                                Review applications, connect with qualified candidates, and hire the perfect fit for your open roles.
                            </p>
                        </div>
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
                                <img src="{{ asset('assets/images/alert/3.jpg') }}" alt="Reviewing applications"
                                    class="img-bottom">
                            </div>
                            <div class="grid-col grid-col-2">
                                <img src="{{ asset('assets/images/alert/2.jpg') }}" alt="Recruiter at laptop"
                                    class="img-top">
                                <div class="job-alert-box">
                                    <div class="icon"><i class="lni lni-users"></i></div>
                                    <h4>Talent alert!</h4>
                                    <p>New qualified candidates joined this week!</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12 col-12">
                        <div class="about-text-content">
                            <h2>Find the Perfect Candidates to Build Your Team</h2>
                            <div class="feature-list">
                                <div class="single-feature">
                                    <div class="feature-icon"><i class="lni lni-grid-alt"></i></div>
                                    <div class="feature-text">
                                        <h4>Your Trusted Hiring Partner</h4>
                                        <p>
                                            Access a vast pool of skilled professionals and streamline your recruitment 
                                            process to fill your open roles faster.
                                        </p>
                                    </div>
                                </div>
                                <div class="single-feature">
                                    <div class="feature-icon"><i class="lni lni-search"></i></div>
                                    <div class="feature-text">
                                        <h4>Smart Candidate Search</h4>
                                        <p>
                                            Filter through candidate profiles effortlessly using powerful search tools 
                                            to find individuals who perfectly match your requirements.
                                        </p>
                                    </div>
                                </div>
                                <div class="single-feature">
                                    <div class="feature-icon"><i class="lni lni-bar-chart"></i></div>
                                    <div class="feature-text">
                                        <h4>Grow Your Business</h4>
                                        <p>
                                            Connect with highly motivated professionals, conduct interviews with ease, 
                                            and hire top-tier talent that drives success.
                                        </p>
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
                                <span class="wow fadeInDown" data-wow-delay=".2s">START HIRING TODAY</span>
                                <h2 class="wow fadeInUp" data-wow-delay=".4s">
                                    Find the perfect fit. Get your job openings in front of top talent
                                </h2>
                                <p class="wow fadeInUp" data-wow-delay=".6s">
                                    Accelerate your hiring process by making your open roles visible to 
                                    thousands of qualified professionals actively looking for their next career move.
                                </p>
                                <div class="button wow fadeInUp" data-wow-delay=".8s">
                                    <a href="{{ route('Employer.createJob') }}" class="btn">
                                        <i class="lni lni-bullhorn"></i> Post a Job Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Recent Jobs -->
        <section class="recent-jobs section">
            
        </section>

        <!-- Featured Jobs -->
        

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
                            <p class="wow fadeInUp" data-wow-delay=".6s">
                                Stay updated with the latest industry news, career insights, hiring trends, and expert
                                tips.<br>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="single-news-card wow fadeInUp" data-wow-delay=".2s">
                            <div class="news-image">
                                <img src="{{ asset('assets/images/blog/blog-1.jpg') }}"
                                    alt="The Internet Is A Job Seeker Most Crucial Success">
                            </div>
                            <div class="news-content">
                                <h4 class="news-title">
                                    <a href="{{ route('blog_2') }}">
                                        Why Continuous Learning Is Essential for Career Growth
                                    </a>
                                </h4>
                                <div class="news-meta">
                                    <span><i class="lni lni-tag"></i> Job Skills</span>
                                    <span><i class="lni lni-calendar"></i> 01 Jun 2026</span>
                                </div>
                                <p class="news-excerpt">
                                    Employers value candidates who demonstrate a willingness to learn and grow. By
                                    investing in your professional development, you can unlock new career
                                    opportunities, improve your confidence, and achieve long-term success in your
                                    chosen field.
                                </p>
                                <div class="news-button">
                                    <a href="#" class="btn-read-more">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="single-news-card wow fadeInUp" data-wow-delay=".4s">
                            <div class="news-image">
                                <img src="{{ asset('assets/images/blog/blog-2.jpg') }}"
                                    alt="Today From Connecting With Potential Employers">
                            </div>
                            <div class="news-content">
                                <h4 class="news-title">
                                    <a href="{{ route('blog_2') }}">How to Build a Resume That Gets Noticed</a>
                                </h4>
                                <div class="news-meta">
                                    <span><i class="lni lni-tag"></i> Career Advice</span>
                                    <span><i class="lni lni-calendar"></i>02 Jul 2026</span>
                                </div>
                                <p class="news-excerpt">
                                    Use a clean layout with consistent formatting, and avoid unnecessary information.
                                    Proofread your resume carefully to eliminate grammar and spelling mistakes. A
                                    well-crafted resume can significantly increase your chances of landing an
                                    interview.
                                </p>
                                <div class="news-button">
                                    <a href="#" class="btn-read-more">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 offset-md-3 offset-lg-0">
                        <div class="single-news-card wow fadeInUp" data-wow-delay=".6s">
                            <div class="news-image">
                                <img src="{{ asset('assets/images/blog/blog-3.jpg') }}"
                                    alt="We've Weeded Through Hundreds Of Job Hunting">
                            </div>
                            <div class="news-content">
                                <h4 class="news-title">
                                    <a href="{{ route('blog_3') }}">Top 5 Tips to Ace Your Next Job Interview</a>
                                </h4>
                                <div class="news-meta">
                                    <span><i class="lni lni-tag"></i> Future Plan</span>
                                    <span><i class="lni lni-calendar"></i> 03 Jul 2026</span>
                                </div>
                                <p class="news-excerpt">
                                    Dress professionally, arrive on time, and maintain positive body language
                                    throughout the interview. Don't forget to prepare thoughtful questions for the
                                    interviewer, as this demonstrates your interest in the role.
                                </p>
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
                        <div class="client-logo">
                            <a href="https://www.amazon.jobs/en/search?base_query=india">
                                <img src="{{ asset('assets/images/clients/1.png') }}" alt="#">
                            </a>
                        </div>
                        <div class="client-logo">
                            <img src="{{ asset('assets/images/clients/2.png') }}" alt="#">
                        </div>
                        <div class="client-logo">
                            <img src="{{ asset('assets/images/clients/3.jfif') }}" alt="#">
                        </div>
                        <div class="client-logo">
                            <img src="{{ asset('assets/images/clients/4.png') }}" alt="#">
                        </div>
                        <div class="client-logo">
                            <img src="{{ asset('assets/images/clients/5.png') }}" alt="#">
                        </div>
                        <div class="client-logo">
                            <img src="{{ asset('assets/images/clients/6.png') }}" alt="#">
                        </div>
                        <div class="client-logo">
                            <img src="{{ asset('assets/images/clients/client2.png') }}" alt="#">
                        </div>
                        <div class="client-logo">
                            <img src="{{ asset('assets/images/clients/client3.png') }}" alt="#">
                        </div>
                        <div class="client-logo">
                            <img src="{{ asset('assets/images/clients/client4.png') }}" alt="#">
                        </div>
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
                        <div class="mb-4">
                            <h3>Login From Here</h3>
                            <p>Log in to continue your account <br> and explore new jobs.</p>
                        </div>
                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="form-group mb-4">
                                <label for="email" class="label">E-mail</label>
                                <input type="email" class="form-control" placeholder="example@gmail.com" id="email"
                                    name="email" value="{{ old('email') }}" required>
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
                                            <i class="fas fa-eye position-absolute password-toggle-icon"
                                                id="togglePassword"></i>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="candidate_password_confirmation" class="label">Confirm Password</label>
                                        <div class="position-relative">
                                            <input type="password" name="password_confirmation"
                                                id="candidate_password_confirmation" class="form-control pe-5"
                                                placeholder="Re-enter password" required>
                                            <i class="fas fa-eye position-absolute password-toggle-icon"
                                                id="toggleConfirmPassword"></i>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="terms" id="terms"
                                                required>
                                            <label class="form-check-label text-muted" for="terms">
                                                I agree to the
                                                <a href="#" target="_blank" class="text-primary">Terms &
                                                    Conditions</a>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary w-100 py-3" id="submitBtn"
                                            style="border-radius: 8px;">
                                            <span id="btnText">Sign Up as Candidate</span>
                                            <span id="btnLoader" class="d-none">
                                                <span class="spinner-border spinner-border-sm me-2"
                                                    role="status"></span>
                                                Creating Account...
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- ==================== EMPLOYER FORM ==================== -->
                            <div id="employerCard" class="signup-card" style="display: none;">
                                <form action="{{ route('register.employer') }}" method="POST"
                                    id="employerRegistrationForm" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <label for="company_name" class="label">Company Name</label>
                                        <input type="text" name="company_name" id="company_name"
                                            class="form-control" placeholder="Enter company name" maxlength="255"
                                            required>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="employer_website" class="label">Website URL</label>
                                        <input type="text" name="website" id="employer_website"
                                            class="form-control" placeholder="e.g. https://example.com or www.example.com"
                                            maxlength="255">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="employer_name" class="label">Employer Name</label>
                                        <input type="text" name="employer_name" id="employer_name"
                                            class="form-control" placeholder="Enter your full name" maxlength="255"
                                            required>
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
                                            <i class="fas fa-eye position-absolute password-toggle-icon"
                                                id="toggleEmployerPassword"></i>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="employer_password_confirmation" class="label">Confirm
                                            Password</label>
                                        <div class="position-relative">
                                            <input type="password" name="password_confirmation"
                                                id="employer_password_confirmation" class="form-control pe-5"
                                                placeholder="Re-enter password" required>
                                            <i class="fas fa-eye position-absolute password-toggle-icon"
                                                id="toggleEmployerConfirmPassword"></i>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="terms"
                                                id="employer_terms" required>
                                            <label class="form-check-label text-muted" for="employer_terms">
                                                I agree to the
                                                <a href="#" target="_blank" class="text-primary">Terms &
                                                    Conditions</a>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary w-100 py-3"
                                            id="employerSubmitBtn" style="border-radius: 8px;">
                                            <span id="employerBtnText">Sign Up as Employer</span>
                                            <span id="employerBtnLoader" class="d-none">
                                                <span class="spinner-border spinner-border-sm me-2"
                                                    role="status"></span>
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