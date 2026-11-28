@extends('layouts.AdminMaster')

@section('content')

<div class="container-fluid mt-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 text-gray-800">
            Candidate Management
        </h2>

        {{-- Status Filter --}}
        <form action="{{ route('admin.employee_index') }}"
              method="GET"
              class="form-inline">

            <select name="status"
                    class="form-control"
                    onchange="this.form.submit()">

                <option value="">All Statuses</option>

                <option value="Active"
                    {{ request('status') == 'Active' ? 'selected' : '' }}>
                    Active
                </option>

                <option value="Pending"
                    {{ request('status') == 'Pending' ? 'selected' : '' }}>
                    Pending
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


    {{-- Employee Table --}}
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Registered Employees
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover w-100">

                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            
                            <th>Name</th>
                            <th>Contact Information</th>
                            <th>Registration Date</th>
                            <th class="text-center">Status</th>

                        </tr>
                    </thead>

                    <tbody>
                        @forelse($employees as $employee)
                            <tr>

                                {{-- Serial Number --}}
                                <td class="align-middle">
                                    {{ $loop->iteration }}
                                </td>

                               

                                {{-- Name --}}
                                <td class="align-middle font-weight-bold">
                                    {{ $employee->full_name }}
                                </td>

                                {{-- Contact Information --}}
                                <td class="align-middle">
                                    <div>
                                        <a href="mailto:{{ $employee->email }}">
                                            {{ $employee->email }}
                                        </a>
                                    </div>
                                    <small class="text-muted">
                                        {{ $employee->phone ?? 'N/A' }}
                                    </small>
                                </td>

                                {{-- Registration Date --}}
                                <td class="align-middle">
                                    {{ \Carbon\Carbon::parse($employee->created_at)->format('d M Y, h:i A') }}
                                </td>

                                {{-- Status --}}
                                <td class="align-middle text-center">
                                    @if(strtolower($employee->status) === 'active')
                                        <span class="badge badge-success">
                                            Active
                                        </span>
                                    @elseif(strtolower($employee->status) === 'pending')
                                        <span class="badge badge-warning text-dark">
                                            Pending
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            {{ $employee->status ?? 'Registered' }}
                                        </span>
                                    @endif
                                </td>


                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <br>
                                    No registered Employees found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $employees->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>

        </div>
    </div>
</div>
@endsection