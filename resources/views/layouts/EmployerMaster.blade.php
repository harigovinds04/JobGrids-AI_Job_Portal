<!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>JobGrids - Employer Dashboard</title>
    <meta name="description" content="Employer Dashboard for JobGrids" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.svg') }}" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/LineIcons.2.0.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/tiny-slider.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/glightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div id="loading-area"></div>

    <!-- Employer Header -->
    <header class="header other-page">
        <div class="navbar-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand logo" href="{{ route('employer.profile') }}">
                                <img class="logo1" src="{{ asset('assets/images/logo/logo.svg') }}" alt="Logo" />
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse"
                                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                                <ul id="nav" class="navbar-nav mx-auto">
                                     <li class="nav-item">
                                        <a href="{{ route('employer.profile') }}">Home</a>
                                    </li>
                                    <li class="nav-item"><a href="{{ route('employer.jobs') }}">My Postings</a></li>
                                    <li class="nav-item"><a href="{{ route('Employer.applicationView') }}">Applications</a></li>
                                    
                                    <li class="nav-item">
                                        <a href="{{ route('employer.interviewsDetails') }}">Interviews</a>
                                    </li>
                                    <li class="nav-item"><a href="{{ route('Employer.createJob') }}">Post Job</a></li>
                                </ul>
                            </div>
                            
                            <!-- Employer Actions -->
                            <div class="button d-flex align-items-center">
                                @if(Auth::guard('employer')->check() || (Auth::check() && Auth::user()->isEmployer()))
                                    @php
                                        $employer = Auth::guard('employer')->user()?->employer ?? Auth::user()?->employer;
                                        $employerName = $employer->company_name ?? $employer->name ?? 'Employer';
                                        $profilePhoto = $employer->company_logo ?? $employer->profile_image ?? $employer->logo ?? null;
                                        $isEmployerComplete = $employer ? $employer->isProfileComplete() : true;
                                    @endphp

                                    <!-- Dropdown Profile Menu -->
                                    <div class="employee-profile-dropdown" style="margin-left: 15px;">
                                        <div class="dropdown">
                                            <a href="#" class="employee-profile-toggle dropdown-toggle" data-toggle="dropdown"
                                                aria-haspopup="true" aria-expanded="false" style="display: flex; align-items: center; text-decoration: none;">
                                                @if($profilePhoto)
                                                    <img src="{{ asset('storage/' . $profilePhoto) }}"
                                                        alt="{{ $employerName }}" class="employee-profile-image">
                                                @else
                                                    <span class="employee-profile-icon">
                                                        <i class="lni lni-user"></i>
                                                    </span>
                                                @endif
                                                <span class="employee-profile-name" style="margin-left: 8px;">{{ $employerName }}</span>
                                               
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-right employee-profile-menu">
                                                <div class="employee-profile-header">
                                                    @if($profilePhoto)
                                                        <img src="{{ asset('storage/' . $profilePhoto) }}"
                                                            alt="{{ $employerName }}" class="employee-profile-image employee-profile-image-lg">
                                                    @else
                                                        <span class="employee-profile-icon employee-profile-icon-lg">
                                                            <i class="lni lni-user"></i>
                                                        </span>
                                                    @endif
                                                    <div>
                                                        <strong>{{ $employerName }}</strong>
                                                        @if(!empty($employer->email))
                                                            <small>{{ $employer->email }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('employer.profile.edit') }}">
                                                    <span><i class="lni lni-apartment"></i> Company Profile</span>
                                                    @if(!$isEmployerComplete)
                                                        <span class="badge bg-warning text-dark" style="font-size: 0.65rem;">Action Needed</span>
                                                    @endif
                                                </a>    
                                                <div class="dropdown-divider"></div>
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item employee-logout" style="border: none; background: transparent; width: 100%; text-align: left;">
                                                        <i class="lni lni-exit"></i> Logout
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <a href="javascript:void(0)" data-toggle="modal" data-target="#login" class="login">
                                        <i class="lni lni-lock-alt"></i> Login
                                    </a>
                                    <a href="javascript:void(0)" data-toggle="modal" data-target="#signup" class="btn">
                                        Sign Up
                                    </a>
                                @endif
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-middle">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="f-about single-footer">
                            <div class="logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('assets/images/logo/logo.svg') }}" alt="Logo">
                                </a>
                            </div>
                            <p>Start building your creative team with JobGrids.</p>
                            <ul class="contact-address">
                                <li><span>Address:</span> 555 Wall Street, USA, NY</li>
                                <li><span>Email:</span> support@jobgrids.com</li>
                                <li><span>Call:</span> 555-555-1234</li>
                            </ul>
                            <div class="footer-social">
                                <ul>
                                    <li><a href="#"><i class="lni lni-facebook-original"></i></a></li>
                                    <li><a href="#"><i class="lni lni-twitter-original"></i></a></li>
                                    <li><a href="#"><i class="lni lni-linkedin-original"></i></a></li>
                                    <li><a href="#"><i class="lni lni-pinterest"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-12">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-footer f-link">
                                    <h3>Quick Links</h3>
                                    <ul>
                                        <li><a href="{{ route('Employer.createJob') }}">Post a Job</a></li>
                                        <li><a href="{{ route('Employer.applicationView') }}">View Candidates</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-footer f-link">
                                    <h3>Resources</h3>
                                    <ul>
                                        <li><a href="{{ route('employer.profile') }}">Employer Profile</a></li>
                                        <li><a href="{{ route('employer.profile.edit') }}">Edit Profile</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-footer newsletter">
                                    <h3>Join Our Newsletter</h3>
                                    <p>Subscribe to get the latest updates on candidates...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="inner">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-12"></div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="right"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <a href="#" class="scroll-top btn-hover">
        <i class="lni lni-chevron-up"></i>
    </a>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script>
        document.addEventListener('click', function(e) {
            const toggleIcon = e.target.closest('.password-toggle-icon');
            if (!toggleIcon) return;

            const container = toggleIcon.closest('.position-relative');
            const input = container ? container.querySelector('input') : null;

            if (input) {
                if (input.type === 'password') {
                    input.type = 'text';
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                }
            }
        });

        function switchSignupCard(role) {
            const candidateCard = document.getElementById('candidateCard');
            const employerCard = document.getElementById('employerCard');
            const btnCandidate = document.getElementById('btnCandidate');
            const btnEmployer = document.getElementById('btnEmployer');

            if (!candidateCard || !employerCard) return;

            if (role === 'candidate') {
                candidateCard.style.display = 'block';
                employerCard.style.display = 'none';
                if (btnCandidate) btnCandidate.classList.add('active');
                if (btnEmployer) btnEmployer.classList.remove('active');
            } else {
                candidateCard.style.display = 'none';
                employerCard.style.display = 'block';
                if (btnCandidate) btnCandidate.classList.remove('active');
                if (btnEmployer) btnEmployer.classList.add('active');
            }
        }
    </script>

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: "{{ session('error') }}",
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    @if (session('warning'))
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Action Required',
                text: "{{ session('warning') }}",
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif

    <script type="text/javascript">
        // Sliders Implementation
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
                0: { items: 1 },
                540: { items: 2 },
                768: { items: 3 },
                992: { items: 4 },
                1170: { items: 6 }
            }
        });

        tns({
            container: '.testimonial-slider',
            items: 1,
            slideBy: 1,
            autoplay: true,
            autoplayDirection: 'forward',
            autoplayButtonOutput: false,
            mouseDrag: true,
            gutter: 30,
            nav: false,
            controls: true,
            controlsContainer: '#t-controls',
        });
    </script>

</body>
</html>
