@extends('layouts.AdminMaster')

@section('content')
<div class="page-inner pt-5 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 text-gray-800 mb-1 pt-3">
                <b>Reject Job Listing</b>
            </h2>
            <p class="text-muted mb-0">
                Provide a reason for rejecting : <strong>{{ $job->job_title }}</strong>
            </p>
        </div>
        <a href="{{ route('admin.jobs.view', $job->job_id) }}" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to Job
        </a>
    </div>

    <div class="card shadow mb-4 border-left-danger">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-danger">
                <i class="fas fa-exclamation-triangle mr-2"></i> Rejection Details
            </h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.jobs.reject', $job->job_id) }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="form-group mb-4">
                    <label for="remarks" class="font-weight-bold text-dark">
                        Reason for Rejection <span class="text-danger">*</span>
                    </label>
                    <textarea name="remarks" id="remarks" class="form-control" rows="6" required minlength="5" placeholder="Please provide a reason. This will be sent to the employer's dashboard..."></textarea>
                    <small class="form-text text-muted mt-2">
                        <i class="fas fa-info-circle mr-1"></i> This feedback helps the employer understand what needs to be fixed.
                    </small>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.jobs.view', $job->job_id) }}" class="btn btn-light mr-2">Cancel</a>
                    <button type="submit" class="btn btn-danger shadow-sm">
                        <i class="fas fa-times mr-1"></i> Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection