<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Login;
use App\Models\Employer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Job;
use App\Models\Application;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Location;
use App\Models\District;
use App\Models\Interview;
use Illuminate\Validation\Rule;

class EmployerAuthController extends Controller
{
    private function currentEmployer(): ?Employer
    {
        return Auth::guard('employer')->user()?->employer 
            ?? (Auth::user()?->role === 'employer' ? Auth::user()->employer : null);
    }

    private function currentUser(): ?Login
    {
        return Auth::guard('employer')->user() 
            ?? (Auth::user()?->role === 'employer' ? Auth::user() : null);
    }

    public function register(Request $request)
    {
        $request->validate([
            'company_name'  => 'required|string|max:255',
            'employer_name' => 'required|string|max:255',
            'email'         => 'required|email|unique:logins,email',
            'phone'         => 'required|unique:employers,phone',
            'website'       => 'nullable|string|max:255',
            'password'      => 'required|min:6|confirmed',
            'id_proof'      => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        DB::transaction(function () use ($request) {
            $login = Login::create([
                'email'    => $request->email,
                'password' => $request->password, // Login model casts password => 'hashed'
                'role'     => 'employer',
                'status'   => 'pending',
            ]);

            $idProofPath = $request->file('id_proof')->store('employer/id_proofs', 'public');

            Employer::create([
                'login_id'      => $login->id,
                'company_name'  => $request->company_name,
                'employer_name' => $request->employer_name,
                'phone'         => $request->phone,
                'website'       => $request->website,
                'id_proof'      => $idProofPath,
                'reg_date'      => now(),
            ]);
        });

        return redirect()->route('home')->with([
            'success' => 'Employer registration successful! Your account is pending admin approval.',
        ]);
    }

    public function profile()
    {
        $employer = $this->currentEmployer();

        return view('Employer.employerIndex', compact('employer'));
    }

    public function editProfile()
    {
        $employer = $this->currentEmployer();

        return view('employer.profile_edit', compact('employer'));
    }

    public function updateProfile(Request $request)
    {
        $employer = $this->currentEmployer();

        $validated = $request->validate([
            'company_name'  => 'required|string|max:255',
            'employer_name' => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'address'       => 'required|string|max:1000',
            'description'   => 'required|string|max:5000',
            'website'       => 'nullable|string|max:255',
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $employer->company_name  = $validated['company_name'];
        $employer->employer_name = $validated['employer_name'];
        $employer->phone         = $validated['phone'];
        $employer->address       = $validated['address'];
        $employer->description   = $validated['description'];
        $employer->website       = $validated['website'];

        if ($request->hasFile('logo')) {
            if ($employer->logo && Storage::disk('public')->exists($employer->logo)) {
                Storage::disk('public')->delete($employer->logo);
            }

            $employer->logo = $request->file('logo')->store(
                'employer/logos',
                'public'
            );
        }

        $employer->save();

        return redirect()
            ->route('employer.profile.edit')
            ->with('success', 'Employer profile updated successfully.');
    }

    public function storeJob(Request $request)
    {
        $employer = $this->currentEmployer();

        if (!$employer) {
            return redirect()->route('login')->with('error', 'Please log in as an employer.');
        }

        if (!$employer->isProfileComplete()) {
            $missing = implode(', ', $employer->missingProfileFields());
            return redirect()
                ->route('employer.profile.edit')
                ->with('warning', "Please complete your company profile before posting a job. Missing: {$missing}.");
        }

        // Normalize skills input (whether submitted as comma-separated string or array) before validation
        if ($request->filled('skills')) {
            $rawSkills = $request->input('skills');
            $skillsArray = is_array($rawSkills) ? $rawSkills : preg_split('/[,;\r\n]+/', (string) $rawSkills);

            $request->merge([
                'skills' => collect($skillsArray)
                    ->flatMap(fn ($s) => preg_split('/[,;\r\n]+/', (string) $s))
                    ->map(fn ($s) => trim($s))
                    ->filter()
                    ->unique(fn ($s) => mb_strtolower($s))
                    ->values()
                    ->all(),
            ]);
        } else {
            $request->merge(['skills' => []]);
        }

        $validated = $request->validate([
            'job_title'           => 'required|string|max:255',
            'job_description'     => 'required|string',
            'category_id'         => [
                'required',
                Rule::exists('categories', 'category_id')->where(function ($query) {
                    $query->where('status', 'active');
                }),
            ],
            'subcategory_id'      => [
                'required',
                Rule::exists('subcategories', 'subcategory_id')->where(function ($query) {
                    $query->where('status', 'active');
                }),
            ],
            'district_id'         => 'required|exists:districts,id',
            'location_id'         => [
                'required',
                'exists:locations,id',
                Rule::exists('locations', 'id')->where(function ($query) use ($request) {
                    return $query->where('district_id', $request->district_id);
                }),
            ],
            'experience_required' => 'nullable|string|max:255',
            'employment_type'     => 'nullable|string|max:255',
            'qualification'       => 'nullable|string|max:255',
            'skills'              => 'nullable|array',
            'skills.*'            => 'string|max:100',
            'salary'              => 'required|numeric|min:0|max:999.99',
            'max_salary'          => 'nullable|numeric|min:0|max:999.99|gte:salary',
            'no_of_vacancies'     => 'nullable|integer|min:1',
            'last_apply_date'     => 'required|date|after_or_equal:today',
        ], [
            'salary.required'      => 'Please enter the minimum salary in Lakhs per annum (e.g. 3.5).',
            'salary.numeric'       => 'Minimum salary must be a valid number (e.g. 3.5).',
            'max_salary.numeric'   => 'Maximum salary must be a valid number (e.g. 4.5).',
            'max_salary.gte'       => 'Maximum salary must be greater than or equal to minimum salary.',
            'district_id.required' => 'Please select a district.',
            'district_id.exists'   => 'The selected district does not exist.',
            'location_id.required' => 'Please select a location.',
            'location_id.exists'   => 'The selected location is invalid for the chosen district.',
        ]);

        $validated['skills'] = collect($validated['skills'] ?? [])
            ->flatMap(fn ($skill) => preg_split('/[,;\r\n]+/', $skill))
            ->map(fn ($skill) => trim($skill))
            ->filter()
            ->unique(fn ($skill) => mb_strtolower($skill))
            ->values()
            ->all();

        $validated['employer_id'] = $employer->id;
        $validated['status'] = 'Active';

        Job::create($validated);

        return redirect()
            ->route('Employer.createJob')
            ->with('success', 'Job posted successfully and is now active and live!');
    }

    public function createJob()
    {
        $employer = $this->currentEmployer();

        if (!$employer) {
            return redirect()->route('login')->with('error', 'Please log in as an employer.');
        }

        if (!$employer->isProfileComplete()) {
            $missing = implode(', ', $employer->missingProfileFields());
            return redirect()
                ->route('employer.profile.edit')
                ->with('warning', "Please complete your company profile before posting a job. Missing: {$missing}.");
        }

        $categories = Category::where('status', 'active')->get();
        $subcategories = Subcategory::where('status', 'active')
            ->whereHas('category', function ($q) {
                $q->where('status', 'active');
            })
            ->get();
        $districts = District::orderBy('name')->get();
        $locations = Location::with('district')->orderBy('name')->get();

        return view('Employer.createJob', compact(
            'categories',
            'subcategories',
            'districts',
            'locations'
        ));
    }

    public function displayEmployer()
    {
        $employer = Employer::latest()->paginate(10);
        
        return view('Basic.displayEmp', compact('employer'));
    }

    public function index(Request $request)
    {
        $employer = $this->currentEmployer();

        // Get all job posts created by this employer to populate filter dropdowns and restrict access
        $employerJobs = Job::where('employer_id', $employer->id)->get();
        $employerJobIds = $employerJobs->pluck('job_id')->toArray();

        // Base query: Only retrieve applications belonging to jobs posted by this employer
        $query = Application::with(['employee', 'job.location'])
            ->whereIn('job_id', $employerJobIds);

        // Filter: By specific Job ID
        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        // Filter: By Application Status
        if ($request->filled('status')) {
            $query->where('application_status', $request->status);
        }

        // Search: By Candidate Name or Job Title
        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('employee', function ($empQuery) use ($searchTerm) {
                    $empQuery->where('full_name', 'like', $searchTerm)
                             ->orWhere('phone', 'like', $searchTerm)
                             ->orWhereHas('login', fn($lq) => $lq->where('email', 'like', $searchTerm));
                })->orWhereHas('job', function ($jobQuery) use ($searchTerm) {
                    $jobQuery->where('job_title', 'like', $searchTerm);
                });
            });
        }

        $applications = $query->orderBy('applied_date', 'desc')->paginate(10);

        return view('Employer.applicationView', [
            'applications' => $applications,
            'jobs'         => $employerJobs,
        ]);
    }

    public function show(int $application_id)
    {
        $employer = $this->currentEmployer();

        // Fetch application along with relations
        $application = Application::with(['employee', 'job.location', 'job.employer', 'interview'])
            ->where('application_id', $application_id)
            ->firstOrFail();

        // Security check: Ensure this job belongs to the logged-in employer
        if ($application->job->employer_id !== $employer->id) {
            abort(403, 'Unauthorized action: You do not have permission to view this application.');
        }

        return view('Employer.applicationDetails', [
            'application' => $application,
            'stages'      => Application::getEmployerUpdateStages(),
        ]);
    }

    public function updateStatus(Request $request, int $application_id)
    {
        $employer = $this->currentEmployer();

        $application = Application::with('job')
            ->where('application_id', $application_id)
            ->firstOrFail();

        // Security check: Ensure this job belongs to the logged-in employer
        if ($application->job->employer_id !== $employer->id) {
            abort(403, 'Unauthorized action.');
        }

        // Once an application is closed/rejected, the hiring stage cannot be changed anymore
        if ($application->isClosed()) {
            return back()->with('error', 'This application has been closed/rejected. The hiring stage cannot be changed anymore.');
        }

        $validated = $request->validate([
            'application_status' => [
                'required',
                Rule::in(array_keys(Application::getEmployerUpdateStages())),
            ],
        ], [
            'application_status.in' => 'The selected stage is not a valid progression stage.',
        ]);

        $application->update([
            'application_status' => $validated['application_status'],
        ]);

        return back()->with('success', 'Application stage updated to "' . $application->status_label . '".');
    }

    public function myJobs()
    {
        $employer = $this->currentEmployer();
        
        $jobs = Job::where('employer_id', $employer->id)->latest()->paginate(10);

        return view('Employer.my-jobs', compact('jobs'));
    }

    public function showJob($id)
    {
        $employer = $this->currentEmployer();
        
        $job = Job::with(['category', 'location.district', 'applications.employee'])
                ->where('employer_id', $employer->id)
                ->where(function($query) use ($id) {
                    $query->where('id', $id)->orWhere('job_id', $id);
                })
                ->firstOrFail();

        return view('Employer.job-details', compact('job'));
    }

    public function storeInterview(Request $request, $id)
    {
        $employer = $this->currentEmployer();
        $application = Application::with('job')->findOrFail($id);

        if ($application->job && $application->job->employer_id !== $employer->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($application->isClosed()) {
            return back()->with('error', 'Cannot schedule or update an interview for a closed/rejected application.');
        }

        $request->validate([
            'interview_date' => 'required|date',
            'interview_time' => 'required',
            'interview_mode' => 'required|string',
            'interview_link' => 'required|string|max:500',
        ]);

        Interview::updateOrCreate(
            ['application_id' => $application->application_id],
            [
                'interview_date'     => $request->interview_date,
                'interview_time'     => $request->interview_time,
                'interview_mode'     => $request->interview_mode,
                'interview_link'     => $request->interview_link,
                'interview_status'   => 'Scheduled',
                'candidate_response' => 'Pending',
                'remarks'            => $request->remarks,
            ]
        );

        $application->update(['application_status' => 'interview']);

        return back()->with('success', 'Interview scheduled and sent directly to the candidate successfully.');
    }

    public function filterApplications(Request $request)
    {
        $employer = $this->currentEmployer();

        $employerJobs = Job::where('employer_id', $employer->id)->get();
        $employerJobIds = $employerJobs->pluck('job_id')->toArray();

        $query = Application::with(['employee', 'job.location'])
            ->whereIn('job_id', $employerJobIds);

        if ($request->filled('job_title')) {
            $jobTitle = $request->job_title;
            $query->whereHas('job', function ($q) use ($jobTitle, $employer) {
                $q->where('job_title', $jobTitle)
                  ->where('employer_id', $employer->id);
            });
        }

        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
        }

        if ($request->filled('created_date')) {
            $query->whereHas('job', function ($q) use ($request) {
                $q->whereDate('created_at', $request->created_date);
            });
        }

        if ($request->filled('status')) {
            $query->where('application_status', $request->status);
        }

        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('employee', function ($empQuery) use ($searchTerm) {
                    $empQuery->where('full_name', 'like', $searchTerm)
                             ->orWhere('phone', 'like', $searchTerm)
                             ->orWhereHas('login', fn($lq) => $lq->where('email', 'like', $searchTerm));
                })->orWhereHas('job', function ($jobQuery) use ($searchTerm) {
                    $jobQuery->where('job_title', 'like', $searchTerm);
                });
            });
        }

        $applications = $query->orderBy('applied_date', 'desc')
                            ->paginate(10)
                            ->withQueryString();

        return view('Employer.applicationView', [
            'applications' => $applications,
            'jobs'         => $employerJobs,
        ]);
    }

    public function listInterviews(Request $request)
    {
        $employer = $this->currentEmployer();
        
        $employerJobs = Job::where('employer_id', $employer->id)->get();

        $query = Interview::with(['application.employee', 'application.job'])
            ->whereHas('application.job', function ($q) use ($employer) {
                $q->where('employer_id', $employer->id);
            });

        if ($request->filled('job_id')) {
            $query->whereHas('application', function ($q) use ($request) {
                $q->where('job_id', $request->job_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('interview_status', $request->status);
        }

        if ($request->filled('response')) {
            $query->where('candidate_response', $request->response);
        }

        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->whereHas('application.employee', function ($empQuery) use ($searchTerm) {
                $empQuery->where('full_name', 'like', $searchTerm)
                         ->orWhere('phone', 'like', $searchTerm)
                         ->orWhereHas('login', fn($lq) => $lq->where('email', 'like', $searchTerm));
            });
        }

        $interviews = $query->orderBy('interview_date', 'desc')
                            ->paginate(10)
                            ->withQueryString();

        return view('Employer.interviewsDetails', [
            'interviews' => $interviews,
            'jobs'       => $employerJobs,
        ]);
    }
}