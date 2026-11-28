@extends('layouts.EmployeeMaster')

@section('content')
<style>
    .checkout-hero-section {
        background: radial-gradient(circle at 50% 0%, #eff6ff 0%, #f8fafc 70%);
        padding: 50px 0 40px;
    }
    .checkout-card {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
    }
    .payment-tab-btn {
        transition: all 0.2s ease-in-out;
        border: 2px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        cursor: pointer;
    }
    .btn-check:checked + .payment-tab-btn {
        border-color: #2563eb !important;
        background: #eff6ff !important;
        color: #1d4ed8 !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
    }
</style>

<!-- Breadcrumbs Header -->
<div class="breadcrumbs overlay">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Complete Your AI Pro Subscription</h1>
                    <p>Upgrade to AI Career Pro for ₹{{ number_format($plan['amount'], 0) }}/month and unlock full AI recommendations, skill gap analysis, and 90-day roadmaps.</p>
                </div>
                <ul class="breadcrumb-nav">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('employee.subscription.index') }}">Subscription Plans</a></li>
                    <li>Checkout</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<div class="checkout-hero-section">
    <div class="container">
        <div class="row justify-content-center g-4">
            <!-- Left: Order Summary -->
            <div class="col-lg-5 col-md-6 order-2 order-lg-1">
                <div class="card checkout-card rounded-4 p-4 sticky-top" style="top: 100px;">
                    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom mb-3">
                        <h5 class="fw-bold mb-0 text-dark">Order Summary</h5>
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold">
                            <i class="fas fa-crown me-1"></i> PRO TIER
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary fw-semibold fs-5">{{ $plan['name'] }}</span>
                        <span class="fw-bold fs-4 text-primary">₹{{ number_format($plan['amount'], 2) }}</span>
                    </div>
                    <div class="text-muted small mb-3">
                        <i class="fas fa-clock me-1 text-primary"></i> Validity: {{ $plan['billing_cycle'] }}
                    </div>

                    <div class="bg-light p-3 rounded-3 mb-4 border">
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>Plan Fee (30 Days)</span>
                            <span>₹{{ number_format($plan['amount'], 2) }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span>GST / Taxes</span>
                            <span>₹0.00</span>
                        </div>
                        <hr class="my-2 text-muted opacity-25">
                        <div class="d-flex justify-content-between fw-bold text-dark fs-5 pt-1">
                            <span>Total Due</span>
                            <span class="text-primary">₹{{ number_format($plan['amount'], 2) }}</span>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 small text-uppercase text-muted" style="letter-spacing: 0.5px;">Immediately Unlocked:</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-4 small text-dark">
                        @foreach ($plan['features'] as $feature)
                            <li class="d-flex align-items-start">
                                <i class="fas fa-check-circle text-primary me-2 mt-1 fs-6"></i>
                                <span>{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="p-3 border rounded-3 bg-light text-muted small d-flex align-items-center">
                        <i class="fas fa-shield-alt fs-2 text-success me-3"></i>
                        <div>
                            <strong class="text-dark d-block">100% Risk-Free Guarantee</strong>
                            Instant activation.Renew anytime with zero hidden fees.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Payment Form -->
            <div class="col-lg-7 col-md-6 order-1 order-lg-2">
                <div class="card checkout-card rounded-4 p-4 p-md-5">
                    <div class="mb-4">
                        <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill fw-semibold small mb-2">Simulated Secure Gateway</span>
                        <h3 class="fw-bold text-dark mb-1">Select Payment Method</h3>
                        <p class="text-muted small">Choose your preferred payment method to activate your premium subscription instantly.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 shadow-sm py-2 px-3 mb-4">
                            <ul class="mb-0 small ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('employee.subscription.process') }}" method="POST" id="paymentForm">
                        @csrf

                        <!-- Payment Method Selector Tabs -->
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase" style="letter-spacing: 0.5px;">Choose Payment Channel</label>
                            <div class="row g-2">
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_card" value="card" checked onchange="togglePaymentFields()">
                                    <label class="payment-tab-btn w-100 py-3 rounded-3 text-center fw-semibold d-flex flex-column align-items-center gap-1" for="pay_card">
                                        <i class="fas fa-credit-card fs-4 mb-1"></i>
                                        <span class="small">Card</span>
                                    </label>
                                </div>
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="payment_method" id="pay_upi" value="upi" onchange="togglePaymentFields()">
                                    
                                </div>
                                
                            </div>
                        </div>

                        <!-- Card Fields -->
                        <div id="cardSection" class="payment-section">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-dark">Cardholder Name</label>
                                <input type="text" name="card_name" class="form-control py-2 px-3 rounded-3" value="{{ old('card_name', $employee->full_name) }}" placeholder="e.g. John Doe" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-dark">Card Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-credit-card text-muted"></i></span>
                                    <input type="text" name="card_number" class="form-control border-start-0 py-2 px-3 rounded-end-3" required placeholder="1234 5678 9012 3456" minlength="19">
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label class="form-label fw-semibold small text-dark">Expiration Date</label>
                                    <input type="text" name="card_expiry" class="form-control py-2 px-3 rounded-3" required placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small text-dark">CVV / CVC</label>
                                    <input type="password" name="card_cvv" class="form-control py-2 px-3 rounded-3" required placeholder="•••" maxlength="3">
                                </div>
                            </div>
                        </div>

                        

                        <!-- Candidate verification details -->
                        <div class="p-3 bg-light rounded-3 mb-4 small text-secondary border">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Subscriber Name:</span>
                                <strong class="text-dark">{{ $employee->full_name }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>Registered Email:</span>
                                <strong class="text-dark">{{ $employee->email }}</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Candidate Phone:</span>
                                <strong class="text-dark">{{ $employee->phone }}</strong>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow" style="background: #2563eb; font-size: 1.05rem;">
                            <i class="fas fa-lock me-2"></i> Pay ₹{{ number_format($plan['amount'], 2) }} Securely & Activate Pro
                        </button>

                        <div class="text-center mt-3 text-muted small">
                            <i class="fas fa-shield-alt text-success me-1"></i> End-to-end 256-bit SSL encrypted simulated checkout
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePaymentFields() {
    const selected = document.querySelector('input[name="payment_method"]:checked').value;
    document.getElementById('cardSection').classList.toggle('d-none', selected !== 'card');
    document.getElementById('upiSection').classList.toggle('d-none', selected !== 'upi');
    document.getElementById('netbankingSection').classList.toggle('d-none', selected !== 'netbanking');
}
</script>
@endsection
