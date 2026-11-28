@extends('layouts.AdminMaster') 

@section('content')

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Query Details</h3>
            <p class="text-muted mb-0">
                Query #{{ $query->id }}
            </p>
        </div>
        <div>
            <a href="{{ route('admin.queries.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back to Queries
            </a>
        </div>
    </div>


    <div class="row">

        {{-- Query Information --}}
        <div class="col-lg-8">

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-white">
                    <h5 class="mb-0">Query Information</h5>
                </div>

                <div class="card-body">

                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label class="text-muted">Name</label>
                            <p class="fw-semibold">
                                {{ $query->name }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted">Email</label>
                            <p>
                                <a href="mailto:{{ $query->email }}">
                                    {{ $query->email }}
                                </a>
                            </p>
                        </div>

                    </div>


                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label class="text-muted">Phone</label>
                            <p>
                                <a href="tel:{{ $query->phone }}">
                                    {{ $query->phone }}
                                </a>
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted">Subject</label>
                            <p class="fw-semibold">
                                {{ $query->subject }}
                            </p>
                        </div>

                    </div>


                    <div class="mb-3">
                        <label class="text-muted">Message</label>

                        <div class="bg-light p-3 rounded">
                            {{ $query->message }}
                        </div>
                    </div>


                    <div class="row">

                        <div class="col-md-6">
                            <label class="text-muted">
                                Submitted At
                            </label>

                            <p>
                                {{ $query->created_at->format('d M Y, h:i A') }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <label class="text-muted">
                                Last Updated
                            </label>

                            <p>
                                {{ $query->updated_at->format('d M Y, h:i A') }}
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Status --}}
        <div class="col-lg-4">


            <div class="card shadow-sm border-0">

                <div class="card-header bg-white">
                    <h5 class="mb-0">Query Status</h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.queries.status', $query->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="mb-3">

                            <label class="form-label d-flex justify-content-between align-items-center">
                                <span>Status</span>
                                @if($query->status == 'Replied')
                                    <span class="badge bg-success">Replied</span>
                                @elseif($query->status == 'Closed')
                                    <span class="badge bg-secondary">Closed</span>
                                @else
                                    <span class="badge bg-light text-muted border">Unassigned</span>
                                @endif
                            </label>

                            <select name="status"
                                    class="form-select" required>

                                <option value="" disabled {{ !in_array($query->status, ['Replied', 'Closed']) ? 'selected' : '' }}>
                                    Select Status
                                </option>

                                <option value="Replied"
                                    {{ $query->status == 'Replied' ? 'selected' : '' }}>
                                    Replied
                                </option>

                                <option value="Closed"
                                    {{ $query->status == 'Closed' ? 'selected' : '' }}>
                                    Closed
                                </option>

                            </select>

                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            Update Status
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
