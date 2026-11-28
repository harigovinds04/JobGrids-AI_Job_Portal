<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Login;
use App\Models\Employee;
use App\Models\Employer;
use App\Models\Category;
use App\Models\Application;
use App\Models\Job;
use App\Models\ContactQuery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Interview;
use App\Models\Subscription;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EmployeeAuthController extends Controller
{
    private function currentEmployee(): ?Employee
    {
        return Auth::guard('employee')->user()?->employee 
            ?? (Auth::user()?->role === 'employee' ? Auth::user()->employee : null);
    }

    private function currentUser(): ?Login
    {
        return Auth::guard('employee')->user() 
            ?? (Auth::user()?->role === 'employee' ? Auth::user() : null);
    }

    public function index()
    {
        $categories = Category::active()->take(8)->get();
        $jobs = Job::with(['employer', 'location'])
                   ->active() 
                   ->latest()                  
                   ->paginate(10);
        
        $popularKeywords = Job::select('job_title', DB::raw('count(*) as total'))
            ->groupBy('job_title')
            ->orderByDesc('total')
            ->take(4)
            ->pluck('job_title');
            
        return view('Employee.employeeindex', compact('categories', 'jobs', 'popularKeywords'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:logins,email',
            'phone'     => 'required|unique:employees,phone',
            'password'  => 'required|min:6|confirmed',
        ]);

        $otp = rand(100000, 999999);

        DB::transaction(function () use ($request, $otp) {
            $login = Login::create([
                'email'             => $request->email,
                'password'          => $request->password, // Login model casts password => 'hashed'
                'role'              => 'employee',
                'status'            => 'inactive',
                'verification_code' => $otp,
                'code_expires_at'   => now()->addMinutes(5),
            ]);

            Employee::create([
                'login_id'  => $login->id,
                'full_name' => $request->full_name,
                'phone'     => $request->phone,
                'reg_date'  => now(),
            ]);
        });

        Mail::to($request->email)->send(new OtpMail($otp));

        return redirect()->route('verify.page')
            ->with('email', $request->email);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        $login = Login::where('email', $request->email)
            ->where('role', 'employee')
            ->first();

        if (!$login || $login->verification_code !== $request->otp) {
            return back()->withErrors([
                'otp' => 'Invalid OTP'
            ])->withInput();
        }

        if ($login->code_expires_at < now()) {
            return back()->withErrors([
                'otp' => 'OTP has expired.'
            ])->withInput();
        }
        
        $login->update([
            'status'            => 'active',
            'email_verified_at' => now(),
            'verification_code' => null,
            'code_expires_at'   => null,
        ]);

        return redirect()->route('home')
            ->with('success', 'Email verified. You can now log in with your email and password.');
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $login = Login::where('email', $request->email)
            ->where('role', 'employee')
            ->first();

        if (!$login) {
            return back()->withErrors([
                'email' => 'No employee account found with this email address.',
            ])->withInput();
        }

        if ($login->isActive()) {
            return redirect()->route('home')
                ->with('info', 'Your email is already verified. Please log in.');
        }

        $otp = rand(100000, 999999);

        $login->update([
            'verification_code' => $otp,
            'code_expires_at'   => now()->addMinutes(5),
        ]);

        Mail::to($login->email)->send(new OtpMail($otp));

        return back()
            ->with('email', $login->email)
            ->with('success', 'A new verification code has been sent to your email.');
    }

    public function edit()
    {
        $employee = $this->currentEmployee();
        if (!$employee) {
            return redirect()->route('home')->with('error', 'Please log in as an employee.');
        }
        return view('Employee.profile_edit', compact('employee'));
    }

    public function update(Request $request)
    {
        $employee = $this->currentEmployee();
        if (!$employee) {
            return redirect()->route('home')->with('error', 'Please log in as an employee.');
        }

        // Convert comma-separated skills into an array BEFORE validation
        if ($request->filled('skills')) {
            $request->merge([
                'skills' => collect(explode(',', $request->input('skills')))
                    ->map(fn ($skill) => trim($skill))
                    ->filter()
                    ->unique()
                    ->values()
                    ->toArray(),
            ]);
        } else {
            $request->merge([
                'skills' => null,
            ]);
        }

        $request->validate([
            'full_name'             => 'required|string|max:255',
            'phone'                 => 'required|string|max:15|unique:employees,phone,' . $employee->id,
            'address'               => 'nullable|string',
            'highest_qualification' => 'nullable|string|max:255',
            'specialization'        => 'nullable|string|max:255',
            'details'               => 'nullable|string',
            'work_experience'       => 'nullable|integer|min:0',
            'title'                 => 'nullable|string|max:255',

            // Skills is now already an array
            'skills'                => 'nullable|array',
            'skills.*'              => 'string|max:100',

            'profile_image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'resume'                => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        $data = $request->except([
            'profile_image',
            'resume',
            'email',
            'login_id'
        ]);

        if ($request->hasFile('profile_image')) {
            if ($employee->profile_image) {
                Storage::disk('public')->delete($employee->profile_image);
            }

            $data['profile_image'] = $request
                ->file('profile_image')
                ->store('employee_profiles', 'public');
        }

        if ($request->hasFile('resume')) {
            if ($employee->resume) {
                Storage::disk('public')->delete($employee->resume);
            }

            $data['resume'] = $request
                ->file('resume')
                ->store('employee_resumes', 'public');
        }

        $employee->update($data);

        return redirect()
            ->back()
            ->with('success', 'Profile updated successfully!');
    }

    public function changePassword()
    {
        return view('Employee.change_password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],
        ], [
            'current_password.required' => 'Please enter your current password.',

            'current_password.current_password' =>
                'Your current password is incorrect.',

            'password.required' =>
                'Please enter a new password.',

            'password.min' =>
                'The new password must be at least 6 characters.',

            'password.confirmed' =>
                'The new password confirmation does not match.',
        ]);

        $user = $this->currentUser();

        if (!$user) {
            return redirect()->route('home')->with('error', 'Please log in as an employee.');
        }

        $user->update([
            'password' => $request->password, // Login model casts password => 'hashed'
        ]);

        return redirect()
            ->route('employee.password.change')
            ->with('success', 'Password changed successfully!');
    }

    public function browseEmployers()
    {
        $employers = Employer::whereHas('login', fn($q) => $q->where('status', 'active'))
                             ->select('id', 'login_id', 'company_name', 'address', 'logo')
                             ->paginate(12);

        return view('Employee.EmpList', compact('employers'));
    }

    public function employerDetails($id)
    {
        $jobs = Employer::findOrFail($id);
        return view('Employee.EmpDetails', compact('jobs')); 
    }

    public function contactView()
    {
        $employee = $this->currentEmployee();
        
        return view('Employee.contact', compact('employee'));
    }

    public function ContactQuery(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        ContactQuery::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Message submitted successfully. Admin will contact you soon.');
    }

    public function browseJobs(Request $request, $id = null)
    {
        $categories = Category::active()->get();

        $query = Job::with(['employer', 'location', 'subcategory.category'])
                    ->active();

        if ($id) {
            $query->whereHas('subcategory', function ($q) use ($id) {
                $q->where('category_id', $id);
            });
        }

        if ($request->filled('keyword')) {
            $query->where('job_title', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        }

        $jobs = $query->latest()->paginate(12)->withQueryString();

        return view('Employee.browse_jobs', compact('categories', 'jobs'));
    }

    public function showJobDetails($id)
    {
        $job = Job::with(['employer', 'location.district'])->findOrFail($id);

        return view('Employee.job_details', compact('job'));
    }

    public function apply(Request $request, string $job_id)
    {
        // 1. Fetch the job details
        $job = Job::where('job_id', $job_id)->firstOrFail();

        // 2. Get the authenticated employee
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('login')->with('error', 'Please login to apply for jobs.');
        }

        // 3. Ensure employee has completely updated their profile before applying
        if (!$employee->isProfileComplete()) {
            $missing = implode(', ', $employee->missingProfileFields());
            return redirect()
                ->route('employee.profile.edit')
                ->with('warning', "Please complete your profile before submitting a job application. Missing: {$missing}.");
        }

        // 4. Check if the application deadline has expired
        if ($job->status === 'Expired' || $job->is_expired || ($job->last_apply_date && now()->startOfDay()->gt($job->last_apply_date))) {
            return back()->with('error', 'The application deadline for this job has expired.');
        }

        // 4. Check if the employee has already applied
        $hasAlreadyApplied = Application::where(function($q) use ($employee) {
                $q->where('employee_id', $employee->login_id)
                  ->orWhere('employee_id', $employee->id);
            })
            ->where('job_id', $job->job_id)
            ->exists();

        if ($hasAlreadyApplied) {
            return back()->with('warning', 'You have already applied for this position.');
        }

        // 5. If a new resume is provided, save it directly to the employee's profile
        if ($request->hasFile('resume')) {
            $request->validate([
                'resume' => 'required|mimes:pdf,doc,docx|max:5120', // Max 5MB
            ]);

            $resumePath = $request->file('resume')->store('employee_resumes', 'public');
            $employee->update(['resume' => $resumePath]);
        }

        // 6. Create the application record (resume is fetched dynamically via employee_id foreign key)
        Application::create([
            'employee_id'        => $employee->login_id,
            'job_id'             => $job->job_id,
            'application_status' => 'pending',
            'applied_date'       => now(),
        ]);

        return back()->with('success', 'Your application has been submitted successfully!');
    }
    
    public function myApplications(Request $request)
    {
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('login')->with('error', 'Please login to view your applications.');
        }

        $applications = Application::with(['job.employer', 'job.location'])
            ->where(function($q) use ($employee) {
                $q->where('employee_id', $employee->login_id)
                  ->orWhere('employee_id', $employee->id);
            })
            ->orderBy('applied_date', 'desc')
            ->paginate(10);

        return view('Employee.applicationsView', [
            'applications' => $applications,
        ]);
    }

    public function myInterviews()
    {
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('login')->with('error', 'Please login to view your interviews.');
        }

        // Fetch interviews scheduled directly for this employee's applications
        $interviews = Interview::with(['application.job.employer'])
            ->whereHas('application', function($query) use ($employee) {
                $query->where(function($q) use ($employee) {
                    $q->where('employee_id', $employee->id)
                      ->orWhere('employee_id', $employee->login_id);
                });
            })
            ->orderBy('interview_date', 'desc')
            ->paginate(10);

        return view('Employee.interview', compact('interviews'));
    }

    public function respondInterview(Request $request, $id)
    {
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('login')->with('error', 'Please login to respond to interviews.');
        }

        $request->validate([
            'response' => 'required|in:Accepted,Rejected',
            'notes' => 'nullable|string|max:1000',
        ]);

        $interview = Interview::where('interview_id', $id)
            ->whereHas('application', function($query) use ($employee) {
                $query->where(function($q) use ($employee) {
                    $q->where('employee_id', $employee->id)
                      ->orWhere('employee_id', $employee->login_id);
                });
            })
            ->firstOrFail();

        // Once accepted, the candidate cannot decline it
        if ($interview->candidate_response === 'Accepted') {
            return back()->with('error', 'You have already accepted this interview invitation and cannot decline it.');
        }

        $response = $request->response;
        $status = match($response) {
            'Accepted' => 'Accepted by Candidate',
            'Rejected' => 'Rejected by Candidate',
            default => 'Scheduled',
        };

        $interview->update([
            'interview_status'   => $status,
            'candidate_response' => $response,
            'candidate_notes'    => $request->notes,
            'responded_at'       => now(),
        ]);

        $message = match($response) {
            'Accepted' => 'Interview accepted successfully. The recruiter has been notified of your confirmation.',
            'Rejected' => 'Interview invitation declined. The recruiter has been notified.',
            default => 'Response submitted successfully.',
        };

        return back()->with('success', $message);
    }

    /**
     * Show the single AI Career Pro subscription plan page.
     */
    public function subscriptionIndex()
    {
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('home')->with('error', 'Please log in as a job seeker to manage your subscription.');
        }

        $activeSubscription = $employee->activeSubscription;
        $isPremium = $employee->isPremium();
        $history = $employee->subscriptions;

        return view('Employee.subscription_plans', compact('employee', 'activeSubscription', 'isPremium', 'history'));
    }

    /**
     * Show the checkout / payment page for AI Career Pro.
     */
    public function subscriptionCheckout()
    {
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('home')->with('error', 'Please log in as a job seeker to proceed with subscription.');
        }

        $plan = [
            'name'          => 'AI Career Pro',
            'amount'        => 399.00,
            'billing_cycle' => 'Monthly (30 Days)',
            'features'      => [
                '10+ Semantic AI Job Matches (Gemini AI Powered)',
                '10 AI Resume Analyses & ATS Scans per month',
                'Personalized Improvement Suggestions for every match',
                'Job-Specific Skill Gap Analysis & Missing Technologies',
                'Advanced AI Career Guidance & 90-Day Execution Roadmap',
                'Salary Benchmarks & Custom Upskilling Trajectory',
            ],
        ];

        $activeSubscription = $employee->activeSubscription;

        return view('Employee.subscription_checkout', compact('employee', 'plan', 'activeSubscription'));
    }

    /**
     * Process the payment and activate/extend the subscription.
     */
    public function subscriptionProcess(Request $request)
    {
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('home')->with('error', 'Please log in as a job seeker.');
        }

        $request->validate([
            'payment_method' => 'required|in:card,upi,netbanking',
            'card_number'    => 'required_if:payment_method,card|nullable|string',
            'card_name'      => 'required_if:payment_method,card|nullable|string',
            'card_expiry'    => 'required_if:payment_method,card|nullable|string',
            'card_cvv'       => 'required_if:payment_method,card|nullable|string',
            'upi_id'         => 'required_if:payment_method,upi|nullable|string',
            'bank_name'      => 'required_if:payment_method,netbanking|nullable|string',
        ]);

        $existing = $employee->activeSubscription;

        if ($existing && $existing->expires_at->isFuture()) {
            $startsAt = $existing->expires_at;
            $expiresAt = (clone $existing->expires_at)->addDays(30);
        } else {
            $startsAt = now();
            $expiresAt = now()->addDays(30);
        }

        $paymentMethodLabel = match ($request->input('payment_method')) {
            'card'       => 'Credit/Debit Card',
            'upi'        => 'UPI (' . ($request->input('upi_id') ?: 'UPI App') . ')',
            'netbanking' => 'Net Banking (' . ($request->input('bank_name') ?: 'Online Banking') . ')',
            default      => 'Online Payment',
        };

        $paymentId = 'PAY-' . strtoupper(Str::random(10));

        Subscription::create([
            'employee_id'    => $employee->id,
            'plan_name'      => 'AI Career Pro',
            'amount'         => 399.00,
            'billing_cycle'  => 'monthly',
            'payment_method' => $paymentMethodLabel,
            'payment_id'     => $paymentId,
            'status'         => 'active',
            'starts_at'      => $startsAt,
            'expires_at'     => $expiresAt,
        ]);

        // Clear recommendation and guidance caches for this candidate so upgrades take effect immediately
        Cache::forget("career_guidance:{$employee->id}");

        return redirect()->route('employee.recommendations.page')
            ->with('success', '🎉 Welcome to AI Career Pro! Your premium subscription is now active. All advanced AI job recommendations, skill gap analyses, and 90-day career guidance are unlocked!');
    }
}