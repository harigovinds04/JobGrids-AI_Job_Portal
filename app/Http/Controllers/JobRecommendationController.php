<?php

namespace App\Http\Controllers;

use App\Services\AI\GeminiJobRecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class JobRecommendationController extends Controller
{
    protected GeminiJobRecommendationService $recommendationService;

    public function __construct(GeminiJobRecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    /**
     * Dedicated Job Recommendations Page for Employees.
     */
    public function index(Request $request)
    {
        $user = auth('employee')->user() ?? auth()->user();
        $employee = ($user && $user->isEmployee()) ? $user->employee : null;

        if (!$employee) {
            return redirect()->route('home')->with('error', 'Please log in as a job seeker to view your personalized job recommendations.');
        }

        $isPremium = $employee->isPremium();

        $result = $this->recommendationService->generateRecommendations(
            $employee,
            $isPremium ? 10 : 3,
            $request->boolean('refresh')
        );

        $jobs = $result['jobs'];
        $source = $result['source'];

        // Generate Career Guidance & 90-Day Roadmap (unlocked for Pro, preview for Free)
        $careerGuidance = $this->recommendationService->generateCareerGuidance(
            $employee,
            $request->boolean('refresh')
        );

        return view('Employee.job_recommendations', compact('employee', 'jobs', 'source', 'isPremium', 'careerGuidance'));
    }

    /**
     * JSON API Endpoint for AI Assistant Widget.
     */
    public function recommendations(Request $request)
    {
        try {
            $user = auth('employee')->user() ?? auth()->user();
            $employee = ($user && $user->isEmployee()) ? $user->employee : null;

            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please log in as an employee to view AI recommendations.'
                ], 401);
            }

            $isPremium = $employee->isPremium();

            // ?refresh=1 skips the cached result (used by the widget's Refresh button)
            $result = $this->recommendationService->generateRecommendations(
                $employee,
                $isPremium ? 10 : 3,
                $request->boolean('refresh')
            );

            return response()->json([
                'success'    => true,
                'source'     => $result['source'],
                'is_premium' => $isPremium,
                'jobs'       => $result['jobs'],
                'employee'   => [
                    'name'                  => $employee->full_name,
                    'skills'                => $employee->skills ?? [],
                    'highest_qualification' => $employee->highest_qualification ?? 'Not set',
                    'specialization'        => $employee->specialization ?? '',
                    'work_experience'       => (int) $employee->work_experience,
                    'summary'               => $employee->details ?? '',
                ],
            ]);

        } catch (\Throwable $e) {
            Log::error('AI Job Recommendation Controller Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'We could not load recommendations right now. Please try again shortly.'
            ], 500);
        }
    }
}
