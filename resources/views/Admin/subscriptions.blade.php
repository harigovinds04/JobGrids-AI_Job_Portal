@extends('layouts.AdminMaster')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">AI Candidate Subscriptions</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home">
                    <a href="{{ route('adminHome') }}">
                        <i class="icon-home"></i>
                    </a>
                </li>
                <li class="separator">
                    <i class="icon-arrow-right"></i>
                </li>
                <li class="nav-item">
                    <a href="#">Subscriptions</a>
                </li>
            </ul>
        </div>

        <!-- Metric Cards -->
        <div class="row">
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Total Subscribers</p>
                                    <h4 class="card-title">{{ number_format($totalSubscribers) }}</h4>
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
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-crown"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Active Pro Members</p>
                                    <h4 class="card-title text-success">{{ number_format($activeSubscribers) }}</h4>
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
                                <div class="icon-big text-center icon-warning bubble-shadow-small">
                                    <i class="fas fa-rupee-sign"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Total AI Revenue</p>
                                    <h4 class="card-title text-warning">₹{{ number_format($totalRevenue, 2) }}</h4>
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
                                    <i class="fas fa-history"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Expired Subscriptions</p>
                                    <h4 class="card-title">{{ number_format($expiredCount) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Table Card -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="card-title">All Candidate Subscription Transactions</div>
                            <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="d-flex align-items-center gap-2">
                                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search candidate, email, ID..." value="{{ request('search') }}">
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="">All Statuses</option>
                                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired Only</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm px-3">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search') || request('status'))
                                    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-secondary btn-sm">
                                        Reset
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0 table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th class="ps-4">Candidate</th>
                                        <th>Email</th>
                                        <th>Plan</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Transaction ID</th>
                                        <th>Validity Period</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($subscriptions as $sub)
                                        <tr>
                                            <td class="ps-4 fw-bold">
                                                {{ $sub->employee->full_name ?? 'Candidate #' . $sub->employee_id }}
                                            </td>
                                            <td>
                                                {{ $sub->employee->login->email ?? $sub->employee->email ?? 'N/A' }}
                                            </td>
                                            <td>
                                                <span class="badge bg-warning text-dark fw-bold">
                                                    {{ $sub->plan_name }}
                                                </span>
                                            </td>
                                            <td class="fw-bold text-success">
                                                ₹{{ number_format($sub->amount, 2) }}
                                            </td>
                                            <td>
                                                {{ $sub->payment_method }}
                                            </td>
                                            <td>
                                                <code>{{ $sub->payment_id }}</code>
                                            </td>
                                            <td class="small">
                                                <div>{{ $sub->starts_at->format('d M Y') }} - {{ $sub->expires_at->format('d M Y') }}</div>
                                                <span class="text-muted" style="font-size: 11px;">
                                                    @if($sub->is_active)
                                                        Expires {{ $sub->expires_at->diffForHumans() }}
                                                    @else
                                                        Expired {{ $sub->expires_at->diffForHumans() }}
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                @if($sub->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Expired</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5 text-muted">
                                                <i class="fas fa-receipt fa-2x mb-2 text-muted opacity-50 d-block"></i>
                                                No candidate subscriptions found matching your query.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($subscriptions->hasPages())
                            <div class="p-3 border-top d-flex justify-content-end">
                                {{ $subscriptions->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
