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
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }
  body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background-color: #f6f9fc;
    color: #7E8890;
    line-height: 1.6;
  }
  h1, h2, h3, h4, h5, h6 {
    color: #081828;
    font-weight: 600;
  }
  a {
    text-decoration: none;
    color: inherit;
    transition: all 0.3s ease;
  }
  ul {
    list-style: none;
  }
  .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
  }
  
  /* Layout Grid */
  .blog-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    padding: 60px 0;
  }
  @media (max-width: 991px) {
    .blog-layout {
      grid-template-columns: 1fr;
    }
  }

  /* --- MAIN CONTENT AREA --- */
  .blog-main {
    background: #fff;
    padding: 40px;
    border-radius: 8px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.02);
  }
  
  .post-featured-img {
    width: 100%;
    border-radius: 6px;
    margin-bottom: 30px;
    height: 400px;
    object-fit: cover;
  }
  
  .post-title {
    font-size: 28px;
    margin-bottom: 15px;
  }
  
  .post-meta {
    display: flex;
    gap: 20px;
    font-size: 13px;
    margin-bottom: 25px;
    color: #888;
  }
  .post-meta span { display: flex; align-items: center; gap: 5px; }
  
  .post-content p {
    margin-bottom: 20px;
  }
  
  .post-image-row {
    display: flex;
    gap: 20px;
    margin: 30px 0;
  }
  .post-image-row img {
    width: calc(50% - 10px);
    border-radius: 6px;
    height: 200px;
    object-fit: cover;
  }
  
  .post-content h3 {
    font-size: 22px;
    margin: 30px 0 15px;
  }

  .custom-blockquote {
    background-color: #2042e3;
    color: #fff;
    padding: 40px;
    border-radius: 6px;
    font-size: 18px;
    font-style: italic;
    margin: 30px 0;
    position: relative;
    line-height: 1.8;
  }
  .custom-blockquote::before {
    content: "\201C";
    font-size: 60px;
    position: absolute;
    top: 10px;
    left: 20px;
    opacity: 0.2;
    font-family: serif;
  }
  
  .custom-list {
    margin: 20px 0;
  }
  .custom-list li {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
  }
  .custom-list .num {
    background: #2042e3;
    color: #fff;
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    margin-right: 15px;
    font-size: 12px;
    font-weight: bold;
    flex-shrink: 0;
  }
  
  .tags-share-area {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
    padding: 20px 0;
    margin-top: 40px;
  }
  .tags-share-area .tags span { font-weight: 600; color: #081828; margin-right: 10px; }
  .tags-share-area .tags a { color: #7E8890; margin-right: 10px; font-size: 14px; }
  .tags-share-area .share span { font-weight: 600; color: #081828; margin-right: 10px; }

  /* Comments Section */
  .comments-section {
    margin-top: 50px;
  }
  .comments-section h3 {
    margin-bottom: 30px;
  }
  .comment-list li {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
    border-bottom: 1px solid #f2f2f2;
    padding-bottom: 20px;
  }
  .comment-list li.reply {
    margin-left: 60px;
  }
  .comment-avatar img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
  }
  .comment-info { flex-grow: 1; position: relative; }
  .comment-info h5 { font-size: 16px; margin-bottom: 2px; }
  .comment-info span.date { font-size: 12px; color: #999; }
  .comment-info p { margin-top: 10px; font-size: 14px; }
  .reply-btn {
    position: absolute;
    right: 0;
    top: 0;
    color: #2042e3;
    font-size: 13px;
    font-weight: 600;
  }

  /* Leave Comment Form */
  .leave-comment {
    margin-top: 50px;
  }
  .leave-comment h3 { margin-bottom: 25px; }
  .comment-form {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
  }
  .form-group { margin-bottom: 15px; }
  .form-group.full { grid-column: span 2; }
  .form-control {
    width: 100%;
    padding: 15px;
    border: 1px solid #eee;
    border-radius: 4px;
    font-size: 14px;
    background: #fcfcfc;
  }
  .form-control:focus { outline: none; border-color: #2042e3; }
  .btn-submit {
    background: #2042e3;
    color: #fff;
    border: none;
    padding: 12px 30px;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    display: inline-block;
  }
  .btn-submit:hover { background: #081828; }

  /* --- SIDEBAR --- */
  .sidebar-widget {
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    margin-bottom: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.02);
  }
  .widget-title {
    font-size: 18px;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
  }
  
  .search-form { display: flex; }
  .search-form input {
    flex-grow: 1;
    padding: 10px 15px;
    border: 1px solid #eee;
    border-radius: 4px 0 0 4px;
  }
  .search-form button {
    background: #2042e3;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 0 4px 4px 0;
    cursor: pointer;
  }
  
  .popular-posts-list li {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
  }
  .popular-posts-list img {
    width: 60px;
    height: 60px;
    border-radius: 4px;
    object-fit: cover;
  }
  .popular-posts-list h6 {
    font-size: 14px;
    line-height: 1.4;
    margin-bottom: 5px;
  }
  .popular-posts-list h6 a:hover { color: #2042e3; }
  .popular-posts-list span { font-size: 12px; color: #999; }
  
  .categories-list li {
    margin-bottom: 10px;
  }
  .categories-list a {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    color: #666;
  }
  .categories-list a:hover { color: #2042e3; }
  
  .tag-cloud a {
    display: inline-block;
    padding: 5px 12px;
    border: 1px solid #eee;
    border-radius: 4px;
    font-size: 13px;
    margin: 0 5px 10px 0;
    color: #666;
  }
  .tag-cloud a:hover { background: #2042e3; color: #fff; border-color: #2042e3; }

  /* --- FOOTER --- */
  .app-download-section {
    background: #fff;
    padding: 40px 0;
    border-bottom: 1px solid #eee;
  }
  .app-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .app-text h2 { font-size: 24px; margin-bottom: 10px; }
  .app-text p { font-size: 14px; color: #777; }
  .app-buttons a {
    display: inline-block;
    background: #2042e3;
    color: #fff;
    padding: 12px 25px;
    border-radius: 4px;
    margin-left: 10px;
    font-weight: 600;
    font-size: 14px;
  }
  
  .site-footer {
    background: #fff;
    padding: 60px 0 30px;
  }
  .footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 2fr;
    gap: 30px;
    margin-bottom: 40px;
  }
  @media(max-width: 768px){ .footer-grid { grid-template-columns: 1fr; } }
  .footer-logo { font-size: 24px; font-weight: bold; color: #2042e3; margin-bottom: 15px; }
  .footer-col h4 { font-size: 18px; margin-bottom: 20px; }
  .footer-col ul li { margin-bottom: 12px; font-size: 14px; color: #777; }
  .footer-col ul li a:hover { color: #2042e3; }
  .newsletter-form { display: flex; margin-top: 15px; }
  .newsletter-form input { flex-grow: 1; padding: 12px; border: 1px solid #eee; border-radius: 4px 0 0 4px; }
  .newsletter-form button { background: #2042e3; color: #fff; border: none; padding: 12px 20px; border-radius: 0 4px 4px 0; }
  
  .footer-bottom {
    border-top: 1px solid #eee;
    padding-top: 20px;
    text-align: center;
    font-size: 13px;
    color: #999;
  }
    </style>
<!-- Start Breadcrumb Area -->
    <section class="breadcrumb-area">
        <div class="container">
            <div class="breadcrumb-content">
                <h2>Blog</h2>
                <div class="breadcrumb-divider"></div>
                <p>Stay updated with the latest career advice, recruitment trends, resume writing tips, interview preparation guides, and job market insights to boost your professional growth.</p>
                <div class="breadcrumb-links">
                    <a href="{{ route('home') }}">Home</a>
                    <span>|</span>
                    <a href="{{ route('blog_1') }}">Blog</a>
                </div>
            </div>
        </div>
    </section>
    <!-- End Breadcrumb Area -->

   <div class="container">
  <div class="blog-layout">
    
    <main class="blog-main">
      <article>
        <img src="{{ asset('assets/images/blog/carrer.jpg') }}" alt="Continuous Learning for Career Growth" class="post-featured-img">

        <h2 class="post-title">Why Continuous Learning Is Essential for Career Growth</h2>

        <div class="post-meta">
          <span>&#128100; Admin</span>
          <span>&#128197; 01 Jul 2026</span>
          <span>&#128172; 3 Comments</span>
        </div>
        
        <div class="post-content">
          <p>In today's fast-changing job market, learning doesn't stop after graduation.
        Technology, business practices, and workplace expectations continue to evolve,
        making continuous learning one of the most valuable investments you can make in
        your career. Whether you're a student, a recent graduate, or an experienced
        professional, upgrading your skills helps you stay competitive, confident, and
        ready for new opportunities.</p>
          
          <div class="post-image-row">
            <img src="{{ asset('assets/images/blog/carrer2.jfif') }}" alt="Inline 1">
            <img src="{{ asset('assets/images/blog/carrer3.jfif') }}" alt="Inline 2">
          </div>
          
          <h3>Stay Relevant in a Changing Industry</h3>
          <p>Every industry is being transformed by new technologies such as artificial
        intelligence, cloud computing, automation, and data analytics. Professionals
        who continuously update their knowledge are better prepared to adapt to these
        changes and remain valuable to employers. Learning new tools and technologies
        keeps your skills current and improves your long-term career prospects.</p>
          
          <div class="custom-blockquote">
        "The beautiful thing about learning is that no one can take it away from you."
        <br>
        <span style="font-size:14px; font-style:normal; opacity:0.8; display:block; margin-top:15px;">
          — B.B. King
        </span>
      </div>
          
           <h3>Unlock Better Career Opportunities</h3>
      <p>
        Employers actively seek candidates who demonstrate a willingness to learn and
        grow. Earning certifications, attending workshops, completing online courses,
        and gaining practical experience can strengthen your resume and increase your
        chances of receiving promotions, salary increases, and leadership
        responsibilities.
      </p>
          
        <ul class="custom-list">
        <li><span class="num">1</span> Learn new technical and soft skills regularly.</li>
        <li><span class="num">2</span> Stay updated with industry trends and innovations.</li>
        <li><span class="num">3</span> Improve your chances of promotions and better job opportunities.</li>
        <li><span class="num">4</span> Increase confidence by solving new challenges.</li>
        <li><span class="num">5</span> Develop a mindset of lifelong personal and professional growth.</li>
        </ul>
          
           <h3>Ways to Continue Learning</h3>
      <p>
        There are many accessible ways to develop your skills. You can enroll in online
        courses, earn industry-recognized certifications, read books and blogs, attend
        webinars, contribute to real-world projects, or join professional communities.
        Even dedicating just 30 minutes a day to learning can have a significant impact
        over time.
      </p>
        </div>
        
         <div class="tags-share-area">
      <div class="tags">
        <span>Tags:</span>
        <a href="#">Career</a>
        <a href="#">Learning</a>
        <a href="#">Skills</a>
      </div>
      </article>

      <section class="comments-section">
  <h3>3 Comments On This Post</h3>

  <ul class="comment-list">
    <li>
      <div class="comment-avatar">
        <img src="{{ asset('assets/images/blog/1.jfif') }}" alt="Emily Carter">
      </div>
      <div class="comment-info">
        <h5>Emily Carter</h5>
        <span class="date">05 Jul 2026</span>
        
        <p>
          This was a very motivating read! I recently started taking online courses in
          data analytics, and I can already see how learning new skills is opening up
          more career opportunities for me.
        </p>
      </div>
    </li>

    <li class="reply">
      <div class="comment-avatar">
        <img src="{{ asset('assets/images/blog/2.jfif') }}" alt="Daniel Brooks">
      </div>
      <div class="comment-info">
        <h5>Daniel Brooks</h5>
        <span class="date">05 Jul 2026</span>
        
        <p>
          I completely agree. Continuous learning has helped me stay updated with new
          technologies in my field. Even spending 30 minutes a day learning something
          new makes a big difference over time.
        </p>
      </div>
    </li>

    <li>
      <div class="comment-avatar">
        <img src="{{ asset('assets/images/blog/3.jfif') }}" alt="Sophia Martinez">
      </div>
      <div class="comment-info">
        <h5>Sophia Martinez</h5>
        <span class="date">06 Jul 2026</span>
       
        <p>
          Great article! I especially liked the section about adaptability. Employers
          really value people who are willing to learn and grow, regardless of their
          experience level.
        </p>
      </div>
    </li>
  </ul>
</section>

    </main>

    <aside class="sidebar">
      
      <div class="sidebar-widget">
        <h4 class="widget-title">Popular Posts</h4>
        <ul class="popular-posts-list">
          <li>
            <img src="{{ asset('assets/images/blog/blog-1.jpg') }}" alt="Thumb">
            <div>
              <h6><a href="{{ route('blog_1') }}">Why Continuous Learning Is Essential for Career Growth</a></h6>
              <span>01 Jun 2026</span>
            </div>
          </li>
          <li>
            <img src="{{ asset('assets/images/blog/blog-2.jpg') }}" alt="Thumb">
            <div>
              <h6><a href="{{ route('blog_2') }}">How to build an ATS friendly resume</a></h6>
              <span>02 Jul 2026</span>
            </div>
          </li>
          <li>
            <img src="{{ asset('assets/images/blog/blog-3.jpg') }}" alt="Thumb">
            <div>
              <h6><a href="{{ route('blog_3') }}">Top 5 Tips to Ace Your Next Job Interview</a></h6>
              <span>03 Jul 2026</span>
            </div>
          </li>
        </ul>
    </div>

    </aside>
  </div>
</div>
  
@endsection