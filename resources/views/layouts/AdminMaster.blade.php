<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>JobPortal Admin - Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('Admin/assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />
    
    <!-- Fonts and icons -->
    <script src="{{ asset('Admin/assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["{{ asset('Admin/assets/css/fonts.min.css') }}"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('Admin/assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('Admin/assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('Admin/assets/css/kaiadmin.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('Admin/assets/css/demo.css') }}" />
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <div class="logo-header" data-background-color="dark">
            <a href="{{ route('adminHome') }}" class="logo">
              <img
                src="{{ asset('Admin/assets/img/kaiadmin/logo_light.svg') }}"
                alt="JobPortal Admin"
                class="navbar-brand"
                height="20"
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
        </div>

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">

              <!-- Dashboard -->
              <li class="nav-item">
                <a href="{{ route('adminHome') }}">
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                </a>
              </li>

              <!-- Jobs -->
              <li class="nav-item">
                <a href="{{ route('admin.manageJob') }}">
                  <i class="fas fa-briefcase"></i>
                  <p>Live Jobs</p>
                  
                </a>
                
              </li>

              <!-- Applications -->
              <li class="nav-item">
                <a href="{{ route('admin.applications') }}">
                  <i class="fas fa-file-alt"></i>
                  <p>Applications</p>
                  
                </a>
                
              </li>

              <!-- Employers -->
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#employers">
                  <i class="fas fa-building"></i>
                  <p>Employers</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="employers">
                  <ul class="nav nav-collapse">
                    <li>
                      <a href="{{ route('admin.employer_index') }}">
                        <span class="sub-item">All Employers</span>
                      </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.employers.pending') }}">
                          <span class="sub-item">Pending Verification</span>
                        </a>
                      </li>
                  </ul>
                </div>
              </li>

              <!-- Candidates / Job Seekers -->
              <li class="nav-item">
                <a href="{{ route('admin.employee_index') }}">
                  <i class="fas fa-users"></i>
                  <p>All Candidates</p>
                </a>
              </li>

              <!-- Category Management -->
              <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#categoryManagement">
                      <i class="fas fa-tags"></i>
                      <p>Category Management</p>
                      <span class="caret"></span>
                  </a>

                  <div class="collapse" id="categoryManagement">
                      <ul class="nav nav-collapse">
                          <li>
                              <a href="{{ route('admin.category.index') }}">
                                  <span class="sub-item">Manage Categories</span>
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('admin.subcategory.index') }}">
                                  <span class="sub-item">Manage Subcategories</span>
                              </a>
                          </li>
                      </ul>
                  </div>
              </li>
              
              <!-- Location Management -->
              <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#locationManagement">
                      <i class="fas fa-map-marked-alt"></i>
                      <p>Location Management</p>
                      <span class="caret"></span>
                  </a>

                  <div class="collapse" id="locationManagement">
                      <ul class="nav nav-collapse">
                          <li>
                              <a href="{{ route('admin.district.index') }}">
                                  <span class="sub-item">District Registration</span>
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('admin.location.index') }}">
                                  <span class="sub-item">Location Registration</span>
                              </a>
                          </li>
                      </ul>
                  </div>
              </li>
              <!-- Skills -->
              <li class="nav-item">
              <a href="{{ route('admin.interview_index') }}">
                  <i class="fas fa-calendar-check"></i>
                  <p>Interviews</p>
              </a>
          </li>

              <!-- AI Subscriptions -->
              <li class="nav-item {{ request()->routeIs('admin.subscriptions.index') ? 'active' : '' }}">
                <a href="{{ route('admin.subscriptions.index') }}">
                  <i class="fas fa-crown text-warning"></i>
                  <p>AI Subscriptions</p>
                </a>
              </li>

              <!-- Locations -->
              <li class="nav-item">
                <a href="{{ route('admin.queries.index') }}">
                    <i class="fas fa-envelope"></i>
                    <p>Queries</p>
                </a>
              </li>

              <!-- Reports -->
              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#reports">
                  <i class="far fa-chart-bar"></i>
                  <p>Reports</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="reports">
                  <ul class="nav nav-collapse">
                    <li>
                     <a href="{{ route('admin.jobReport') }}">
                        <span class="sub-item">Job Posting Report</span>
                    </a>
                    </li>
                    <li>
                      <a href="{{ route('admin.employerReport') }}">
                        <span class="sub-item">Employer Report</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{ route('admin.employeeReport') }}">
                        <span class="sub-item">Employee Report</span>
                      </a>
                    </li>
                    <li>
                      
                    </li>
                  </ul>
                </div>
              </li>

              <!-- Settings -->
              

            </ul>
          </div>
        </div>
      </div>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <div class="logo-header" data-background-color="dark">
              <a href="{{ route('adminHome') }}" class="logo">
                <img
                  src="{{ asset('Admin/assets/img/kaiadmin/logo_light.svg') }}"
                  alt="JobPortal Admin"
                  class="navbar-brand"
                  height="20"
                />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
          </div>

          <!-- Navbar Header -->
          <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
            <div class="container-fluid">
              <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <button type="submit" class="btn btn-search pe-1">
                      <i class="fa fa-search search-icon"></i>
                    </button>
                  </div>
                  <input type="text" placeholder="Search jobs, candidates, companies..." class="form-control" />
                </div>
              </nav>
        <!-- Topbar Right Side -->
              <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">

                <!-- Mobile Search -->
                <li class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none">
                  <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
                    <i class="fa fa-search"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-search animated fadeIn">
                    <form class="navbar-left navbar-form nav-search">
                      <div class="input-group">
                        <input type="text" placeholder="Search ..." class="form-control" />
                      </div>
                    </form>
                  </ul>
                </li>

                <!-- Messages -->
                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button" data-bs-toggle="dropdown">
                    <i class="fa fa-envelope"></i>
                  </a>
                  <ul class="dropdown-menu messages-notif-box animated fadeIn" aria-labelledby="messageDropdown">
                    <li>
                      <div class="dropdown-title d-flex justify-content-between align-items-center">
                        Messages
                        <a href="#" class="small">Mark all as read</a>
                      </div>
                    </li>
                    <li>
                      <div class="message-notif-scroll scrollbar-outer">
                        <div class="notif-center">
                          <a href="#">
                            <div class="notif-img">
                              <img src="{{ asset('Admin/assets/img/jm_denis.jpg') }}" alt="Img Profile" />
                            </div>
                            <div class="notif-content">
                              <span class="subject">TechCorp HR</span>
                              <span class="block">New job posting needs approval</span>
                              <span class="time">5 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-img">
                              <img src="{{ asset('Admin/assets/img/chadengle.jpg') }}" alt="Img Profile" />
                            </div>
                            <div class="notif-content">
                              <span class="subject">Sarah Johnson</span>
                              <span class="block">Application status inquiry</span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                        </div>
                      </div>
                    </li>
                    <li>
                      <a class="see-all" href="javascript:void(0);">See all messages <i class="fa fa-angle-right"></i></a>
                    </li>
                  </ul>
                </li>

                <!-- Notifications -->
                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
                    <i class="fa fa-bell"></i>
                    <span class="notification">5</span>
                  </a>
                  <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                    <li>
                      <div class="dropdown-title">You have 5 new notifications</div>
                    </li>
                    <li>
                      <div class="notif-scroll scrollbar-outer">
                        <div class="notif-center">
                          <a href="#">
                            <div class="notif-icon notif-primary">
                              <i class="fas fa-briefcase"></i>
                            </div>
                            <div class="notif-content">
                              <span class="block">3 new jobs pending approval</span>
                              <span class="time">5 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-icon notif-success">
                              <i class="fas fa-user-check"></i>
                            </div>
                            <div class="notif-content">
                              <span class="block">New employer registered</span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-icon notif-danger">
                              <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="notif-content">
                              <span class="block">Job expired: Senior Developer</span>
                              <span class="time">1 hour ago</span>
                            </div>
                          </a>
                        </div>
                      </div>
                    </li>
                    <li>
                      <a class="see-all" href="javascript:void(0);">See all notifications <i class="fa fa-angle-right"></i></a>
                    </li>
                  </ul>
                </li>

                <!-- User Profile -->
                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm">
                      <img src="{{ asset('Admin/assets/img/profile.jpg') }}" alt="..." class="avatar-img rounded-circle" />
                    </div>
                    <span class="profile-username">
                      <span class="fw-bold">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </span>
                  </a>
                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          <div class="avatar-lg">
                            <img src="{{ asset('Admin/assets/img/profile.jpg') }}" alt="image profile" class="avatar-img rounded" />
                          </div>
                          <div class="u-text">
                            <h4>{{ Auth::user()->name ?? 'Admin' }}</h4>
                            <p class="text-muted">{{ Auth::user()->email ?? 'admin@jobportal.com' }}</p>
                            
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">My Profile</a>  
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('logout') }}" 
                          onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                      </li>
                    </div>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>
          <!-- End Navbar -->
        </div>
              @yield('content')

        <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link" href="#">Help Center</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#">Documentation</a>
                </li>
              </ul>
            </nav>
            <div class="copyright">
              {{ date('Y') }}, JobPortal Admin &copy; All rights reserved
            </div>
          </div>
        </footer>
      </div>
    </div>

    <!-- Core JS Files -->
    <script src="{{ asset('Admin/assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/plugin/chart.js/chart.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/plugin/chart-circle/circles.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/plugin/jsvectormap/world.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/kaiadmin.min.js') }}"></script>
    <script src="{{ asset('Admin/assets/js/setting-demo.js') }}"></script>
    @if(!request()->routeIs('adminHome'))
      <script src="{{ asset('Admin/assets/js/demo.js') }}"></script>
      <script>
        if ($("#lineChart").length) {
          $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
            type: "line",
            height: "70",
            width: "100%",
            lineWidth: "2",
            lineColor: "#177dff",
            fillColor: "rgba(23, 125, 255, 0.14)",
          });
        }
      </script>
    @endif
@yield('scripts')
  </body>
</html> 