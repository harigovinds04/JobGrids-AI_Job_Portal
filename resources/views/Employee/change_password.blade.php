@extends('layouts.EmployeeMaster')

@section('content')
<div class="profile-page" style="padding-top: 3px;">
    <div class="profile-page pt-5 mt-4">
        <div class="profile-header">
            <div class="container">
                <div class="row">
                    
                </div>
            </div>
        </div>

        <div class="container py-4 py-lg-5">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="lni lni-checkmark-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <ul class="mb-0 ps-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('employee.password.update') }}">
                @csrf
                @method('PUT')

                <div class="profile-card mb-4">
                    <div class="profile-card-header">
                        <div class="section-icon">
                            <i class="lni lni-lock"></i>
                        </div>
                        <div>
                            <h5>Change Password</h5>
                            <small>Update your account password</small>
                        </div>
                    </div>

                    <div class="profile-card-body">
                        <div class="row g-4">
                            
                            <div class="col-12">

                                <label for="current_password" class="form-label">
                                    Current Password
                                    <span class="required">*</span>
                                </label>

                                <div class="input-group">
                                    <input
                                        type="password"
                                        id="current_password"
                                        name="current_password"
                                        class="form-control @error('current_password') is-invalid @enderror"
                                        placeholder="Enter your current password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary toggle-password"
                                        data-target="current_password"
                                        aria-label="Show password"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>

                                @error('current_password')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="col-md-6">

                                <label for="password" class="form-label">
                                    New Password
                                    <span class="required">*</span>
                                </label>

                                <div class="input-group">
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Enter your new password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary toggle-password"
                                        data-target="password"
                                        aria-label="Show password"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>

                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="form-text">
                                    Password must be at least 6 characters.
                                </div>

                            </div>

                            <div class="col-md-6">

                                <label for="password_confirmation" class="form-label">
                                    Confirm New Password
                                    <span class="required">*</span>
                                </label>

                                <div class="input-group">
                                    <input
                                        type="password"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        class="form-control"
                                        placeholder="Confirm your new password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary toggle-password"
                                        data-target="password_confirmation"
                                        aria-label="Show password"
                                    >
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                    <div class="form-actions d-flex justify-content-start gap-2">
                        <a href="{{ route('employee.profile') }}" class="btn btn-light border">
                            <i class="lni lni-close me-1"></i>
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="lni lni-lock me-1"></i>
                            Change Password
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection