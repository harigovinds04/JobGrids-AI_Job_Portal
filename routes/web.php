<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BasicController;
use App\Http\Controllers\EmployeeAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployerAuthController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Employer;
use App\Models\Employee;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Application;
use App\Models\Subscription;
use App\Http\Controllers\JobRecommendationController;
use App\Http\Controllers\ResumeAnalysisController;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [BasicController::class, 'index'])->name('home');
Route::view('/about_us', 'Basic.about_us')->name('about_us');
Route::get('/browse_job/{id?}', [BasicController::class, 'browseJobs'])->name('browse_job');
Route::view('/blog_1', 'Basic.blog1')->name('blog_1');
Route::view('/blog_2', 'Basic.blog2')->name('blog_2');
Route::view('/blog_3', 'Basic.blog3')->name('blog_3');
Route::view('/contact', 'Basic.contact')->name('contact');
Route::view('/faq', 'Basic.faq')->name('faq');
Route::get('/job_details/{id}', [BasicController::class, 'jobDetails'])->name('job_details');
Route::get('/employers-list', [BasicController::class, 'listEmployers'])->name('Basic.EmpList');

// Contact Form (Public)
Route::post('/contact', [AdminController::class, 'storeContactQuery'])->name('contact.store');

// AI Chatbot (Public)
Route::post('/chatbot/message', [ChatbotController::class, 'sendMessage'])->name('chatbot.message');
Route::post('/chatbot/reset', [ChatbotController::class, 'resetChat'])->name('chatbot.reset');

// Guest Authentication Routes
Route::post('/register', [EmployeeAuthController::class, 'register'])->name('register');
Route::get('/verify', function () {
    return view('Basic.verify');
})->name('verify.page');
Route::post('/verify', [EmployeeAuthController::class, 'verifyOtp'])->name('verify');
Route::post('/resend-otp', [EmployeeAuthController::class, 'resendOtp'])->name('resend.otp')->middleware('throttle:3,1');

Route::post('/employer/register', [EmployerAuthController::class, 'register'])->name('register.employer');

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Employer Routes (Protected by auth and role:employer)
|--------------------------------------------------------------------------
*/
Route::middleware(['role:employer'])->group(function () {
    Route::get('/employer/profile', [EmployerAuthController::class, 'profile'])
        ->name('employer.profile');
    Route::get('/employer/profile/edit', [EmployerAuthController::class, 'editProfile'])
        ->name('employer.profile.edit');
    Route::put('/employer/profile/update', [EmployerAuthController::class, 'updateProfile'])
        ->name('employer.profile.update');

    Route::get('/employer/jobs', [EmployerAuthController::class, 'myJobs'])->name('employer.jobs');
    Route::get('/employer/jobs/{id}', [EmployerAuthController::class, 'showJob'])->name('employer.jobs.show');
    Route::get('/employer/create-job', [EmployerAuthController::class, 'createJob'])
        ->name('Employer.createJob');
    Route::post('/employer/store-job', [EmployerAuthController::class, 'storeJob'])
        ->name('Employer.storeJob');

    Route::get('/employer/applications/filter', [EmployerAuthController::class, 'filterApplications'])
        ->name('Employer.applications.filter');
    Route::get('/applications', [EmployerAuthController::class, 'index'])->name('Employer.applicationView');
    Route::get('/applications/{id}', [EmployerAuthController::class, 'show'])->name('Employer.applicationDetails');
    Route::patch('/applications/{id}/status', [EmployerAuthController::class, 'updateStatus'])
        ->name('applications.updateStatus');
    Route::post('/applications/{id}/schedule-interview', [EmployerAuthController::class, 'storeInterview'])
        ->name('employer.schedule.interview');
    Route::get('/employer/interviews', [EmployerAuthController::class, 'listInterviews'])
        ->name('employer.interviewsDetails');
});

// Public employer details page (defined AFTER /employer/* routes to prevent route collisions)
Route::get('/employer/{id}', [BasicController::class, 'employerDetails'])->name('Basic.EmpDetails');

/*
|--------------------------------------------------------------------------
| Employee Routes (Protected by auth and role:employee)
|--------------------------------------------------------------------------
*/
Route::middleware(['role:employee'])->group(function () {
    Route::get('/employee/profile', function () {
        $categories = Category::take(8)->get();
        $popularKeywords = Job::active()
            ->select('job_title', DB::raw('count(*) as total'))
            ->groupBy('job_title')
            ->orderByDesc('total')
            ->take(4)
            ->pluck('job_title'); 
        $jobs = Job::with(['employer', 'location'])
            ->active() 
            ->latest()                  
            ->paginate(10);
        
        return view('Employee.employeeIndex', compact('categories', 'popularKeywords', 'jobs'));
    })->name('employee.profile');

    Route::get('/employee/profile/edit', [EmployeeAuthController::class, 'edit'])
        ->name('employee.profile.edit');
    Route::put('/employee/profile/update', [EmployeeAuthController::class, 'update'])
        ->name('employee.profile.update');
    Route::get('/employee/change-password', [EmployeeAuthController::class, 'changePassword'])
        ->name('employee.password.change');
    Route::put('/employee/change-password', [EmployeeAuthController::class, 'updatePassword'])
        ->name('employee.password.update');

    Route::get('/browse-employers', [EmployeeAuthController::class, 'browseEmployers'])
        ->name('Employee.EmpList');
    Route::get('/employer-details/{id}', [EmployeeAuthController::class, 'employerDetails'])
        ->name('Employee.EmpDetails');
    Route::get('/employee/contact', [EmployeeAuthController::class, 'contactView'])
        ->name('Employee.contact');
    Route::post('/contact-submit', [EmployeeAuthController::class, 'ContactQuery'])
        ->name('Employee.contact.store');

    Route::get('/browse-jobs/{id?}', [EmployeeAuthController::class, 'browseJobs'])
        ->name('Employee.browse_job');
    Route::get('/jobs/{id}/details', [EmployeeAuthController::class, 'showJobDetails'])
        ->name('employee.jobs.details');
    Route::post('/jobs/{job_id}/apply', [EmployeeAuthController::class, 'apply'])
        ->name('jobs.apply');
    Route::get('/my-applications', [EmployeeAuthController::class, 'myApplications'])
        ->name('Employee.myApplications');

    Route::get('/employee/job-recommendations', [JobRecommendationController::class, 'index'])
        ->name('employee.recommendations.page');
    Route::get('/employee/ai-recommendations', [JobRecommendationController::class, 'recommendations'])
        ->name('employee.ai.recommendations');

    // AI Resume Analyzer
    Route::get('/employee/resume-analyzer', [ResumeAnalysisController::class, 'index'])
        ->name('employee.resume.analyzer');
    Route::post('/employee/resume-analyzer/analyze', [ResumeAnalysisController::class, 'analyze'])
        ->name('employee.resume.analyze');
    Route::post('/employee/resume-analyzer/{id}/sync-skills', [ResumeAnalysisController::class, 'syncSkills'])
        ->name('employee.resume.sync_skills');

    // AI Career Pro Subscription
    Route::get('/employee/subscription', [EmployeeAuthController::class, 'subscriptionIndex'])
        ->name('employee.subscription.index');
    Route::get('/employee/subscription/checkout', [EmployeeAuthController::class, 'subscriptionCheckout'])
        ->name('employee.subscription.checkout');
    Route::post('/employee/subscription/process', [EmployeeAuthController::class, 'subscriptionProcess'])
        ->name('employee.subscription.process');

    Route::get('/employee/interviews', [EmployeeAuthController::class, 'myInterviews'])
        ->name('Employee.interview');
    Route::post('/employee/interviews/{id}/respond', [EmployeeAuthController::class, 'respondInterview'])
        ->name('employee.interviews.respond');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected by auth and role:admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['role:admin'])->group(function () {
    Route::get('/adminHome', [AdminController::class, 'dashboard'])->name('adminHome');

    Route::get('/admin/subscriptions', [AdminController::class, 'subscriptionIndex'])
        ->name('admin.subscriptions.index');

    Route::get('/admin/candidates', [AdminController::class, 'employeeIndex'])
        ->name('admin.employee_index');
    Route::get('/employers', [AdminController::class, 'employerIndex'])
        ->name('admin.employer_index');
    Route::get('/admin/employers/pending', [AdminController::class, 'pendingEmployers'])
        ->name('admin.employers.pending');
    Route::post('/admin/employers/{id}/approve', [AdminController::class, 'approveEmployer'])
        ->name('admin.employer.approve');
    Route::delete('/admin/employers/{id}/reject', [AdminController::class, 'rejectEmployer'])
        ->name('admin.employer.reject');

    Route::get('/interviews', [AdminController::class, 'interviewIndex'])
        ->name('admin.interview_index');
    Route::patch('/interviews/{interview_id}/respond', [AdminController::class, 'respondInterview'])
        ->name('admin.interviews.respond');

    Route::prefix('admin')->name('admin.')->group(function () {
        // Districts
        Route::get('district', [AdminController::class, 'districtIndex'])
            ->name('district.index');
        Route::post('district', [AdminController::class, 'districtStore'])
            ->name('district.store');
        Route::get('district/{district}/edit', [AdminController::class, 'districtEdit'])
            ->name('district.edit');
        Route::put('district/{district}', [AdminController::class, 'districtUpdate'])
            ->name('district.update');
        Route::delete('district/{district}', [AdminController::class, 'districtDestroy'])
            ->name('district.destroy');

        // Locations
        Route::get('location', [AdminController::class, 'locationIndex'])
            ->name('location.index');
        Route::post('location', [AdminController::class, 'locationStore'])
            ->name('location.store');
        Route::get('location/{location}/edit', [AdminController::class, 'locationEdit'])
            ->name('location.edit');
        Route::put('location/{location}', [AdminController::class, 'locationUpdate'])
            ->name('location.update');
        Route::delete('location/{location}', [AdminController::class, 'locationDestroy'])
            ->name('location.destroy');

        // Categories
        Route::get('/category', [AdminController::class, 'categoryIndex'])
            ->name('category.index');
        Route::post('/category', [AdminController::class, 'categoryStore'])
            ->name('category.store');
        Route::get('/category/{category}/edit', [AdminController::class, 'categoryEdit'])
            ->name('category.edit');
        Route::put('/category/{category}', [AdminController::class, 'categoryUpdate'])
            ->name('category.update');
        Route::delete('/category/{category}', [AdminController::class, 'categoryDestroy'])
            ->name('category.destroy');
        Route::match(['post', 'patch'], '/category/{category}/toggle-status', [AdminController::class, 'categoryToggleStatus'])
            ->name('category.toggle-status');

        // Subcategories
        Route::get('/subcategory', [AdminController::class, 'subcategoryIndex'])
            ->name('subcategory.index');
        Route::post('/subcategory', [AdminController::class, 'subcategoryStore'])
            ->name('subcategory.store');
        Route::get('/subcategory/{subcategory}/edit', [AdminController::class, 'subcategoryEdit'])
            ->name('subcategory.edit');
        Route::put('/subcategory/{subcategory}', [AdminController::class, 'subcategoryUpdate'])
            ->name('subcategory.update');
        Route::delete('/subcategory/{subcategory}', [AdminController::class, 'subcategoryDestroy'])
            ->name('subcategory.destroy');
        Route::match(['post', 'patch'], '/subcategory/{subcategory}/toggle-status', [AdminController::class, 'subcategoryToggleStatus'])
            ->name('subcategory.toggle-status');

        // Jobs Management & Reports
        Route::get('/jobs', [AdminController::class, 'manageJob'])
            ->name('manageJob');
        Route::patch('/jobs/{job_id}/approve', [AdminController::class, 'approveJob'])
            ->name('jobs.approve');
        Route::patch('/jobs/{job_id}/reject', [AdminController::class, 'rejectJob'])
            ->name('jobs.reject');
        Route::get('/jobs/{job_id}/view', [AdminController::class, 'viewJob'])
            ->name('jobs.view');
        Route::get('/jobs/{job_id}/reject-form', [AdminController::class, 'showRejectForm'])
            ->name('jobs.rejectForm');

        Route::get('/reports/jobs/excel', [AdminController::class, 'exportJobsExcel'])
            ->name('reports.jobs.excel');
        Route::get('/reports/jobs', [AdminController::class, 'jobReport'])
            ->name('jobReport');
        Route::get('/reports/employers/excel', [AdminController::class, 'exportEmployersExcel'])
            ->name('reports.employers.excel');
        Route::get('/reports/employers', [AdminController::class, 'employerReport'])
            ->name('employerReport');
        Route::get('/reports/employees/excel', [AdminController::class, 'exportEmployeesExcel'])
            ->name('reports.employees.excel');
        Route::get('/reports/employees', [AdminController::class, 'employeeReport'])
            ->name('employeeReport');
        Route::get('/reports/applications', [AdminController::class, 'employerReport'])
            ->name('applicationsReports');

        // Queries
        Route::get('/queries', [AdminController::class, 'queryView'])
            ->name('queries.index');
        Route::get('/queries/{id}', [AdminController::class, 'showQuery'])
            ->name('queries.show');
        Route::patch('/queries/{id}/status', [AdminController::class, 'updateQueryStatus'])
            ->name('queries.status');

        Route::get('/applications', [AdminController::class, 'applications'])
            ->name('applications');
    });
});
