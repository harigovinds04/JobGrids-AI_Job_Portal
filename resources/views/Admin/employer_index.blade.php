@extends('layouts.AdminMaster')

@section('title', 'Manage Employers')

@section('content')

<div class="container-fluid mt-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 text-gray-800">
            Employer Management
        </h2>

        {{-- Status Filter --}}
        <form action="{{ route('admin.employer_index') }}"
              method="GET"
              class="form-inline">

            <select name="status"
                    class="form-control"
                    onchange="this.form.submit()">

                <option value="">All Statuses</option>

                <option value="Pending"
                    {{ request('status') == 'Pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="Approved"
                    {{ request('status') == 'Approved' ? 'selected' : '' }}>
                    Approved
                </option>

                <option value="Rejected"
                    {{ request('status') == 'Rejected' ? 'selected' : '' }}>
                    Rejected
                </option>

            </select>
        </form>
    </div>


    {{-- Success Message --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show"
             role="alert">

            <strong>Success!</strong>
            {{ session('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Close">

                <span aria-hidden="true">&times;</span>

            </button>
        </div>

    @endif


    {{-- Error Message --}}
    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show"
             role="alert">

            <strong>Error!</strong>
            {{ session('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Close">

                <span aria-hidden="true">&times;</span>

            </button>
        </div>

    @endif


    {{-- Employer Table --}}
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Registered Employers
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover w-100">

                    <thead class="thead-dark">
                        <tr>

                            <th>#</th>
                            <th>Company <br>Name</th>
                            <th>Employer Name</th>
                            <th>Contact Information</th>
                            <th>Website</th>
                            <th>Registration Date</th>
                            <th>ID Proof</th>
                            <th>Status</th>
                
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($employers as $employer)

                            <tr>

                                {{-- Serial Number --}}
                                <td class="align-middle">
                                    {{ $loop->iteration }}
                                </td>


                                {{-- Company --}}
                                <td class="align-middle">
                                    {{ $employer->company_name }}
                                    
                                </td>


                                {{-- Employer Name --}}
                                <td class="align-middle">
                                    {{ $employer->employer_name }}
                                </td>


                                {{-- Contact --}}
                                <td class="align-middle">

                                    <div>
                                        <a href="mailto:{{ $employer->email }}">
                                            {{ $employer->email }}
                                        </a>
                                    </div>

                                    <small class="text-muted">
                                        {{ $employer->phone }}
                                    </small>

                                </td>

                                <td class="align-middle">
                                    @if($employer->website)
                                        <div>
                                            <a href="{{ str_starts_with($employer->website, 'http') ? $employer->website : 'https://' . $employer->website }}" target="_blank" class="small text-muted">
                                                <i class="fas fa-globe"></i> {{ $employer->website }}
                                            </a>
                                        </div>
                                    @endif
                                </td>


                                {{-- Registration Date --}}
                                <td class="align-middle">

                                    {{ \Carbon\Carbon::parse($employer->reg_date)
                                        ->format('d M Y, h:i A') }}

                                </td>


                                {{-- ID Proof --}}
                                <td class="align-middle text-center">

                                    @if($employer->id_proof)
                                        <a href="{{ asset('storage/' . $employer->id_proof) }}"
                                           target="_blank"
                                           class="btn btn-info btn-sm text-nowrap">
                                            <i class="fas fa-id-card"></i> View ID
                                        </a>
                                    @else
                                        <span class="badge badge-secondary">
                                            Not Provided
                                        </span>
                                    @endif

                                </td>


                                {{-- Status --}}
                                <td class="align-middle text-center">

                                    @if(strtolower($employer->status) === 'approved')

                                        <span class="badge badge-success">
                                            Approved
                                        </span>

                                    @elseif(strtolower($employer->status) === 'pending')

                                        <span class="badge badge-warning text-dark">
                                            Pending
                                        </span>

                                    @elseif(strtolower($employer->status) === 'rejected')

                                        <span class="badge badge-danger">
                                            Rejected
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            {{ $employer->status }}
                                        </span>

                                    @endif

                                </td>
        

                            </tr>

                        @empty

                            <tr>
                                {{-- Updated colspan to 8 to account for the new column --}}
                                <td colspan="8"
                                    class="text-center py-4 text-muted">

                                    <i class="fas fa-users fa-2x mb-2"></i>

                                    <br>

                                    No employers found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">

                {{ $employers
                    ->appends(request()->query())
                    ->links('pagination::bootstrap-4') }}

            </div>

        </div>

    </div>

</div>

@endsection