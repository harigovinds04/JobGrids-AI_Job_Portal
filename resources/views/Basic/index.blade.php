@extends('layouts.HomeMaster')

@section('content')
<main>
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
                                    <form action="{{ route('browse_job') }}" method="GET">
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
                                                        <a href="{{ route('browse_job', ['keyword' => $keyword]) }}">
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
                <a href="{{ route('browse_job', ['id' => $category->category_id]) }}" class="single-cat wow fadeInUp">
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
                                    <p>Connect with trusted employers, apply with confidence, and unlock exciting career opportunities with some of the industry's leading organizations.</p>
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
            <div class="row ">
                <div class="col-lg-8 offset-lg-2 col-12">
                    <div class="inner">
                        <div class="section-title">
                            <span class="wow fadeInDown" data-wow-delay=".2s">GETTING STARTED TO WORK</span>
                            <h2 class="wow fadeInUp" data-wow-delay=".4s">Don’t just find. Be found. Put your CV in front of great employers</h2>
                            <p class="wow fadeInUp" data-wow-delay=".6s">It enhances your employment prospects by making your profile visible to recruiters, allowing them to contact you directly about suitable job openings.</p>
                            <div class="button wow fadeInUp" data-wow-delay=".8s">
                                <a href="javascript:void(0)" data-toggle="modal" class="btn" data-target="#login"><i class="lni lni-upload"></i> Upload your Resume</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Jobs -->
<section class="recent-jobs section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center">
                    <span class="hot-jobs-badge wow fadeInDown" data-wow-delay=".2s">HOT JOBS</span>
                    <h2 class="wow fadeInUp" data-wow-delay=".4s">Browse Recent Jobs</h2>
                    <p class="wow fadeInUp" data-wow-delay=".6s">Discover exciting career opportunities from top employers. Explore recently posted jobs and find the role that matches your skills, experience, and career goals.</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            @foreach($jobs as $job)
                @php
                    // Calculates delay: 0.2s for the left column, 0.4s for the right column
                    $delay = (($loop->index % 2) + 1) * 0.2;
                @endphp
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="single-job-card wow fadeInUp" data-wow-delay="{{ $delay }}s">
                        <div class="job-card-header">
                            <h4 class="job-title">{{ $job->job_title }}</h4>
                            <div class="job-actions">
                                
                                <p class="btn-type">{{ $job->employment_type ?? 'Full Time' }}</p>
                                <a href="{{ route('job_details', $job->id) }}" class="btn-apply">Details</a>
                            </div>
                        </div>
                        <div class="job-card-body">
                            <div class="company-logo">
                    
                                <img src="{{ $job->employer->logo ? asset('storage/' . $job->employer->logo) : asset('assets/images/jobs/default-logo.png') }}" alt="{{ $job->employer->company_name ?? 'Company' }}">
                            </div>
                            <div class="job-info">
                
                                <p>{{ Str::limit($job->job_description, 200) }}</p>
                                <div class="job-meta-tags">
                                    <span class="meta-tag"><i class="lni lni-link"></i> {{ $job->employer->website ?? 'Website N/A' }}</span>
                                    <span class="meta-tag"><i class="lni lni-rupee"></i> {{ $job->formatted_salary }}</span>
                                    <span class="meta-tag"><i class="lni lni-map-marker"></i> {{ $job->location->name ?? 'Remote' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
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
    <section class="latest-news section" > 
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
                            <h4 class="news-title"><a href="{{ route('blog_2') }}">Why Continuous Learning Is Essential for Career Growth</a></h4>
                            <div class="news-meta">
                                <span><i class="lni lni-tag"></i> Job Skills</span>
                                <span><i class="lni lni-calendar"></i> 01 Jun 2026</span>
                            </div>
                            <p class="news-excerpt">Employers value candidates who demonstrate a willingness to learn and grow. By investing in your professional development, you can unlock new career opportunities, improve your confidence, and achieve long-term success in your chosen field.</p>
                            <div class="news-button">
                                <a href="{{ route('blog_1') }}" class="btn-read-more">Read More</a>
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
                            <h4 class="news-title"><a href="{{ route('blog_2') }}">How to Build a Resume That Gets Noticed</a></h4>
                            <div class="news-meta">
                                <span><i class="lni lni-tag"></i> Career Advice</span>
                                <span><i class="lni lni-calendar"></i>02 Jul 2026</span>
                            </div>
                            <p class="news-excerpt">Use a clean layout with consistent formatting, and avoid unnecessary information. Proofread your resume carefully to eliminate grammar and spelling mistakes. A well-crafted resume can significantly increase your chances of landing an interview.</p>
                            <div class="news-button">
                                <a href="{{ route('blog_2') }}" class="btn-read-more">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12 ">
                    <div class="single-news-card wow fadeInUp" data-wow-delay=".6s">
                        <div class="news-image">
                            <img src="{{ asset('assets/images/blog/blog-3.jpg') }}" alt="We've Weeded Through Hundreds Of Job Hunting">
                        </div>
                        <div class="news-content">
                            <h4 class="news-title"><a href="{{ route('blog_3') }}">Top 5 Tips to Ace Your Next Job Interview</a></h4>
                            <div class="news-meta">
                                <span><i class="lni lni-tag"></i> Future Plan</span>
                                <span><i class="lni lni-calendar"></i> 03 Jul 2026</span>
                            </div>
                            <p class="news-excerpt">Dress professionally to make a strong first impression, aim to
                                arrive at least ten minutes early to compose yourself, and maintain positive body
                                language—such as steady eye contact and an attentive posture—throughout the interview. 
                                Additionally, try to actively listen to the interviewer's prompts.</p>
                            <div class="news-button">
                                <a href="{{ route('blog_3') }}" class="btn-read-more">Read More</a>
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

@include('Basic.chatbot')

@endsection