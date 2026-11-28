<!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>JobGrids</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.svg') }}" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/LineIcons.2.0.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/tiny-slider.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/glightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>
    <div id="loading-area"></div>

    <header class="header other-page">
        <div class="navbar-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand logo" href="{{ route('employee.profile') }}">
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
                                        <a href="{{ route('employee.profile') }}">Home</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('Employee.browse_job') }}">Jobs</a>
                                    </li>
                                    
                                    <li class="nav-item">
                                        <a href="{{ route('Employee.myApplications') }}">Applications</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('Employee.EmpList') }}">Employers</a>
                                    </li>
                                    
                                </li>
                                    <li class="nav-item position-relative">
                                    <a href="{{ route('Employee.interview') }}">
                                        Interviews
                                        @if(Auth::guard('employee')->check() || Auth::check())
                                            @php
                                                $employee = Auth::guard('employee')->user()?->employee ?? Auth::user()?->employee;
                                                $employeeId = $employee?->id;

                                                $hasScheduledInterviews = false;
                                                if ($employeeId) {
                                                    $hasScheduledInterviews = \App\Models\Interview::whereHas('application', function($query) use ($employeeId) {
                                                        $query->where('employee_id', $employeeId);
                                                    })->exists();
                                                }
                                            @endphp

                                            @if($hasScheduledInterviews)
                                                <span class="position-absolute top-25 start-100 translate-middle p-1 bg-danger border border-light rounded-circle" title="You have scheduled interviews!">
                                                    <span class="visually-hidden">New interviews</span>
                                                </span>
                                            @endif
                                        @endauth
                                        
                                    </a>
                                </li>
                                    
                                    <li class="nav-item">
                                        <a href="{{ route('employee.recommendations.page') }}">
                                         Recommendations
                                        </a>
                                    </li>
                                    
                                    <li class="nav-item">
                                        <a href="{{ route('Employee.contact') }}">Contact</a>
                                    </li>
                                </ul>
                            </div>

                            @if(Auth::guard('employee')->check() || Auth::check())
                                @php
                                    $employee = Auth::guard('employee')->user()?->employee ?? Auth::user()?->employee;
                                    $employeeName = $employee->full_name ?? $employee->name ?? 'Employee';
                                    $profilePhoto = $employee->profile_image ?? $employee->photo ?? null;
                                @endphp

                                <div class="button employee-profile-dropdown">
                                    <div class="dropdown">
                                        <a href="#" class="employee-profile-toggle dropdown-toggle"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            @if ($profilePhoto)
                                                <img src="{{ asset('storage/' . $profilePhoto) }}"
                                                    alt="{{ $employeeName }}" class="employee-profile-image">
                                            @else
                                                <span class="employee-profile-icon">
                                                    <i class="lni lni-user"></i>
                                                </span>
                                            @endif
                                            <span class="employee-profile-name">{{ $employeeName }}</span>
                                            
                                        </a>

                                        <div class="dropdown-menu dropdown-menu-right employee-profile-menu">
                                            <div class="employee-profile-header">
                                                @if ($profilePhoto)
                                                    <img src="{{ asset('storage/' . $profilePhoto) }}"
                                                        alt="{{ $employeeName }}"
                                                        class="employee-profile-image employee-profile-image-lg">
                                                @else
                                                    <span class="employee-profile-icon employee-profile-icon-lg">
                                                        <i class="lni lni-user"></i>
                                                    </span>
                                                @endif
                                                <div>
                                                    <strong>{{ $employeeName }}</strong>
                                                    @if (!empty($employee->email))
                                                        <small>{{ $employee->email }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('employee.profile.edit') }}">
                                                <span><i class="lni lni-user"></i> My Profile</span>
                                                @if($employee && !$employee->isProfileComplete())
                                                    <span class="badge bg-warning text-dark" style="font-size: 0.65rem;">Action Needed</span>
                                                @endif
                                            </a>

                                            <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('employee.subscription.index') }}" style="color: #f59e0b; font-weight: 600;">
                                             <span><i class="lni lni-crown me-1"></i>AI Pro</span>
                                                
                                            </a>

                                            <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('employee.resume.analyzer') }}">
                                                <span><i class="lni lni-files me-1"></i>Resume Analyzer</span>
                                                <span class="badge bg-primary text-white" style="font-size: 0.65rem;">AI</span>
                                            </a>
                                            
                                            <a class="dropdown-item" href="{{ route('employee.password.change') }}">
                                                <i class="lni lni-lock"></i> Change Password
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item employee-logout">
                                                    <i class="lni lni-exit"></i> Logout
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="button">
                                    <a href="javascript:void(0)" data-toggle="modal" data-target="#login"
                                        class="login">
                                        <i class="lni lni-lock-alt"></i> Login
                                    </a>
                                    <a href="javascript:void(0)" data-toggle="modal" data-target="#signup"
                                        class="btn">
                                        Sign Up
                                    </a>
                                </div>
                            @endauth
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @yield('content')

    <footer class="footer">
    <div class="footer-middle">
        <div class="container">
            <div class="row">
                <!-- Company Info & Logo -->
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="f-about single-footer">
                        <div class="logo">
                            <a href="{{ route('employee.profile') }}">
                                <img src="{{ asset('assets/images/logo/logo.svg') }}" alt="Logo">
                            </a>
                        </div>
                        <p>Discover opportunities and advance your career with our job portal platform.</p>
                        <ul class="contact-address">
                            <li><span>Address:</span> 555 Wall Street, USA, NY</li>
                            <li><span>Email:</span> example@apus.com</li>
                            <li><span>Call:</span> 555-555-1234</li>
                        </ul>
                        <div class="footer-social">
                            <ul>
                                <li><a href="#"><i class="lni lni-facebook-original"></i></a></li>
                                <li><a href="#"><i class="lni lni-twitter-original"></i></a></li>
                                <li><a href="#"><i class="lni lni-linkedin-original"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Navigation Columns -->
                <div class="col-lg-8 col-12">
                    <div class="row">
                        <!-- Employee / Candidate Quick Links -->
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="single-footer f-link">
                                <h3>Candidate Hub</h3>
                                <ul>
                                    <li><a href="{{ route('employee.profile') }}">Dashboard</a></li>
                                    <li><a href="{{ route('Employee.browse_job') }}">Browse Jobs</a></li>
                                    <li><a href="{{ route('Employee.myApplications') }}">My Applications</a></li>
                                    <li><a href="{{ route('employee.profile.edit') }}">Edit Profile</a></li>
                                    <li><a href="{{ route('employee.password.change') }}">Change Password</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Discover Employers -->
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="single-footer f-link">
                                <h3>Discover</h3>
                                <ul>
                                    <li><a href="{{ route('Employee.EmpList') }}">Browse Companies</a></li>
                                    
                                    <li><a href="{{ route('Employee.contact') }}">Support & Contact</a></li>
                                    
                                </ul>
                            </div>
                        </div>

                        <!-- Newsletter / Updates -->
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="single-footer newsletter">
                                <h3>Job Alerts</h3>
                                <p>Stay updated with the latest job postings matching your profile.</p>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="inner">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6 col-12">
                        <p class="copyright-text mb-0">&copy; {{ date('Y') }} All Rights Reserved.</p>
                    </div>
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="right">
                            <ul>
                                
                                <li><a href="{{ route('Employee.contact') }}">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

    

    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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

            if (role === 'candidate') {
                candidateCard.style.display = 'block';
                employerCard.style.display = 'none';
                btnCandidate.classList.add('active');
                btnEmployer.classList.remove('active');
            } else {
                candidateCard.style.display = 'none';
                employerCard.style.display = 'block';
                btnCandidate.classList.remove('active');
                btnEmployer.classList.add('active');
            }
        }

        const registrationForm = document.getElementById('registrationForm');
        if (registrationForm) {
            registrationForm.addEventListener('submit', function(e) {
                const password = document.getElementById('password').value;
                const password_confirmation = document.getElementById('password_confirmation').value;
                const passwordRegex = /^(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).+$/;

                if (!passwordRegex.test(password)) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Weak Password',
                        text: 'Password must contain at least one number and one special character.'
                    });
                    return;
                }

                if (password !== password_confirmation) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Mismatch',
                        text: 'Passwords do not match.'
                    });
                    return;
                }

                const submitBtn = document.getElementById('submitBtn');
                const btnText = document.getElementById('btnText');
                const btnLoader = document.getElementById('btnLoader');

                submitBtn.disabled = true;
                btnText.classList.add('d-none');
                btnLoader.classList.remove('d-none');
            });
        }

        const employerRegistrationForm = document.getElementById('employerRegistrationForm');
        if (employerRegistrationForm) {
            employerRegistrationForm.addEventListener('submit', function(e) {
                const password = document.getElementById('employer_password').value;
                const password_confirmation = document.getElementById('employer_password_confirmation').value;

                if (password.length < 6) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Too Short',
                        text: 'Password must be at least 6 characters.'
                    });
                    return;
                }

                if (password !== password_confirmation) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Mismatch',
                        text: 'Passwords do not match.'
                    });
                    return;
                }

                const submitBtn = document.getElementById('employerSubmitBtn');
                const btnText = document.getElementById('employerBtnText');
                const btnLoader = document.getElementById('employerBtnLoader');

                submitBtn.disabled = true;
                btnText.classList.add('d-none');
                btnLoader.classList.remove('d-none');
            });
        }
    </script>

    <script type="text/javascript">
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
                    items: 1
                },
                540: {
                    items: 2
                },
                768: {
                    items: 3
                },
                992: {
                    items: 4
                },
                1170: {
                    items: 6
                }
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
        const toggleButtons = document.querySelectorAll('.toggle-password');

        toggleButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const targetId = button.getAttribute('data-target');
                const passwordInput = document.getElementById(targetId);
                const icon = button.querySelector('i');

                if (!passwordInput || !icon) {
                    return;
                }

                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    // Completely overwrite classes to ensure FontAwesome renders
                    icon.className = 'fa-solid fa-eye-slash';
                    button.setAttribute('aria-label', 'Hide password');
                } else {
                    passwordInput.type = 'password';
                    // Completely overwrite classes to ensure FontAwesome renders
                    icon.className = 'fa-solid fa-eye';
                    button.setAttribute('aria-label', 'Show password');
                }
            });
        });
    });
    </script>
    
    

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
    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "{{ session('error') }}",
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

<x-ai-job-assistant />
</body>

</html>