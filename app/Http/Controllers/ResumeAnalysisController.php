<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Job;
use App\Models\ResumeAnalysis;
use App\Services\AI\GeminiResumeAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ResumeAnalysisController extends Controller
{
    protected GeminiResumeAnalysisService $analysisService;

    public function __construct(GeminiResumeAnalysisService $analysisService)
    {
        $this->analysisService = $analysisService;
    }

    /**
     * Get the authenticated employee.
     */
    protected function currentEmployee(): ?Employee
    {
        $user = auth('employee')->user() ?? auth()->user();
        return ($user && $user->isEmployee()) ? $user->employee : null;
    }

    /**
     * Resume Analyzer Main Page.
     */
    public function index(Request $request)
    {
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('login')->with('error', 'Please log in as a job seeker to access the AI Resume Analyzer.');
        }

        $quota = $employee->getMonthlyResumeAnalysisQuota();

        // Check if viewing a specific past analysis, otherwise show the latest
        $selectedId = $request->query('id');
        $currentAnalysis = null;

        if ($selectedId) {
            $currentAnalysis = ResumeAnalysis::where('employee_id', $employee->id)
                ->with('job.employer')
                ->find($selectedId);
        }

        if (!$currentAnalysis) {
            $currentAnalysis = ResumeAnalysis::where('employee_id', $employee->id)
                ->with('job.employer')
                ->latest()
                ->first();
        }

        $history = ResumeAnalysis::where('employee_id', $employee->id)
            ->with('job')
            ->latest()
            ->take(8)
            ->get();

        $activeJobs = Job::active()
            ->select('job_id', 'job_title', 'employer_id')
            ->with('employer:id,company_name')
            ->latest()
            ->take(50)
            ->get();

        return view('Employee.resume_analyzer', compact(
            'employee',
            'quota',
            'currentAnalysis',
            'history',
            'activeJobs'
        ));
    }

    /**
     * Run an AI Resume Analysis.
     */
    public function analyze(Request $request)
    {
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('login')->with('error', 'Please log in as a job seeker.');
        }

        // Enforce monthly quota: Free plan 1/month, Pro plan 10/month
        $quota = $employee->getMonthlyResumeAnalysisQuota();

        if (!$quota['can_analyze']) {
            if ($quota['plan'] === 'free') {
                return redirect()->route('employee.resume.analyzer')
                    ->with('quota_exhausted', true)
                    ->with('error', 'You have used your 1 free AI Resume Analysis for this month. Upgrade to AI Career Pro for 10 analyses per month, deep STAR method rewrites, and job-targeted matching!');
            }

            return redirect()->route('employee.resume.analyzer')
                ->with('quota_exhausted', true)
                ->with('error', "You have reached your limit of 10 AI Resume Analyses for this month. Your quota will reset on {$quota['resets_at']}.");
        }

        $source = $request->input('resume_source', 'existing');

        $fullPath = null;
        $relativeStoragePath = null;
        $originalFileName = 'resume.pdf';

        if ($source === 'upload') {
            $request->validate([
                'resume_file' => 'required|file|mimes:pdf,docx,doc|max:5120',
                'target_job_id' => 'nullable|string|exists:jobs,job_id',
            ]);

            $file = $request->file('resume_file');
            $originalFileName = $file->getClientOriginalName();
            $relativeStoragePath = $file->store('employee_resumes', 'public');
            $fullPath = Storage::disk('public')->path($relativeStoragePath);

            // If user checked "Make this my primary profile resume"
            if ($request->boolean('update_profile_resume')) {
                if ($employee->resume) {
                    Storage::disk('public')->delete($employee->resume);
                }
                $employee->update(['resume' => $relativeStoragePath]);
            }
        } else {
            // Use existing profile resume
            $request->validate([
                'target_job_id' => 'nullable|string|exists:jobs,job_id',
            ]);

            if (empty($employee->resume) || !Storage::disk('public')->exists($employee->resume)) {
                return redirect()->route('employee.resume.analyzer')
                    ->with('error', 'You do not have a resume uploaded on your profile yet. Please upload a resume file below.');
            }

            $relativeStoragePath = $employee->resume;
            $fullPath = Storage::disk('public')->path($relativeStoragePath);
            $originalFileName = basename($relativeStoragePath);
        }

        // Optional target job
        $targetJob = null;
        if ($request->filled('target_job_id')) {
            $targetJob = Job::where('job_id', $request->input('target_job_id'))->first();
        }

        try {
            $result = $this->analysisService->analyzeResume($employee, $fullPath, $originalFileName, $targetJob);

            $extension = strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION)) ?: 'pdf';

            $analysis = ResumeAnalysis::create([
                'employee_id'       => $employee->id,
                'job_id'            => $targetJob?->job_id,
                'resume_path'       => $relativeStoragePath,
                'resume_name'       => $originalFileName,
                'file_type'         => $extension,
                'ats_score'         => $result['ats_score'],
                'score_breakdown'   => $result['score_breakdown'],
                'executive_summary' => $result['executive_summary'],
                'identified_skills' => $result['skills'],
                'strengths'         => $result['strengths'],
                'weaknesses'        => $result['weaknesses'],
                'suggestions'       => $result['suggestions'],
                'missing_keywords'  => $result['missing_keywords'],
                'plan_type'         => $quota['plan'],
            ]);

            $newQuota = $employee->getMonthlyResumeAnalysisQuota();

            return redirect()->route('employee.resume.analyzer', ['id' => $analysis->id])
                ->with('success', "Resume analyzed successfully! You have used {$newQuota['used']} of {$newQuota['limit']} analyses for this month.");

        } catch (\Throwable $e) {
            Log::error('Resume analysis failed: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

            return redirect()->route('employee.resume.analyzer')
                ->with('error', 'Failed to analyze resume: ' . $e->getMessage());
        }
    }

    /**
     * 1-Click Sync extracted skills directly into employee profile.
     */
    public function syncSkills(Request $request, int $id)
    {
        $employee = $this->currentEmployee();

        if (!$employee) {
            return redirect()->route('login')->with('error', 'Please log in as a job seeker.');
        }

        $analysis = ResumeAnalysis::where('employee_id', $employee->id)->findOrFail($id);

        $identified = $analysis->identified_skills ?? [];
        $tech = (array) ($identified['technical'] ?? []);
        $tools = (array) ($identified['tools'] ?? []);

        $newSkills = array_unique(array_merge($tech, $tools));

        if (empty($newSkills)) {
            return back()->with('warning', 'No new skills to synchronize from this analysis.');
        }

        // Merge with existing employee skills
        $existing = is_array($employee->skills) ? $employee->skills : [];
        $merged = array_values(array_unique(array_merge($existing, $newSkills)));

        $employee->update(['skills' => $merged]);

        return back()->with('success', 'Successfully synchronized ' . count($newSkills) . ' skills from your resume into your profile!');
    }
}
