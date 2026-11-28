<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\District;
use App\Models\Location;
use App\Models\Employer;
use App\Models\Employee;
use App\Models\ContactQuery;
use App\Models\Job;
use App\Models\Interview;
use App\Models\Application;
use App\Models\Subscription;
use App\Exports\JobsExport;
use App\Exports\EmployersExport;
use App\Exports\EmployeesExport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Admin Dashboard Home with live statistics and interactive overview graphs.
     */
    public function dashboard()
    {
        $categories = Category::take(8)->get();
        $jobs = Job::with(['location', 'employer'])->active()->latest()->take(5)->get();
        $activeJobs = Job::active()->count();
        $activeUsers = Employee::whereHas('login', fn($q) => $q->where('status', 'active'))->count();
        $activeEmployers = Employer::whereHas('login', fn($q) => $q->where('status', 'active'))->count();
        $totalApplications = Application::count();
        $recentApplications = Application::with(['employee', 'job'])
            ->latest()
            ->take(5)
            ->get();

        $activeSubscriptions = Subscription::where('status', 'active')->where('expires_at', '>=', now())->count();
        $totalSubscriptionRevenue = Subscription::sum('amount');
        $totalInterviews = Interview::count();
        $recentInterviews = Interview::with(['application.employee', 'application.job.employer'])
            ->orderBy('interview_date', 'desc')
            ->take(5)
            ->get();

        // 1. Jobs this month count & current month label
        $jobsThisMonth = Job::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $currentMonthName = now()->format('F Y');

        // 2. New applications today & growth percentage compared to yesterday
        $applicationsToday = Application::whereDate('applied_date', today())->count();
        $applicationsYesterday = Application::whereDate('applied_date', today()->subDay())->count();

        if ($applicationsYesterday > 0) {
            $applicationsGrowth = round((($applicationsToday - $applicationsYesterday) / $applicationsYesterday) * 100);
        } elseif ($applicationsToday > 0) {
            $applicationsGrowth = 100;
        } else {
            $applicationsGrowth = 0;
        }

        // 3. Last 7 days applications trend for Sparkline
        $sparkline7Days = [];
        $sparklineDates = [];
        for ($i = 6; $i >= 0; $i--) {
            $targetDate = today()->subDays($i)->toDateString();
            $sparklineDates[] = today()->subDays($i)->format('M d');
            $sparkline7Days[] = Application::whereDate('applied_date', $targetDate)->count();
        }

        // 4. Applications Overview Graph: Monthly breakdown for current year (Jan-Dec)
        $currentYear = (int) now()->year;

        $applicationsByMonthRaw = Application::selectRaw('MONTH(applied_date) as month, count(*) as count')
            ->whereYear('applied_date', $currentYear)
            ->groupBy(DB::raw('MONTH(applied_date)'))
            ->pluck('count', 'month')
            ->toArray();

        $shortlistedByMonthRaw = Application::selectRaw('MONTH(applied_date) as month, count(*) as count')
            ->whereYear('applied_date', $currentYear)
            ->whereIn('application_status', ['interview', 'accepted'])
            ->groupBy(DB::raw('MONTH(applied_date)'))
            ->pluck('count', 'month')
            ->toArray();

        $jobsByMonthRaw = Job::selectRaw('MONTH(created_at) as month, count(*) as count')
            ->whereYear('created_at', $currentYear)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->pluck('count', 'month')
            ->toArray();

        $chartMonthlyApplications = [];
        $chartMonthlyShortlisted  = [];
        $chartMonthlyJobs         = [];

        for ($m = 1; $m <= 12; $m++) {
            $chartMonthlyApplications[] = (int) ($applicationsByMonthRaw[$m] ?? 0);
            $chartMonthlyShortlisted[]  = (int) ($shortlistedByMonthRaw[$m] ?? 0);
            $chartMonthlyJobs[]         = (int) ($jobsByMonthRaw[$m] ?? 0);
        }

        // 5. Jobs Monthly Mini Chart Data (Jan to current month)
        $jobsMonthlyTrendLabels = [];
        $jobsMonthlyTrendData = [];
        for ($m = 1; $m <= (int) now()->month; $m++) {
            $jobsMonthlyTrendLabels[] = Carbon::create(null, $m, 1)->format('M');
            $jobsMonthlyTrendData[]   = (int) ($jobsByMonthRaw[$m] ?? 0);
        }

        return view('Admin.adminHome', compact(
            'jobs',
            'activeJobs',
            'activeUsers',
            'activeEmployers',
            'totalApplications',
            'recentApplications',
            'activeSubscriptions',
            'totalSubscriptionRevenue',
            'jobsThisMonth',
            'currentMonthName',
            'applicationsToday',
            'applicationsGrowth',
            'sparkline7Days',
            'sparklineDates',
            'chartMonthlyApplications',
            'chartMonthlyShortlisted',
            'chartMonthlyJobs',
            'jobsMonthlyTrendLabels',
            'jobsMonthlyTrendData',
            'totalInterviews',
            'recentInterviews'
        ));
    }
    public function districtIndex()
    {
        $districts = District::withCount('locations')->latest()->get();

        return view('admin.district', compact('districts'));
    }

    public function districtStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:districts,name',
        ]);

        District::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.district.index')
            ->with('success', 'District registered successfully.');
    }

    public function districtEdit($id)
    {
        $district = District::findOrFail($id);

        $districts = District::withCount('locations')
                    ->latest()
                    ->get();

    return view('Admin.district', compact('district', 'districts'));

    }

    public function districtUpdate(Request $request, District $district)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:districts,name,' . $district->id,
        ]);

        $district->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.district.index')
            ->with('success', 'District updated successfully.');
    }

    public function districtDestroy(District $district)
    {
        $district->delete();

        return redirect()->route('admin.district.index')
            ->with('success', 'District deleted successfully.');
    }


    public function locationIndex(Request $request)
    {
        if ($request->ajax()) {

            $query = Location::with('district');

            if ($request->filled('district_id') && $request->district_id !== 'all') {
                $query->where('district_id', $request->district_id);
            }

            return response()->json([
                'locations' => $query->get()
            ]);
        }

        $districts = District::all();
        $locations = Location::with('district')->get();

        return view('admin.location', compact('districts', 'locations'));
    }

    public function locationStore(Request $request)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string|max:255',
        ]);

        Location::create([
            'district_id' => $request->district_id,
            'name' => $request->name,
        ]);

        return redirect()->route('admin.location.index')
            ->with('success', 'Location registered successfully.');
    }

    public function locationEdit($id)
    {
        $location = Location::findOrFail($id);

        $districts = District::all();

        $locations = Location::with('district')->get();

        return view('admin.location', compact(
            'location',
            'districts',
            'locations'
        ));
    }

    public function locationUpdate(Request $request, Location $location)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string|max:255',
        ]);

        $location->update([
            'district_id' => $request->district_id,
            'name' => $request->name,
        ]);

        return redirect()->route('admin.location.index')
            ->with('success', 'Location updated successfully.');
    }

    public function locationDestroy(Location $location)
    {
        $location->delete();

        return redirect()->route('admin.location.index')
            ->with('success', 'Location deleted successfully.');
    }

    public function categoryIndex()
    {
        $categories = Category::all();
        return view('admin.category', compact('categories'));
    }

    public function categoryStore(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255|unique:categories,category_name',
        ]);

        Category::create([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('admin.category.index')
            ->with('success', 'Category added successfully.');
    }

    public function categoryEdit($id)
    {
        $category = Category::findOrFail($id);

        $categories = Category::all();

        return view('admin.category', compact(
            'category',
            'categories'
        ));
    }

    public function categoryUpdate(Request $request, Category $category)
    {
        $request->validate([
            'category_name' => 'required|unique:categories,category_name,' . $category->category_id . ',category_id',
        ]);

        $category->update([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('admin.category.index')
            ->with('success', 'Category updated successfully.');
    }

    public function categoryDestroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.category.index')
            ->with('success', 'Category deleted successfully.');
    }

    public function categoryToggleStatus(Category $category)
    {
        $newStatus = ($category->status === 'paused') ? 'active' : 'paused';
        $category->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 'paused' ? 'paused' : 'resumed';
        $message = "Category '{$category->category_name}' has been {$statusLabel} successfully.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'category' => $category,
                'message' => $message,
            ]);
        }

        return redirect()->route('admin.category.index')->with('success', $message);
    }

    public function subcategoryIndex(Request $request)
    {
        $categories = Category::all();

        $query = SubCategory::with('category');

        if ($request->ajax()) {

            if ($request->category_id && $request->category_id != 'all') {
                $query->where('category_id', $request->category_id);
            }

            return response()->json([
                'subcategories' => $query->get()
            ]);
        }

        $subcategories = $query->get();

        return view('admin.subcategory', compact('categories', 'subcategories'));
    }

    public function subcategoryStore(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,category_id',
            'subcategory_name' => 'required|string|max:255|unique:subcategories,subcategory_name',
        ]);

        SubCategory::create([
            'category_id' => $request->category_id,
            'subcategory_name' => $request->subcategory_name,
        ]);

        return redirect()->route('admin.subcategory.index')
            ->with('success', 'Subcategory added successfully.');
    }

    public function subcategoryEdit($id)
    {
        $subcategory = SubCategory::findOrFail($id);
    $categories = Category::all();
    $subcategories = SubCategory::with('category')->get(); 
    
    return view('admin.subcategory', compact('subcategory', 'categories', 'subcategories'));
    }

    public function subcategoryUpdate(Request $request, SubCategory $subcategory)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,category_id',
            'subcategory_name' => 'required|string|max:255|unique:subcategories,subcategory_name,' .
                $subcategory->subcategory_id . ',subcategory_id',
        ]);

        $subcategory->update([
            'category_id' => $request->category_id,
            'subcategory_name' => $request->subcategory_name,
        ]);

        return redirect()->route('admin.subcategory.index')
            ->with('success', 'Subcategory updated successfully.');
    }

    public function subcategoryDestroy(SubCategory $subcategory)
    {
        $subcategory->delete();

        return redirect()->route('admin.subcategory.index')
            ->with('success', 'Subcategory deleted successfully.');
    }

    public function subcategoryToggleStatus(SubCategory $subcategory)
    {
        $newStatus = ($subcategory->status === 'paused') ? 'active' : 'paused';
        $subcategory->update(['status' => $newStatus]);

        $statusLabel = $newStatus === 'paused' ? 'paused' : 'resumed';
        $message = "Subcategory '{$subcategory->subcategory_name}' has been {$statusLabel} successfully.";

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'subcategory' => $subcategory,
                'message' => $message,
            ]);
        }

        return redirect()->route('admin.subcategory.index')->with('success', $message);
    }

    public function employerIndex(Request $request)
    {
        $query = Employer::with(['login', 'jobs']);

        if ($request->has('status') && $request->status != '') {
            $status = strtolower($request->status);
            if ($status === 'approved') {
                $status = 'active';
            }
            $query->whereHas('login', fn($q) => $q->where('status', $status));
        }

        $employers = $query->orderBy('reg_date', 'desc')->paginate(15);
        
        return view('admin.employer_index', compact('employers'));
    }

    public function pendingEmployers()
    {
        $pendingEmployers = Employer::whereHas('login', fn($q) => $q->where('status', 'pending'))->get();
        return view('admin.employer_approval', compact('pendingEmployers'));
    }

    public function approveEmployer($id)
    {
        $employer = Employer::findOrFail($id);
        $employer->login->update(['status' => 'active']);
        $employer->update(['status' => 'Approved']);

        return redirect()->back()->with([
            'success' => 'Employer account has been verified and approved.',
        ]);
    }

    public function rejectEmployer($id)
    {
        $employer = Employer::findOrFail($id);
        $employer->login->update(['status' => 'rejected']);
        $employer->update(['status' => 'Rejected']);

        return redirect()->back()->with('success', 'Company registration has been rejected.');
    }

    public function employeeIndex(Request $request)
    {
        $query = Employee::with(['login', 'applications']);

        if ($request->has('status') && $request->status != '') {
            $status = strtolower($request->status);
            $query->whereHas('login', fn($q) => $q->where('status', $status));
        }
        $employees = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.employee_index', compact('employees'));
    }

    public function storeContactQuery(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        ContactQuery::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Message submitted successfully. Admin will contact you soon.');
    }

    public function queryView()
    {
        $queries = ContactQuery::oldest()->paginate(10);

        return view('admin.queries', compact('queries'));
    }

    public function showQuery($id)
    {
        $query = ContactQuery::findOrFail($id);

        return view('admin.queryDetails', compact('query'));
    }

    public function updateQueryStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Replied,Closed',
        ]);

        $query = ContactQuery::findOrFail($id);

        $query->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Query status updated successfully.');
    }

    public function manageJob(Request $request)
    {
        Job::expireDeadlines();

        $status = $request->query('status');

        $query = Job::with(['employer', 'location', 'subcategory.category']);

        if ($status === 'Active') {
            $query->active();
        } elseif ($status === 'Expired') {
            $query->expired();
        }

        $jobs = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $totalActive = Job::active()->count();
        $totalExpired = Job::expired()->count();
        $totalAll = Job::count();

        return view('Admin.manageJob', compact('jobs', 'status', 'totalActive', 'totalExpired', 'totalAll'));
    }

    public function approveJob($id)
    {
        $job = Job::where('job_id', $id)->firstOrFail();

        $job->update([
            'status' => 'Active',
        ]);

        return redirect()->back()->with('success', 'Job "' . $job->job_title . '" has been successfully marked as active.');
    }

    public function rejectJob(Request $request, $job_id)
    {
        $job = Job::where('job_id', $job_id)->firstOrFail();
        $job->status = 'Expired';
        $job->save();

        return redirect()->route('admin.manageJob')
                         ->with('success', 'Job status has been updated to Expired.');
    }

    public function viewJob($job_id)
    {
    $job = Job::with(['employer', 'location.district'])
        ->where('job_id', $job_id)
        ->firstOrFail();

    return view('admin.viewJob', compact('job'));
    }

    public function showRejectForm($job_id)
    {
        $job = Job::where('job_id', $job_id)->firstOrFail();
        return view('admin.rejectJob', compact('job'));
    }

    public function interviewIndex(Request $request)
    {
        $query = Interview::with(['application.employee', 'application.job.employer']);

        if ($request->filled('status')) {
            $query->where('interview_status', $request->status);
        }

        if ($request->filled('response')) {
            $query->where('candidate_response', $request->response);
        }

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $query->where(function($q) use ($search) {
                $q->whereHas('application.employee', function($eq) use ($search) {
                    $eq->where('full_name', 'like', $search)
                       ->orWhere('email', 'like', $search);
                })->orWhereHas('application.job', function($jq) use ($search) {
                    $jq->where('job_title', 'like', $search)
                       ->orWhereHas('employer', fn($emq) => $emq->where('company_name', 'like', $search));
                });
            });
        }

        $interviews = $query->orderBy('interview_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('Admin.interview_index', compact('interviews'));
    }

    public function respondInterview(Request $request, $id)
    {
        // Admin overview note update if needed
        $request->validate([
            'remarks' => 'nullable|string|max:500',
        ]);

        $interview = Interview::where('interview_id', $id)->firstOrFail();

        $interview->update([
            'remarks' => $request->remarks,
        ]);

        return back()->with('success', 'Interview notes updated successfully.');
    }

    public function applications(Request $request)
    {
       
        $applications = Application::with(['employee', 'job.employer'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('application_status', $request->status);
            })
            ->latest('applied_date')
            ->paginate(10);

        return view('Admin.applications', compact('applications'));
    }

    public function jobReport()
    {
        Job::expireDeadlines();

        // 1. Group jobs by status for the chart
        $jobsByStatus = Job::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // 2. Group jobs by category via subcategory relationship
        $jobsByCategory = Job::with('subcategory.category')
            ->get()
            ->groupBy(function ($job) {
                return optional($job->subcategory->category)->category_name ?? 'Uncategorized';
            })
            ->map(function ($group) {
                return $group->count();
            });

        // 3. KPI Statistics
        $totalJobs = Job::count();
        $activeJobs = Job::active()->count();
        $expiredJobs = Job::expired()->count();
        $approvedJobs = $activeJobs;
        $pendingJobs = 0;
        $rejectedJobs = $expiredJobs;
        $totalVacancies = (int) Job::sum('no_of_vacancies');
        $totalApplications = Application::count();

        // 4. Jobs by Employment Type
        $jobsByEmploymentType = Job::select('employment_type', DB::raw('count(*) as total'))
            ->whereNotNull('employment_type')
            ->groupBy('employment_type')
            ->pluck('total', 'employment_type');

        // 5. Recent Job Postings Overview
        $recentJobs = Job::with(['employer', 'subcategory.category', 'location.district'])
            ->withCount('applications')
            ->latest('created_at')
            ->take(8)
            ->get();

        return view('admin.jobReport', compact(
            'jobsByStatus',
            'jobsByCategory',
            'totalJobs',
            'approvedJobs',
            'pendingJobs',
            'rejectedJobs',
            'totalVacancies',
            'totalApplications',
            'jobsByEmploymentType',
            'recentJobs'
        ));
    }

    public function exportJobsExcel()
    {
        return Excel::download(new JobsExport, 'job-postings-report-' . date('Y-m-d') . '.xlsx');
    }

    public function employerReport(Request $request)
    {
        $statusFilter = $request->get('status');

        $query = Employer::with(['login', 'jobs.applications']);

        if ($statusFilter) {
            $mappedStatus = match(strtolower($statusFilter)) {
                'approved', 'active' => 'active',
                'rejected'           => 'rejected',
                'pending'            => 'pending',
                default              => null,
            };
            if ($mappedStatus) {
                $query->whereHas('login', fn($q) => $q->where('status', $mappedStatus));
            }
        }

        $employers = $query->latest('created_at')->paginate(15)->withQueryString();

        // High-level aggregates & KPIs
        $totalEmployers = Employer::count();
        $approvedEmployers = Employer::whereHas('login', fn($q) => $q->where('status', 'active'))->count();
        $pendingEmployers = Employer::whereHas('login', fn($q) => $q->where('status', 'pending'))->count();
        $rejectedEmployers = Employer::whereHas('login', fn($q) => $q->where('status', 'rejected'))->count();

        // Employer hiring activity metrics
        $allEmployers = Employer::with(['login', 'jobs.applications'])->get();
        $totalJobsPosted = $allEmployers->sum(fn($emp) => $emp->jobs->count());
        $totalApplicationsReceived = $allEmployers->sum(fn($emp) => $emp->jobs->sum(fn($j) => $j->applications->count()));

        // Top employers by jobs posted
        $topEmployersByJobs = $allEmployers
            ->sortByDesc(fn($emp) => $emp->jobs->count())
            ->take(5);

        // Status counts for chart
        $statusCounts = [
            'approved' => $approvedEmployers,
            'pending'  => $pendingEmployers,
            'rejected' => $rejectedEmployers,
        ];

        return view('admin.employerReport', compact(
            'employers',
            'totalEmployers',
            'approvedEmployers',
            'pendingEmployers',
            'rejectedEmployers',
            'totalJobsPosted',
            'totalApplicationsReceived',
            'topEmployersByJobs',
            'statusCounts',
            'statusFilter'
        ));
    }

    public function exportEmployersExcel()
    {
        return Excel::download(new EmployersExport, 'employers-report-' . date('Y-m-d') . '.xlsx');
    }

    public function employeeReport(Request $request)
    {
        $statusFilter = $request->get('status');
        $search = $request->get('search');

        $query = Employee::with(['login', 'applications']);

        if ($statusFilter && in_array(strtolower($statusFilter), ['active', 'pending', 'inactive'])) {
            $query->whereHas('login', fn($q) => $q->where('status', strtolower($statusFilter)));
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('highest_qualification', 'LIKE', "%{$search}%")
                  ->orWhere('specialization', 'LIKE', "%{$search}%")
                  ->orWhereHas('login', fn($lq) => $lq->where('email', 'LIKE', "%{$search}%"));
            });
        }

        // All employees for KPI cards and Pie Chart aggregations
        $allEmployees = Employee::with(['login', 'applications'])->get();
        $totalEmployees = $allEmployees->count();

        $activeEmployees = $allEmployees->filter(fn($e) => $e->status === 'active')->count();
        $pendingEmployees = $allEmployees->filter(fn($e) => $e->status === 'pending')->count();
        $inactiveEmployees = $allEmployees->filter(fn($e) => !in_array($e->status, ['active', 'pending']))->count();

        $totalApplicationsSubmitted = $allEmployees->sum(fn($e) => $e->applications ? $e->applications->count() : 0);

        $employees = $query->latest('created_at')->paginate(15)->withQueryString();

        // 1. Account Status Pie Chart Data
        $statusDistribution = [
            'Active' => $activeEmployees,
            'Pending' => $pendingEmployees,
            'Inactive' => $inactiveEmployees,
        ];

        // 2. Education / Qualification Pie Chart Data
        $qualificationCounts = $allEmployees
            ->groupBy(fn($e) => !empty($e->highest_qualification) ? strtoupper(trim($e->highest_qualification)) : 'Not Specified')
            ->map(fn($group) => $group->count())
            ->sortDesc();

        // Top active candidates by applications submitted
        $topCandidates = $allEmployees
            ->sortByDesc(fn($e) => $e->applications ? $e->applications->count() : 0)
            ->take(5);

        return view('admin.employeeReport', compact(
            'employees',
            'totalEmployees',
            'activeEmployees',
            'pendingEmployees',
            'inactiveEmployees',
            'totalApplicationsSubmitted',
            'statusDistribution',
            'qualificationCounts',
            'topCandidates',
            'statusFilter',
            'search'
        ));
    }

    public function exportEmployeesExcel()
    {
        return Excel::download(new EmployeesExport, 'employees-report-' . date('Y-m-d') . '.xlsx');
    }

    public function applicationReport(Request $request)
    {
        return $this->employerReport($request);
    }

    /**
     * Display a listing of all candidate subscriptions.
     */
    public function subscriptionIndex(Request $request)
    {
        $query = Subscription::with(['employee.login'])->latest();

        // Search filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('payment_id', 'like', "%{$search}%")
                  ->orWhere('payment_method', 'like', "%{$search}%")
                  ->orWhereHas('employee', function ($eq) use ($search) {
                      $eq->where('full_name', 'like', "%{$search}%")
                         ->orWhereHas('login', function ($lq) use ($search) {
                             $lq->where('email', 'like', "%{$search}%");
                         });
                  });
            });
        }

        // Status filter
        if ($status = $request->input('status')) {
            if ($status === 'active') {
                $query->where('status', 'active')->where('expires_at', '>=', now());
            } elseif ($status === 'expired') {
                $query->where(function ($q) {
                    $q->where('status', 'expired')->orWhere('expires_at', '<', now());
                });
            }
        }

        $subscriptions = $query->paginate(15)->withQueryString();

        // Summary Statistics
        $totalSubscribers = Subscription::distinct('employee_id')->count('employee_id');
        $activeSubscribers = Subscription::where('status', 'active')
            ->where('expires_at', '>=', now())
            ->distinct('employee_id')
            ->count('employee_id');
        $totalRevenue = Subscription::sum('amount');
        $expiredCount = Subscription::where('expires_at', '<', now())->count();

        return view('Admin.subscriptions', compact(
            'subscriptions',
            'totalSubscribers',
            'activeSubscribers',
            'totalRevenue',
            'expiredCount'
        ));
    }
}

