@extends('layouts.EmployeeMaster')

@section('content')


<section class="breadcrumb-area">
    <div class="container">
        <div class="breadcrumb-content">
            <h2>Contact Us</h2>
            <div class="breadcrumb-divider"></div>
            <p>
                We're here to help! Whether you have a question, need support, or want to learn more about our
                services, our team is ready to assist you.
            </p>
        </div>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-card">
            <div class="contact-form">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('Employee.contact.store') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <input type="text"
                            name="name"
                            placeholder="Full Name"
                            value="{{ old('name',$employee->full_name ?? '') }}"
                            readonly>
                        <input type="text"
                            name="subject"
                            placeholder="Subject of Inquiry"
                            value="{{ old('subject') }}"
                            required>
                    </div>
                    <div class="form-row">
                        <input type="email"
                            name="email"
                            placeholder="Email Address"
                            value="{{ old('email',$employee->email ?? '') }}"
                            readonly>
                        <input type="tel"
                            name="phone"
                            placeholder="Contact Number"
                            value="{{ old('phone',$employee->phone ?? '') }}"
                            readonly>
                    </div>
                    <textarea name="message"
                            placeholder="Please provide details about your inquiry..."
                            required>{{ old('message') }}</textarea>
                    <button type="submit" class="submit-btn">
                        Submit Message
                    </button>
                </form>
            </div>

            <div class="contact-info">
                <h2>Contact Information</h2>
                <p>
                    Get in touch with us, and we'll respond as quickly as possible to ensure you have the
                    information and support you need.
                </p>
                <ul class="info-list">
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <span>+91 9876543210</span>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                        <span>jobgridadmin@gmail.com</span>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                        </svg>
                        <span>Kochi, Kerala, India</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection