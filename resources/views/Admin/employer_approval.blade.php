@extends('layouts.AdminMaster')

@section('title', 'Pending Employers')

@section('content')

<div class="container-fluid mt-4">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 text-gray-800">
            Pending Employers
        </h2>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Employer Table --}}
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Companies Requiring Verification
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
                            
                            <th>Registration Date</th>
                            <th>ID Proof</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pendingEmployers as $employer)

                            <tr>

                                {{-- Serial Number --}}
                                <td class="align-middle">
                                    {{ $loop->iteration }}
                                </td>

                               

                                {{-- Company --}}
                                <td class="align-middle">
                                    {{ $employer->company_name }}
                                    @if($employer->website)
                                        <div>
                                            <a href="{{ str_starts_with($employer->website, 'http') ? $employer->website : 'https://' . $employer->website }}" target="_blank" class="small text-muted">
                                                <i class="fas fa-globe"></i> {{ $employer->website }}
                                            </a>
                                        </div>
                                    @endif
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

                               

                                {{-- Registration Date --}}
                                <td class="align-middle">
                                    {{ $employer->reg_date ? \Carbon\Carbon::parse($employer->reg_date)->format('d M Y, h:i A') : '-' }}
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

                                {{-- Actions --}}
                                <td class="align-middle text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <form action="{{ route('admin.employer.approve', $employer->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm text-nowrap">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.employer.reject', $employer->id) }}" method="POST" class="m-0" onsubmit="return confirm('Are you sure you want to reject this company?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm text-nowrap">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </form>
                                    </div>
                                </td>
        
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <br>
                                    No pending employers found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination (If your pending employers query is paginated) --}}
            @if(method_exists($pendingEmployers, 'links'))
                <div class="d-flex justify-content-end mt-3">
                    {{ $pendingEmployers->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            @endif

        </div>

    </div>

</div>

@endsection