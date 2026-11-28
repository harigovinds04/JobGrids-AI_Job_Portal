@extends('layouts.HomeMaster')
@section('content')
    <!-- End Header Area -->
<style>
        .header, 
        .header .navbar-area,
        .header.sticky, 
        .header.sticky .navbar-area,
        .navbar-area.sticky {
            background-color: #ffffff !important;
        }

    
        .header.sticky .navbar .navbar-nav .nav-item a {
            color: #1c1f2a !important; 
        }
        
        .header.sticky .button .login,
        .header.sticky .button .login i {
            color: #1c1f2a !important;
        }
        .breadcrumb-area {
            position: relative;
            padding: 150px 0 70px;
            background: linear-gradient(115deg, #1c2fc4 0%, #3348e0 45%, #4457e8 100%);
            overflow: hidden;
        }

        .breadcrumb-area::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(15, 22, 130, 0.55) 0%, rgba(51, 72, 224, 0.25) 55%, rgba(68, 87, 232, 0.15) 100%);
            pointer-events: none;
        }

        .breadcrumb-content {
            position: relative;
            z-index: 2;
            max-width: 640px;
        }

        .breadcrumb-content h2 {
            color: #ffffff;
            font-size: 30px;
            font-weight: 800;
            margin: 0 0 18px 0;
        }

        .breadcrumb-divider {
            width: 60px;
            height: 5px;
            background: #ffffff;
            margin-bottom: 22px;
        }

        .breadcrumb-content p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 15px;
            line-height: 1.8;
            margin: 0 0 30px 0;
        }

        .breadcrumb-links {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .breadcrumb-links a {
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
        }

        .breadcrumb-links a:hover {
            text-decoration: underline;
        }

        .breadcrumb-links span {
            color: rgba(255, 255, 255, 0.5);
        }

        @media (max-width: 767px) {
            .breadcrumb-area {
                padding: 60px 0 50px;
            }

            .breadcrumb-content h2 {
                font-size: 30px;
            }
        }

        .contact-section {
            padding: 80px 0;
            background: #f5f7fa;
        }

        .contact-card {
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            display: flex;
            padding: 50px;
        }

        .contact-card .contact-form {
            flex: 0 0 62%;
            padding-right: 50px;
        }

        .contact-card .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        .contact-card .form-row input {
            flex: 1;
        }

        .contact-card input[type="text"],
        .contact-card input[type="email"],
        .contact-card input[type="tel"],
        .contact-card textarea {
            width: 100%;
            border: 1px solid #e2e5ea;
            border-radius: 3px;
            padding: 14px 16px;
            font-size: 14px;
            color: #333;
            font-family: inherit;
            outline: none;
        }

        .contact-card input::placeholder,
        .contact-card textarea::placeholder {
            color: #9aa0a8;
        }

        .contact-card input:focus,
        .contact-card textarea:focus {
            border-color: #3f3fef;
        }

        .contact-card textarea {
            resize: vertical;
            min-height: 160px;
            margin-bottom: 25px;
            display: block;
        }

        .contact-card .submit-btn {
            background: #3730d6;
            color: #fff;
            border: none;
            padding: 14px 30px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 3px;
            cursor: pointer;
            letter-spacing: 0.3px;
        }

        .contact-card .submit-btn:hover {
            background: #2e28b8;
        }

        .contact-card .contact-info {
            flex: 0 0 38%;
            padding-left: 50px;
            border-left: 1px solid #eceef2;
        }

        .contact-card .contact-info h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1c1f2a;
            margin: 0 0 14px 0;
        }

        .contact-card .contact-info > p {
            font-size: 14px;
            line-height: 1.7;
            color: #8b909a;
            margin: 0 0 26px 0;
        }

        .contact-card .info-list {
            list-style: none;
            padding: 0;
            margin: 0 0 34px 0;
        }

        .contact-card .info-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 14px;
            font-size: 14px;
            color: #6b7078;
            line-height: 1.6;
        }

        .contact-card .info-list svg {
            flex-shrink: 0;
            margin-top: 2px;
            color: #3730d6;
        }

        .contact-card .follow-us h3 {
            font-size: 17px;
            font-weight: 700;
            color: #1c1f2a;
            margin: 0 0 16px 0;
        }

        .contact-card .social-icons {
            display: flex;
            gap: 10px;
        }

        .contact-card .social-icons a {
            width: 38px;
            height: 38px;
            background: #f1f2f6;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #23262d;
            text-decoration: none;
            transition: background 0.2s;
        }

        .contact-card .social-icons a:hover {
            background: #e2e4ea;
        }

        .contact-card .social-icons svg {
            width: 16px;
            height: 16px;
        }

        @media (max-width: 800px) {
            .contact-card {
                flex-direction: column;
                padding: 30px;
            }

            .contact-card .contact-form {
                flex: 1;
                padding-right: 0;
                margin-bottom: 40px;
            }

            .contact-card .contact-info {
                flex: 1;
                padding-left: 0;
                border-left: none;
                border-top: 1px solid #eceef2;
                padding-top: 30px;
            }

            .contact-card .form-row {
                flex-direction: column;
                gap: 20px;
            }
        }
        .faq-section * {
    box-sizing: border-box;
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .faq-section {
    background-color: #f4f7fb; /* Light bluish-grey background matching the image */
    padding: 100px 0;
  }

  .faq-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  /* Grid Layout */
  .faq-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    align-items: start; /* Allows cards to have different heights naturally */
  }

  /* Card Styling */
  .faq-card {
    background-color: #ffffff;
    border-radius: 8px;
    padding: 40px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.03);
    display: flex;
    gap: 20px;
    align-items: flex-start;
    border: 1px solid #f9f9f9;
  }

  /* Blue Question Mark Icon */
  .faq-icon {
    background-color: #2042e3; /* Using the blue from your main.css */
    color: #ffffff;
    width: 35px;
    height: 35px;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: 600;
    flex-shrink: 0; /* Prevents the icon from squeezing */
  }

  /* Text Content */
  .faq-content {
    flex-grow: 1;
  }

  .faq-content h4 {
    font-size: 18px;
    font-weight: 600;
    color: #081828; /* Dark text from your main.css */
    margin: 0 0 15px 0;
    line-height: 1.4;
    margin-top: 5px; /* Visually aligns the title with the center of the icon */
  }

  .faq-content p {
    font-size: 14px;
    color: #7E8890;
    line-height: 1.7;
    margin: 0 0 15px 0;
  }

  .faq-content p:last-child {
    margin-bottom: 0;
  }

  /* Responsive Design */
  @media (max-width: 991px) {
    .faq-grid {
      grid-template-columns: 1fr; /* Stacks to a single column on smaller screens */
    }
    .faq-card {
      padding: 30px;
    }
  }
    </style>
<!-- Start Breadcrumb Area -->
    <section class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <h2>Frequently Asked Questions</h2>
                <div class="breadcrumb-divider"></div>
                <p>We're here to help! Whether you have a question, need support, or want to learn more about our services, our team is ready to assist you.</p>
                <div class="breadcrumb-links">
                    <a href="{{ route('home') }}">Home</a>
                    <span>|</span>
                    <a href="{{ route('faq') }}">FAQ</a>
                </div>
            </div>
        </div>
    </section>
    <!-- End Breadcrumb Area -->

    <section class="faq-section">
  <div class="faq-container">
    <div class="faq-grid">

      <!-- FAQ Card 1 -->
      <div class="faq-card">
        <div class="faq-icon">?</div>
        <div class="faq-content">
          <h4>How do I create a job seeker account?</h4>
          <p>Creating a job seeker account is quick and easy. Simply register using your email address, complete your profile with your education, skills, and experience, and upload your resume.</p>
          <p>Once your profile is complete, you can browse available jobs, receive personalized job recommendations, and apply directly through the portal.</p>
        </div>
      </div>

      <!-- FAQ Card 2 -->
      <div class="faq-card">
        <div class="faq-icon">?</div>
        <div class="faq-content">
          <h4>Do job seekers need to pay to use the platform?</h4>
          <p>No. Our platform is completely free for all job seekers. You can create an account, build your profile, upload your resume, search for jobs, and apply to multiple vacancies without paying any fees.</p>
          <p>Our goal is to provide a simple and accessible recruitment platform for everyone looking for new career opportunities.</p>
        </div>
      </div>

      <!-- FAQ Card 3 -->
      <div class="faq-card">
        <div class="faq-icon">?</div>
        <div class="faq-content">
          <h4>How are job recommendations generated?</h4>
          <p>Our intelligent recommendation system analyzes your skills, qualifications, experience, and preferred job category to suggest suitable job opportunities.</p>
          <p>Keeping your profile updated helps improve the accuracy of the recommendations you receive.</p>
        </div>
      </div>

      <!-- FAQ Card 4 -->
      <div class="faq-card">
        <div class="faq-icon">?</div>
        <div class="faq-content">
          <h4>How can employers post job vacancies?</h4>
          <p>Employers can register an employer account and access their dashboard to create new job postings by providing details such as job title, description, required skills, location, and salary.</p>
          <p>After publishing, the vacancy becomes available for qualified candidates to view and apply.</p>
        </div>
      </div>

      <!-- FAQ Card 5 -->
      <div class="faq-card">
        <div class="faq-icon">?</div>
        <div class="faq-content">
          <h4>Can I update my profile and resume anytime?</h4>
          <p>Yes. You can edit your personal information, education, skills, work experience, and upload a new resume whenever needed from your dashboard.</p>
          <p>Maintaining an updated profile increases your chances of receiving relevant job recommendations and attracting employers.</p>
        </div>
      </div>

      <!-- FAQ Card 6 -->
      <div class="faq-card">
        <div class="faq-icon">?</div>
        <div class="faq-content">
          <h4>How can I track my job applications?</h4>
          <p>Your dashboard displays all the jobs you have applied for, along with their current application status.</p>
          <p>You can easily monitor whether your application is pending, under review, shortlisted, or selected, helping you stay informed throughout the recruitment process.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Fix for Card 3 layout adjustment to mimic image exactly -->
<script>
  // Quick fix for Card 3 layout if you want to use the absolute positioning trick 
  // (Alternatively, standard flex layout is used on all other cards for clean alignment)
  document.querySelectorAll('.faq-card')[2].style.paddingLeft = '75px';
</script>


    <!-- Start Footer Area -->
@endsection