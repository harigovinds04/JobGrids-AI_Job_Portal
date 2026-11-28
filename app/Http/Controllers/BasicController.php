<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Job;
use App\Models\Employer;
use Illuminate\Support\Facades\DB;

class BasicController extends Controller
{
    public function index()
    {
        $categories = Category::active()->take(8)->get();
        $jobs = Job::with(['location', 'employer'])->active()->latest()->take(4)->get();
        
        $popularKeywords = Job::active()
            ->select('job_title', DB::raw('count(*) as total'))
            ->groupBy('job_title')
            ->orderByDesc('total')
            ->take(4)
            ->pluck('job_title');
            
        return view('Basic.index', compact('categories', 'jobs', 'popularKeywords'));
    }

    public function browseJobs(Request $request, $id = null)
    {
        $categories = Category::active()->get(); 
        $jobQuery = Job::active();

        if ($id) {
            $subCategoryIds = Subcategory::where('category_id', $id)->pluck('subcategory_id');
            $jobQuery->whereIn('subcategory_id', $subCategoryIds);
        }

        if ($request->filled('keyword')) {
            $jobQuery->where('job_title', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('location')) {
            $jobQuery->where('location_id', 'like', '%' . $request->location . '%');
        }

        $jobs = $jobQuery->get();
        
        return view('Basic.browse_job', compact('categories', 'jobs'));
    }

    public function jobDetails($id)
    {
        $job = Job::with(['employer', 'location.district'])->findOrFail($id);
        
        return view('Basic.job_details', compact('job'));
    }

    public function listEmployers()
    {
        $employers = Employer::with(['login', 'jobs'])
            ->where(function ($query) {
                $query->whereHas('login', fn($q) => $q->where('status', 'active'))
                      ->orWhere('status', 'Approved');
            })
            ->latest('reg_date')
            ->get();

        return view('Basic.EmpList', compact('employers'));
    }

    public function employerDetails($id)
    {
        $jobs = Employer::with(['login', 'jobs.location.district'])->findOrFail($id);

        return view('Basic.EmpDetails', compact('jobs'));
    }
}
