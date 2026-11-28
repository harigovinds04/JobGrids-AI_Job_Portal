@extends('layouts.HomeMaster')

@section('content')
    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs overlay">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">About Us</h1>
                        <p>We are committed to delivering innovative, reliable, and user-focused solutions <br>that make everyday tasks simpler and more efficient
                        </p>
                    </div>
                    <ul class="breadcrumb-nav">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li>About Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Pricing Table Area -->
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
                                <div class="feature-icon">
                                    <i class="lni lni-grid-alt"></i>
                                </div>
                                <div class="feature-text">
                                    <h4>Your Trusted Career Partner</h4>
                                    <p>Discover thousands of opportunities from leading employers and take the next step toward your dream career.</p>
                                </div>
                            </div>
                            
                            <div class="single-feature">
                                <div class="feature-icon">
                                    <i class="lni lni-search"></i>
                                </div>
                                <div class="feature-text">
                                    <h4>Easy & Smart Job Search</h4>
                                    <p>Browse jobs effortlessly using powerful search and filtering tools to quickly find positions that match your skills, experience, and career goals.</p>
                                </div>
                            </div>
                            
                            <div class="single-feature">
                                <div class="feature-icon">
                                    <i class="lni lni-bar-chart"></i>
                                </div>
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
    <!--/ End Pricing Table Area -->

    <!-- Start Apply Process Area -->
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
    <!--/ End Apply Process Area -->

    <!-- Start Clients Area -->
    <div class="client-logo-section">
        <div class="container">
            <div class="client-logo-wrapper">
                <div class="client-logo-carousel d-flex align-items-center justify-content-between">
                    <div class="client-logo">
                        <img src="{{ asset('assets/images/clients/1.png') }}" alt="#">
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
    <!-- End Clients Area -->
@endsection

@push('scripts')
    <script type="text/javascript">
        //====== Clients Logo Slider
        tns({
            container: '.client-logo-carousel',
            slideBy: 'page',
            autoplay: true,
            autoplayButtonOutput: false,
            mouseDrag: true,
            gutter: 15,
            nav: false,
            controls: false,
            responsive: {
                0: {
                    items: 1,
                },
                540: {
                    items: 2,
                },
                768: {
                    items: 3,
                },
                992: {
                    items: 4,
                },
                1170: {
                    items: 6,
                }
            }
        });
    </script>
@endpush