@extends('layouts.AdminMaster')

@section('content')

        <div class="container">
          <div class="page-inner">

            <!-- Page Header -->
            <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
              <div>
                <h3 class="fw-bold mb-3">Job Portal Dashboard</h3>
                <h6 class="op-7 mb-2">Overview of jobs, applications & employers</h6>
              </div>
              
            </div>

            <!-- Stats Cards -->
            <div class="row">
              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div class="icon-big text-center icon-primary bubble-shadow-small">
                          <a href="{{ route('admin.manageJob') }}"><i class="fas fa-briefcase"></i></a>
                        </div>
                      </div>
                      <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                          <p class="card-category">Active Jobs</p>
                          <h4 class="card-title">{{ number_format($activeJobs) }}</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-6 col-md-3">
              <a href="{{ route('admin.applications') }}" class="text-decoration-none">
                  <div class="card card-stats card-round">
                    <div class="card-body">
                      <div class="row align-items-center">
                        <div class="col-icon">
                          <div class="icon-big text-center icon-info bubble-shadow-small">
                            <i class="fas fa-file-alt"></i>
                          </div>
                        </div>
                        <div class="col col-stats ms-3 ms-sm-0">
                          <div class="numbers">
                            <p class="card-category">Applications</p>
                            <h4 class="card-title">{{ number_format($totalApplications) }}</h4>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
              </a>
          </div>

              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div class="icon-big text-center icon-success bubble-shadow-small">
                          <a href="{{ route('admin.employer_index') }}"><i class="fas fa-building"></i></a>
                        </div>
                      </div>
                      <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                          <p class="card-category">Employers</p>
                          <h4 class="card-title">{{ number_format($activeEmployers) }}</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                  <div class="card-body">
                    <div class="row align-items-center">
                      <div class="col-icon">
                        <div class="icon-big text-center icon-secondary bubble-shadow-small">
                          <a href="{{ route('admin.employee_index') }}"><i class="fas fa-users"></i></a>
                        </div>
                      </div>
                      <div class="col col-stats ms-3 ms-sm-0">
                        <div class="numbers">
                          <p class="card-category">Employees</p>
                          <h4 class="card-title">{{ number_format($activeUsers) }}</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- AI Subscriptions Highlights Banner -->
            <div class="row mb-4">
              <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
                  <div class="card-body p-4 text-white d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                      <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 1.4rem;">
                        <i class="fas fa-crown"></i>
                      </div>
                      <div>
                        <h5 class="fw-bold mb-1 text-white">Candidate AI Subscriptions Overview</h5>
                        <p class="mb-0 text-white-50 small">
                          Active Pro Subscribers: <strong class="text-warning">{{ number_format($activeSubscriptions ?? 0) }}</strong> | Total Revenue Generated: <strong class="text-success">₹{{ number_format($totalSubscriptionRevenue ?? 0, 2) }}</strong>
                        </p>
                      </div>
                    </div>
                    <div>
                      <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-warning px-4 py-2 rounded-pill fw-bold text-dark shadow-sm">
                        <i class="fas fa-list me-1"></i> Manage Subscriptions
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Charts Row -->
            <div class="row">
              <div class="col-md-8">
                <div class="card card-round">
                  <div class="card-header">
                    <div class="card-head-row">
                      <div class="card-title">Applications Overview</div>
                      <div class="card-tools d-flex align-items-center gap-2">
                        <span class="badge bg-primary text-white px-2 py-1 small">Year {{ now()->year }}</span>
                        <a href="{{ route('admin.applicationsReports') }}" class="btn btn-label-success btn-round btn-sm">
                          <span class="btn-label"><i class="fa fa-chart-line"></i></span> Reports
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="chart-container" style="min-height: 375px">
                      <canvas id="statisticsChart"></canvas>
                    </div>
                  </div>
                </div>
              </div>
              

              <div class="col-md-4">
                <div class="card card-primary card-round">
                  <div class="card-header">
                    <div class="card-head-row">
                      <div class="card-title">Jobs This Month</div>
                    </div>
                    <div class="card-category">{{ $currentMonthName }}</div>
                  </div>
                  <div class="card-body pb-0">
                    <div class="mb-4 mt-2">
                      <h1>{{ number_format($jobsThisMonth) }}</h1>
                    </div>
                    <div class="pull-in">
                      <canvas id="dailySalesChart"></canvas>
                    </div>
                  </div>
                </div>

                <div class="card card-round">
                  <div class="card-body pb-0">
                    <div class="h1 fw-bold float-end {{ $applicationsGrowth >= 0 ? 'text-primary' : 'text-danger' }}">
                      {{ $applicationsGrowth >= 0 ? '+' : '' }}{{ $applicationsGrowth }}%
                    </div>
                    <h2 class="mb-2">{{ number_format($applicationsToday) }}</h2>
                    <p class="text-muted">New applications today</p>
                    <div class="pull-in sparkline-demo">
                      <div id="lineChart"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Recent Jobs + Recent Applications -->
            <div class="row">
              <!-- Recent Jobs -->
              <div class="col-md-6">
    <div class="card card-round">
        <div class="card-header">
            <div class="card-head-row card-tools-still-right">
                <div class="card-title">Recent Job Postings</div>
                <div class="card-tools">
                    <a href="{{ route('admin.manageJob') }}" class="btn btn-sm btn-label-primary">View All</a>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-items-center mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th class="text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $job)
                            <tr>
                                <td>
                                    <strong>{{ $job->job_title }}</strong><br>
                                    <small class="text-muted">
                                        {{ $job->employment_type }}
                                        @if($job->location)
                                            | {{ $job->location->name }}
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <strong>{{ $job->employer->company_name ?? 'N/A' }}</strong>
                                </td>
                                <td class="text-end">
                                    @if($job->status === 'Active' || $job->status === 'Approved')
                                        <span class="badge badge-success">Active</span>
                                    @elseif($job->status === 'Pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($job->status === 'Expired')
                                        <span class="badge badge-danger">Expired</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $job->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    No job postings found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

              <div class="col-md-6">
                <div class="card card-round">
                  <div class="card-header">
                    <div class="card-head-row card-tools-still-right">
                      <div class="card-title">Recent Applications</div>
                      <div class="card-tools">
                        <a href="{{ route('admin.applications') }}" class="btn btn-sm btn-label-primary">View All</a>
                      </div>
                    </div>
                  </div>
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                          <tr>
                            <th>Candidate</th>
                            <th>Position</th>
                            <th class="text-end">Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          @forelse($recentApplications as $application)
                              @php
                                  $name = $application->employee->full_name ?? 'N/A';
                                  $initials = collect(explode(' ', $name))->map(fn($seg) => mb_substr($seg, 0, 1))->take(2)->implode('');
                                  $status = $application->application_status ?? 'Pending';
                                  $lowerStatus = strtolower($status);
                              @endphp
                              <tr>
                                <td>
                                  <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                      <span class="avatar-title rounded-circle bg-primary">{{ strtoupper($initials ?: 'U') }}</span>
                                    </div>
                                    <div>
                                      <strong>{{ $name }}</strong><br>
                                      <small class="text-muted">{{ optional($application->applied_date)->diffForHumans() ?? 'N/A' }}</small>
                                    </div>
                                  </div>
                                </td>
                                <td>{{ $application->job->job_title ?? 'N/A' }}</td>
                                <td class="text-end">
                                  @if($lowerStatus === 'approved' || $lowerStatus === 'accepted' || $lowerStatus === 'hired')
                                      <span class="badge badge-success">Offer Issued</span>
                                  @elseif($lowerStatus === 'pending')
                                      <span class="badge badge-warning text-dark">Application Received</span>
                                  @elseif($lowerStatus === 'reviewed')
                                      <span class="badge badge-info">Under Review</span>
                                  @elseif($lowerStatus === 'interview')
                                      <span class="badge badge-primary">Interview Stage</span>
                                  @elseif($lowerStatus === 'rejected')
                                      <span class="badge badge-danger">Application Closed(Rejected)</span>
                                  @else
                                      <span class="badge badge-secondary">{{ $application->status_label }}</span>
                                  @endif
                                </td>
                              </tr>
                          @empty
                              <tr>
                                  <td colspan="3" class="text-center py-4 text-muted">
                                      No recent applications found.
                                  </td>
                              </tr>
                          @endforelse
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Scheduled Interviews Card for Admin Dashboard (Requirement 3) -->
              <div class="col-12 mt-4">
                <div class="card card-round shadow-sm">
                  <div class="card-header">
                    <div class="card-head-row card-tools-still-right">
                      <div class="card-title">
                        <i class="fas fa-calendar-check text-primary me-2"></i> Scheduled Interviews
                      </div>
                      <div class="card-tools">
                        <span class="badge bg-primary text-white me-2">Total: {{ number_format($totalInterviews) }}</span>
                        <a href="{{ route('admin.interview_index') }}" class="btn btn-sm btn-label-primary">View All Interviews</a>
                      </div>
                    </div>
                  </div>
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                          <tr>
                            <th>Candidate</th>
                            <th>Job & Recruiter</th>
                            <th>Date & Time</th>
                            <th>Mode</th>
                            <th class="text-end pe-4">Candidate Response</th>
                          </tr>
                        </thead>
                        <tbody>
                          @forelse($recentInterviews as $interview)
                            @php
                                $candidateName = $interview->application->employee->full_name ?? 'N/A';
                                $initials = collect(explode(' ', $candidateName))->map(fn($seg) => mb_substr($seg, 0, 1))->take(2)->implode('');
                                $response = $interview->candidate_response ?? 'Pending';
                            @endphp
                            <tr>
                              <td>
                                <div class="d-flex align-items-center">
                                  <div class="avatar avatar-sm me-2">
                                    <span class="avatar-title rounded-circle bg-info">{{ strtoupper($initials ?: 'C') }}</span>
                                  </div>
                                  <div>
                                    <strong>{{ $candidateName }}</strong><br>
                                    <small class="text-muted">{{ $interview->application->employee->email ?? '' }}</small>
                                  </div>
                                </div>
                              </td>
                              <td>
                                <strong>{{ $interview->application->job->job_title ?? 'N/A' }}</strong><br>
                                <small class="text-muted">{{ $interview->application->job->employer->company_name ?? '' }}</small>
                              </td>
                              <td>
                                <div><i class="fas fa-calendar-day text-muted me-1"></i> {{ \Carbon\Carbon::parse($interview->interview_date)->format('M d, Y') }}</div>
                                <small class="text-muted"><i class="fas fa-clock text-muted me-1"></i> {{ \Carbon\Carbon::parse($interview->interview_time)->format('h:i A') }}</small>
                              </td>
                              <td>
                                <span class="badge bg-secondary">{{ ucfirst($interview->interview_mode) }}</span>
                                @if($interview->interview_link && filter_var($interview->interview_link, FILTER_VALIDATE_URL))
                                  <a href="{{ $interview->interview_link }}" target="_blank" class="small d-block text-primary text-truncate" style="max-width: 140px;">Join Link</a>
                                @endif
                              </td>
                              <td class="text-end pe-4">
                                @if($response === 'Accepted')
                                  <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i> Accepted
                                  </span>
                                @elseif($response === 'Rejected')
                                  <span class="badge bg-danger">
                                    <i class="fas fa-times-circle me-1"></i> Declined
                                  </span>
                                @else
                                  <span class="badge bg-light text-muted border">
                                    <i class="fas fa-hourglass-half me-1"></i> Awaiting Response
                                  </span>
                                @endif
                              </td>
                            </tr>
                          @empty
                            <tr>
                              <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-calendar-times fs-3 d-block mb-2 text-secondary"></i>
                                No scheduled interviews yet.
                              </td>
                            </tr>
                          @endforelse
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>

          </div>
        </div>

@endsection

@section('scripts')
<script>
  $(document).ready(function() {
    // 1. Live Applications Overview Graph
    var ctx = document.getElementById('statisticsChart');
    if (ctx) {
      var statisticsChart = new Chart(ctx.getContext('2d'), {
        type: 'line',
        data: {
          labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
          datasets: [
            {
              label: "Applications Received",
              borderColor: '#177dff',
              pointBackgroundColor: 'rgba(23, 125, 255, 0.9)',
              pointRadius: 4,
              pointHoverRadius: 6,
              backgroundColor: 'rgba(23, 125, 255, 0.15)',
              legendColor: '#177dff',
              fill: true,
              borderWidth: 2.5,
              data: @json($chartMonthlyApplications)
            },
            {
              label: "Shortlisted / Interviews",
              borderColor: '#2bb930',
              pointBackgroundColor: 'rgba(43, 185, 48, 0.9)',
              pointRadius: 4,
              pointHoverRadius: 6,
              backgroundColor: 'rgba(43, 185, 48, 0.15)',
              legendColor: '#2bb930',
              fill: true,
              borderWidth: 2.5,
              data: @json($chartMonthlyShortlisted)
            },
            {
              label: "Jobs Posted",
              borderColor: '#fdaf4b',
              pointBackgroundColor: 'rgba(253, 175, 75, 0.9)',
              pointRadius: 4,
              pointHoverRadius: 6,
              backgroundColor: 'rgba(253, 175, 75, 0.15)',
              legendColor: '#fdaf4b',
              fill: true,
              borderWidth: 2.5,
              data: @json($chartMonthlyJobs)
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          legend: {
            display: true,
            position: 'top',
            labels: {
              fontColor: '#495057',
              usePointStyle: true,
              padding: 15
            }
          },
          tooltips: {
            bodySpacing: 4,
            mode: "nearest",
            intersect: 0,
            position: "nearest",
            xPadding: 10,
            yPadding: 10,
            caretPadding: 10
          },
          layout: {
            padding: { left: 5, right: 5, top: 15, bottom: 15 }
          },
          scales: {
            yAxes: [{
              ticks: {
                fontStyle: "500",
                beginAtZero: true,
                precision: 0,
                maxTicksLimit: 6,
                padding: 10
              },
              gridLines: {
                drawTicks: false,
                display: true,
                color: 'rgba(0,0,0,0.05)'
              }
            }],
            xAxes: [{
              gridLines: {
                zeroLineColor: "transparent",
                display: false
              },
              ticks: {
                padding: 10,
                fontStyle: "500"
              }
            }]
          }
        }
      });
    }

    // 2. Jobs This Month Mini Trend Chart
    var salesCtx = document.getElementById('dailySalesChart');
    if (salesCtx) {
      new Chart(salesCtx.getContext('2d'), {
        type: 'line',
        data: {
          labels: @json($jobsMonthlyTrendLabels),
          datasets: [{
            label: "Jobs Posted",
            fill: true,
            backgroundColor: "rgba(255,255,255,0.25)",
            borderColor: "#ffffff",
            borderWidth: 2,
            pointBorderColor: "#ffffff",
            pointBackgroundColor: "#ffffff",
            pointBorderWidth: 1,
            pointRadius: 3,
            pointHoverRadius: 5,
            data: @json($jobsMonthlyTrendData)
          }]
        },
        options: {
          maintainAspectRatio: false,
          legend: {
            display: false
          },
          tooltips: {
            callbacks: {
              label: function(tooltipItem) {
                return tooltipItem.yLabel + " jobs";
              }
            }
          },
          scales: {
            yAxes: [{
              display: false,
              ticks: {
                beginAtZero: true
              },
              gridLines: {
                display: false
              }
            }],
            xAxes: [{
              display: true,
              gridLines: {
                display: false,
                zeroLineColor: "transparent"
              },
              ticks: {
                fontColor: "rgba(255,255,255,0.75)",
                fontSize: 10
              }
            }]
          }
        }
      });
    }

    // 3. New Applications Today Sparkline (Last 7 Days)
    var sparklineElem = $("#lineChart");
    if (sparklineElem.length) {
      var sparklineData = @json($sparkline7Days);
      sparklineElem.sparkline(sparklineData, {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2.5",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
        spotColor: "#177dff",
        minSpotColor: "#f3545d",
        maxSpotColor: "#2bb930",
        highlightSpotColor: "#177dff",
        highlightLineColor: "#177dff",
        tooltipFormat: '@{{offset:offset}}: @{{y}} applications',
        tooltipValueLookups: {
          'offset': @json($sparklineDates)
        }
      });
    }
  });
</script>
@endsection