@extends('layouts.HomeMaster')

@section('content')
    <section class="section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8 col-12">
                    <!-- Reusing the modal's styling class for consistency -->
                    <div class="login-modal-main" style="background: #fff; padding: 40px;border-radius: 8px; box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.08);">
                        <div class="heading text-center">
                            <h3>Verify Your Email</h3><br>
                            <p>We have sent a verification code to your email address.<br>Please enter the digits below to continue.</p>
                        </div>
                        
                        <form action="{{ route('verify') }}" method="POST">
                            @csrf
                            
                            <div class="form-group mt-4">
                            <input type="hidden" name="email" value="{{ old('email', session('email')) }}">

                                <!-- Digit Box Setup -->
                                <input
                                type="text"
                                name="otp"
                                id="otp"
                                class="form-control"
                                placeholder="------"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                title="Please enter exactly 6 digits"
                                style="font-size: 28px; text-align: center; letter-spacing: 12px; font-weight: bold;"
                                required>
                                @error('otp')
                                <div class="text-danger mt-2 text-center" style="font-weight: 500;">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div class="form-group mb-4 mt-4 button">
                                <button type="submit" class="btn" style="width: 100%;">Verify Email</button>
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            <form action="{{ route('resend.otp') }}" method="POST">
                                @csrf
                                <input type="hidden" name="email" value="{{ old('email', session('email')) }}">
                                <p class="text-muted">Didn't receive the code? 
                                    <button type="submit" class="btn btn-link p-0" style="vertical-align: baseline;">Resend OTP</button>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection