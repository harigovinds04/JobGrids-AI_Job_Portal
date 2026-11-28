<!DOCTYPE html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>JobGrids</title>
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.svg') }}" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/LineIcons.2.0.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/tiny-slider.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/glightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="[https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css](https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css)">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div id="loading-area"></div>

    <header class="header other-page">
        <!-- Header Content Unchanged -->
        <div class="navbar-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand logo" href="{{ route('home') }}">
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
                                <ul id="nav" class="navbar-nav ml-auto">
                                    <li class="nav-item"><a href="{{ route('home') }}">Home</a></li>
                                    <li class="nav-item"><a href="{{ route('about_us') }}">About Us</a></li>
                                    <li class="nav-item"><a href="{{ route('browse_job') }}">Jobs</a></li>
                                    <li class="nav-item"><a href="{{ route('Basic.EmpList') }}">Employers</a></li>
                                    <li class="nav-item"><a href="{{ route('blog_1') }}">Blog</a></li>
                                    <li class="nav-item"><a href="{{ route('faq') }}">FAQ</a></li>
                                    <li class="nav-item"><a href="{{ route('contact') }}">Contact</a></li>
                                </ul>
                            </div>
                            <div class="button">
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#login" class="login">
                                    <i class="lni lni-lock-alt"></i> Login
                                </a>
                                <a href="javascript:void(0)" data-toggle="modal" data-target="#signup" class="btn">
                                    Sign Up
                                </a>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @yield('content')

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
                                    <i class="lni lni-user"></i> User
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
                                            <span id="btnText">Sign Up as User</span>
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

    <!-- Footer remains unchanged -->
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
                            <p>Start building your creative website with our awesome template Massive.</p>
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
                                    <li><a href="#"><i class="lni lni-pinterest"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-12">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-footer f-link">
                                    <h3>For Candidates</h3>
                                    <ul>
                                        <li><a href="resume.html">User Dashboard</a></li>
                                        <li><a href="#">CV Packages</a></li>
                                        <li><a href="#">Jobs Featured</a></li>
                                        <li><a href="#">Jobs Urgent</a></li>
                                        <li><a href="#">Candidate List</a></li>
                                        <li><a href="#">Candidates Grid</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-footer f-link">
                                    <h3>For Employers</h3>
                                    <ul>
                                        <li><a href="#">Post New</a></li>
                                        <li><a href="#">Employer List</a></li>
                                        <li><a href="#">Employers Grid</a></li>
                                        <li><a href="#">Job Packages</a></li>
                                        <li><a href="#">Jobs Listing</a></li>
                                        <li><a href="#">Jobs Featured</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="single-footer f-link">
                                    <h3>Help & Support</h3>
                                    <ul>
                                        <li><a href="{{ route('faq') }}">Help Center / FAQ</a></li>
                                        <li><a href="{{ route('contact') }}">Contact Support</a></li>
                                        <li><a href="#">Privacy Policy</a></li>
                                        <li><a href="#">Terms of Service</a></li>
                                        <li><a href="#">Trust & Safety</a></li>
                                    </ul>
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
                            <div class="right">
                                <ul>
                                    <li><a href="#">Terms of use</a></li>
                                    <li><a href="#"> Privacy Policy</a></li>
                                    <li><a href="#">Faq</a></li>
                                    <li><a href="#">Contact</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

   

    <!-- Scripts -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        document.getElementById('registrationForm').addEventListener('submit', function(e) {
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

        // Employer Form Validation
        document.getElementById('employerRegistrationForm').addEventListener('submit', function(e) {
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
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                confirmButtonText: 'OK',
                timer: 5000,
                timerProgressBar: true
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