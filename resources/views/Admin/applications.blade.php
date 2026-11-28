@extends('layouts.AdminMaster')

@section('content')

<div class="container-fluid mt-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4" style="padding-top:70px">
        <h2 class="h3 text-gray-800">
            User Applications
        </h2>

        {{-- Status Filter --}}
        <form action="{{ route('admin.applications') }}"
              method="GET"
              class="form-inline">

            <select name="status"
                    class="form-control"
                    onchange="this.form.submit()">

                <option value="">All Pipeline Stages</option>
                @foreach(\App\Models\Application::getStages() as $key => $stage)
                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                        {{ $stage['label'] }}
                    </option>
                @endforeach

            </select>
        </form>
    </div>

    {{-- Applications Table Card --}}
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Applications Directory
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover w-100">

                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>User Details</th>
                            <th>Job & Employer Details</th>
                            <th>Resume / CV</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($applications as $application)

                            <tr>
                                {{-- Serial Number --}}
                                <td class="align-middle">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- Employee / User Info --}}
                                <td class="align-middle">
                                    <div class="font-weight-bold">{{ $application->employee->full_name ?? 'N/A' }}</div>
                                    ID: {{ $application->employee_id }}</div>
                                    {{ $application->employee->email ?? 'N/A' }}</div><br>
                                    {{ $application->employee->phone ?? 'N/A' }}</div>
                                </td>

                                {{-- Job & Employer Info --}}
                                <td class="align-middle">
                                    <div class="font-weight-bold text-primary">{{ $application->job->job_title ?? 'N/A' }}</div>
                                    {{ $application->job->employer->company_name ?? 'N/A' }}</div> <br>
                                     Employer: {{ $application->job->employer->employer_name ?? 'N/A' }}</small>
                                </td>

                                {{-- Resume Link --}}
                                <td class="align-middle text-center">
                                    @php
                                        $resumePath = $application->employee?->resume;
                                    @endphp
                                    @if($resumePath)
                                        <a href="{{ asset('storage/' . $resumePath) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-info text-nowrap">
                                            <i class="fas fa-file-pdf"></i> View Resume
                                        </a>
                                    @else
                                        <span class="badge badge-secondary">Not Available</span>
                                    @endif
                                </td>

                                {{-- Date --}}
                                <td class="align-middle">
                                    {{ optional($application->applied_date)->format('d M Y, h:i A') ?? 'N/A' }}
                                </td>

                                {{-- Status Badge --}}
                                <td class="align-middle text-center">
                                    @php
                                        $status = strtolower($application->application_status);
                                    @endphp

                                    @if($status === 'accepted')
                                        <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Offer Issued</span>
                                    @elseif($status === 'pending')
                                        <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-inbox mr-1"></i> Application Received</span>
                                    @elseif($status === 'reviewed')
                                        <span class="badge badge-info px-2 py-1"><i class="fas fa-search mr-1"></i> Under Review</span>
                                    @elseif($status === 'interview')
                                        <span class="badge badge-primary px-2 py-1"><i class="fas fa-calendar-alt mr-1"></i> Interview Stage</span>
                                    @elseif($status === 'rejected')
                                        <span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Application Closed(Rejected)</span>
                                    @else
                                        <span class="badge badge-secondary px-2 py-1">{{ $application->status_label }}</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-folder-open fa-2x mb-2"></i>
                                    <br>
                                    No applications found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $applications->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>

        </div>

    </div>

</div>

@endsection