<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Job;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * Send message to the AI Chatbot and get response.
     */
    public function sendMessage(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'message' => 'required|string|max:1000',
            ]);

            $userMessage = trim($validated['message']);
            $history = session()->get('chatbot_history', []);

            $reply = null;

            // 1. Direct deterministic skill matching when the user asks for jobs based on their skills
            if ($this->isSkillBasedRecommendationQuery($userMessage)) {
                $skillReply = $this->matchJobsBySkills($userMessage);
                if ($skillReply !== null) {
                    $reply = $skillReply;
                }
            }

            // 2. Attempt Gemini AI response with live portal context (for conversational / platform queries)
            if (empty($reply)) {
                $reply = $this->askGemini($userMessage, $history);
            }

            // 3. If Gemini AI did not produce a reply, use intelligent local fallback
            if (empty($reply)) {
                $reply = $this->fallbackAssistant($userMessage);
            }

            // Keep last 10 turns in session history
            $history[] = ['role' => 'user', 'text' => $userMessage];
            $history[] = ['role' => 'model', 'text' => $reply];
            if (count($history) > 10) {
                $history = array_slice($history, -10);
            }
            session()->put('chatbot_history', $history);

            return response()->json([
                'success' => true,
                'reply'   => $reply,
            ]);
        } catch (\Throwable $e) {
            Log::error('Chatbot sendMessage error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            // Resilient fallback so the user always gets a response
            $userMessage = (string) $request->input('message', '');
            $reply = $this->fallbackAssistant($userMessage);

            return response()->json([
                'success' => true,
                'reply'   => $reply,
            ]);
        }
    }

    /**
     * Reset the chatbot session history.
     */
    public function resetChat(): JsonResponse
    {
        session()->forget('chatbot_history');

        return response()->json([
            'success' => true,
            'message' => 'Chat session reset successfully.',
        ]);
    }

    /**
     * Call Gemini API with live portal context.
     */
    protected function askGemini(string $userMessage, array $history): ?string
    {
        $apiKey = config('gemini.api_key');
        if (empty($apiKey)) {
            return null;
        }

        $systemInstruction = $this->buildSystemInstruction();

        // Models to try in order of availability and speed
        $models = ['gemini-flash-lite-latest', 'gemini-flash-latest', 'gemini-3.8-flash'];

        // Build contents payload with past history
        $contents = [];

        foreach ($history as $turn) {
            $contents[] = [
                'role'  => $turn['role'] === 'user' ? 'user' : 'model',
                'parts' => [['text' => $turn['text']]],
            ];
        }

        $contents[] = [
            'role'  => 'user',
            'parts' => [['text' => $userMessage]],
        ];

        foreach ($models as $model) {
            try {
                $response = Http::timeout(6)
                    ->withHeaders(['x-goog-api-key' => $apiKey])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                        'systemInstruction' => [
                            'parts' => [['text' => $systemInstruction]],
                        ],
                        'contents' => $contents,
                        'generationConfig' => [
                            'temperature'     => 0.1,
                            'maxOutputTokens' => 700,
                        ],
                    ]);

                if ($response->successful()) {
                    $rawText = collect($response->json('candidates.0.content.parts', []))
                        ->reject(fn ($p) => ! empty($p['thought']))
                        ->pluck('text')
                        ->implode('');

                    $cleaned = trim($rawText);
                    if (! empty($cleaned)) {
                        return $cleaned;
                    }
                } else {
                    Log::warning("Gemini chatbot attempt failed on {$model}: " . $response->status());
                }
            } catch (\Throwable $e) {
                Log::warning("Gemini chatbot exception on {$model}: " . $e->getMessage());
            }
        }

        return null;
    }

    /**
     * Build rich system instruction including real-time portal statistics, active jobs, and required skills.
     */
    protected function buildSystemInstruction(): string
    {
        try {
            $activeJobCount = Job::active()->count();
            $categories = Category::pluck('category_name')->take(8)->implode(', ');

            $sampleJobs = Job::active()
                ->with(['employer', 'location.district'])
                ->latest()
                ->take(20)
                ->get()
                ->map(function ($j) {
                    $comp = optional($j->employer)->company_name ?? 'Confidential';
                    $loc = optional($j->location)->name ?? 'Various Locations';
                    $sal = $j->salary ? "₹{$j->salary} - ₹{$j->max_salary} LPA" : 'Competitive';
                    $skills = is_array($j->skills) ? implode(', ', $j->skills) : ($j->skills ?? 'Not specified');
                    $url = "/job_details/{$j->id}";
                    return "- [{$j->job_title}]({$url}) at {$comp} | Location: {$loc} | Type: {$j->employment_type} | Salary: {$sal} | Required Skills: [{$skills}]";
                })
                ->implode("\n");
        } catch (\Throwable $e) {
            Log::warning('Error building chatbot system instruction: ' . $e->getMessage());
            $activeJobCount = 0;
            $categories = '';
            $sampleJobs = '';
        }

        return <<<TEXT
You are the official AI Assistant for JobPortal (JobGrids), a modern recruitment and job search web platform.
You reside as a friendly chatbot on the landing page of the website.

Platform Overview:
- Platform Links:
  - Browse All Jobs: `/browse_job`
  - About Us: `/about_us`
  - Contact Support: `/contact`
  - Registration / Sign In: Modal on current page (`/`)
- Total Active Jobs in Database: {$activeJobCount}
- Popular Job Categories: {$categories}

ACTIVE JOB VACANCIES (WITH REQUIRED SKILLS):
{$sampleJobs}

==================================================================
CRITICAL SKILL-BASED JOB RECOMMENDATION RULES (MANDATORY):
==================================================================
When a user asks for job recommendations based on their skills, qualifications, or background (e.g. "i have skills in c c++ java any jobs for me", "Recommend me a job for my skills: PHP and MySQL", "I know Python, are there any jobs for me?"):

1. STRICT MATCHING REQUIREMENT:
   - Identify the user's specific skills from their prompt.
   - ONLY recommend a job if AT LEAST ONE of the user's specified skills is explicitly listed in that job's `Required Skills`.
   - If a job lists one of the user's skills (for example, if user mentions C, C++, and Java, and "Junior Software Developer" requires Java), that job IS A VALID MATCH and MUST be recommended.
   - Candidates do NOT need to match every single requirement of a job, nor does a job need to require every skill the user has. If any skill overlaps, recommend that job.

2. IF ONE OR MORE JOBS MATCH:
   - Suggest ONLY the matching jobs. Format each matching job cleanly with:
     • **[Job Title](/job_details/{id})** at **[Company Name]**
       ✅ **Matching Skills:** [only the matching skills]
       📍 **Location:** [Location] | **Type:** [Job Type] | **Salary:** [Salary]
   - NEVER say "No Matching Jobs Found" if there is at least one active job whose required skills overlap with the user's skills.
   - NEVER mention or display any job that has ZERO matching skills. Do NOT say "Although we have [unrelated job]...".
   - End with: "👉 You can view full requirements and apply directly: [Browse All Jobs](/browse_job)".

3. IF NO JOBS MATCH:
   - If NONE of the active jobs mention ANY of the user's skills in their Required Skills:
   - You MUST respond with:
     "❌ **No Matching Jobs Found**\n\nWe currently do not have any active job vacancies matching your specified skills (**[user's skills]**).\n\nEmployers post new job openings on our portal regularly. We recommend checking back soon or exploring all current vacancies on our **[Browse Jobs](/browse_job)** page!"
   - STRICT RULE: Do NOT suggest or display any jobs if no skills match.

General Tone & Formatting:
- Friendly, professional, concise, and helpful.
- Format responses using Markdown (bullet points, bold text).
- Keep links clean: `[Browse Jobs](/browse_job)` or `[Job Title](/job_details/{id})`.
TEXT;
    }

    /**
     * Check if a message is asking for job recommendations based on skills.
     */
    public function isSkillBasedRecommendationQuery(string $message): bool
    {
        $lower = strtolower($message);

        // Explicit skill intent phrases
        if (preg_match('/\b(skill|skills|recommend|recommendation|suitable|fit|stack|i know|experience in|proficient in|familiar with|background in|knowledge of)\b/i', $lower)) {
            return true;
        }

        // Job query asking for jobs with specific technologies/skills
        if (preg_match('/\b(job|jobs|vacanc|opening|openings|work|position|positions)\b/i', $lower)) {
            $extracted = $this->extractSkillsFromMessage($message);
            if (! empty($extracted)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Extract skill keywords from user query.
     */
    public function extractSkillsFromMessage(string $message): array
    {
        $msg = trim($message);

        // Pattern matching for phrases that introduce skills
        $patterns = [
            '/(?:i\s+have\s+)?skills?\s+(?:in|are|is|include|like|such as)?\s*:?\s*(.+)$/i',
            '/(?:i\s+(?:know|have|am\s+skilled\s+in|am\s+proficient\s+in|have\s+experience\s+in|have\s+knowledge\s+of))\s*:?\s*(.+)$/i',
            '/(?:jobs?|openings?|vacanc(?:y|ies))\s+(?:for|in|with|requiring)\s*:?\s*(.+)$/i',
            '/(?:recommend|suggest)\s+(?:me\s+)?(?:a\s+)?jobs?\s+(?:for|with|based\s+on)\s*:?\s*(.+)$/i',
            '/^([a-zA-Z0-9\+#\.\/\s,]+?)\s+(?:jobs?|openings?|developer|engineer|positions?)\b/i',
        ];

        $extractedStr = null;
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $msg, $matches)) {
                $extractedStr = $matches[1];
                break;
            }
        }

        if ($extractedStr === null) {
            $extractedStr = $msg;
        }

        // Strip trailing questions / conversational fillers
        $extractedStr = preg_replace('/\b(any\s+jobs?(\s+for\s+me)?|are\s+there\s+any\s+jobs?(\s+for\s+me)?|what\s+jobs?(\s+can\s+i\s+get)?|can\s+you\s+recommend.*|please\s+recommend.*|suggest\s+me.*|for\s+me|available\??)\b.*/i', '', $extractedStr);
        $extractedStr = trim($extractedStr, " ,.:;?!\t\n\r");

        // Comprehensive tech & domain skill vocabulary
        $knownSkills = [
            'c++', 'c#', '.net', 'asp.net', 'react.js', 'react js', 'node.js', 'node js', 'vue.js', 'vue js',
            'next.js', 'next js', 'angular', 'rest api', 'rest apis', 'android studio', 'network security',
            'cybersecurity fundamentals', 'ethical hacking', 'machine learning', 'data analysis',
            'data visualization', 'manual testing', 'software testing', 'test cases', 'bug reporting',
            'financial reporting', 'bank reconciliation', 'ms excel', 'scikit-learn', 'vulnerability assessment',
            'problem solving', 'java', 'python', 'php', 'javascript', 'html', 'css', 'sql', 'mysql', 'git',
            'dart', 'flutter', 'linux', 'windows', 'tally', 'excel', 'pandas', 'numpy', 'matplotlib', 'sdlc',
            'stlc', 'siem', 'c', 'r', 'go', 'golang', 'rust', 'ruby', 'rails', 'swift', 'kotlin', 'docker',
            'kubernetes', 'aws', 'azure', 'gcp', 'devops', 'ui/ux', 'figma', 'photoshop', 'illustrator',
            'django', 'flask', 'laravel', 'spring', 'spring boot', 'bookkeeping', 'gst'
        ];

        $foundSkills = [];
        $workingStr = strtolower($extractedStr);

        foreach ($knownSkills as $ks) {
            $quoted = preg_quote($ks, '/');
            // Safe boundary matching that supports +, #, .
            $pattern = '/(?<![a-zA-Z0-9\+#])' . $quoted . '(?![a-zA-Z0-9\+#])/i';
            if (preg_match($pattern, $workingStr, $m, PREG_OFFSET_CAPTURE)) {
                $pos = $m[0][1];
                $foundSkills[$ks] = $pos;
                // Replace matched skill with spaces so substrings (e.g. 'c' in 'c++') don't falsely match
                $workingStr = preg_replace($pattern, ' ', $workingStr, 1);
            }
        }

        // Also check if raw string split by comma/slash gave additional skills
        $splits = preg_split('/[,\|\/&]|\band\b/i', $extractedStr);
        $ignoreWords = ['job', 'jobs', 'developer', 'engineer', 'fresher', 'experience', 'skills', 'skill', 'me', 'any', 'my', 'i have', 'i know', 'for me', 'any jobs for me', 'any jobs', 'what jobs', 'openings'];
        foreach ($splits as $part) {
            $clean = trim(strtolower($part));
            $clean = trim(preg_replace('/\b(i have|skills in|my skills are|i know|for me)\b/i', '', $clean));
            if ($clean === '' || in_array($clean, array_keys($foundSkills), true) || in_array($clean, $ignoreWords, true)) {
                continue;
            }
            // If this part is composed solely of skills already extracted, don't duplicate
            $wordsInPart = preg_split('/\s+/', $clean);
            $allKnown = true;
            foreach ($wordsInPart as $w) {
                if (! array_key_exists($w, $foundSkills)) {
                    $allKnown = false;
                    break;
                }
            }
            if ($allKnown && count($wordsInPart) > 1) {
                continue;
            }
            if (strlen($clean) > 1) {
                $foundSkills[$clean] = 999;
            }
        }

        // Sort by appearance order in original query
        asort($foundSkills);

        return array_values(array_unique(array_keys($foundSkills)));
    }

    /**
     * Compare a job skill against a user skill with exact and alias support.
     */
    public function areSkillsMatching(string $jobSkill, string $userSkill): bool
    {
        $j = strtolower(trim($jobSkill));
        $u = strtolower(trim($userSkill));

        $j = trim($j, " .");
        $u = trim($u, " .");

        if ($j === '' || $u === '') {
            return false;
        }

        // Direct exact match
        if ($j === $u) {
            return true;
        }

        // Explicitly forbid false friend matches
        $falseFriends = [
            ['java', 'javascript'],
            ['java', 'js'],
            ['c', 'c++'],
            ['c', 'c#'],
            ['c', 'css'],
            ['r', 'react'],
            ['r', 'rust'],
            ['r', 'ruby'],
            ['go', 'google'],
        ];
        foreach ($falseFriends as $pair) {
            if (($j === $pair[0] && $u === $pair[1]) || ($j === $pair[1] && $u === $pair[0])) {
                return false;
            }
        }

        // Synonym / alias groups
        $aliasGroups = [
            ['javascript', 'js'],
            ['typescript', 'ts'],
            ['node.js', 'nodejs', 'node js', 'node'],
            ['react.js', 'reactjs', 'react js', 'react'],
            ['vue.js', 'vuejs', 'vue js', 'vue'],
            ['next.js', 'nextjs', 'next js', 'next'],
            ['c++', 'cpp'],
            ['c#', 'csharp', 'c-sharp'],
            ['.net', 'dotnet', 'asp.net'],
            ['rest api', 'rest apis', 'restful api', 'rest api\'s'],
            ['excel', 'ms excel', 'microsoft excel'],
            ['golang', 'go'],
            ['postgresql', 'postgres'],
            ['mysql', 'sql'],
        ];

        foreach ($aliasGroups as $group) {
            if (in_array($j, $group, true) && in_array($u, $group, true)) {
                return true;
            }
        }

        // Multi-word phrase matches (e.g. "software testing" and "manual testing" for "testing")
        if (strlen($u) >= 4 && strlen($j) >= 4) {
            if (str_contains($j, $u) || str_contains($u, $j)) {
                if (str_contains($j, 'javascript') && ! str_contains($u, 'javascript')) {
                    return false;
                }
                if (str_contains($u, 'javascript') && ! str_contains($j, 'javascript')) {
                    return false;
                }
                return true;
            }
        }

        return false;
    }

    /**
     * Skill matching engine used by the chatbot.
     * Compares user input against required skills of active jobs.
     */
    protected function matchJobsBySkills(string $message): ?string
    {
        try {
            $skills = $this->extractSkillsFromMessage($message);

            $activeJobs = Job::active()
                ->with(['employer', 'location.district'])
                ->get();

            if ($activeJobs->isEmpty()) {
                return "❌ **No Matching Jobs Found**\n\nThere are currently no active job vacancies available on the portal. Please check back later or visit [Browse Jobs](/browse_job)!";
            }

            if (empty($skills)) {
                return null;
            }

            $matchedJobs = [];

            foreach ($activeJobs as $job) {
                $jobSkills = is_array($job->skills) ? $job->skills : [];
                $matchedSkillsForJob = [];

                foreach ($jobSkills as $js) {
                    $cleanJs = trim($js);
                    if ($cleanJs === '') {
                        continue;
                    }

                    foreach ($skills as $userSkill) {
                        if ($this->areSkillsMatching($cleanJs, $userSkill)) {
                            $matchedSkillsForJob[] = $cleanJs;
                            break;
                        }
                    }
                }

                if (! empty($matchedSkillsForJob)) {
                    $matchedSkillsForJob = array_unique($matchedSkillsForJob);
                    $matchedJobs[] = [
                        'job'            => $job,
                        'matched_skills' => $matchedSkillsForJob,
                        'match_count'    => count($matchedSkillsForJob),
                    ];
                }
            }

            $userSkillsFormatted = implode(', ', array_map(function ($s) {
                return strtoupper(strlen($s) <= 3 ? $s : ucfirst($s));
            }, $skills));

            // If matching jobs found based on user's skills:
            if (! empty($matchedJobs)) {
                // Sort by highest number of matching skills
                usort($matchedJobs, fn ($a, $b) => $b['match_count'] <=> $a['match_count']);

                $output = "🎯 **Jobs Matching Your Skills:**\n\n";
                foreach ($matchedJobs as $item) {
                    $j = $item['job'];
                    $comp = optional($j->employer)->company_name ?? 'Confidential';
                    $loc = optional($j->location)->name ?? 'Various Locations';
                    $sal = $j->salary ? "₹{$j->salary} - ₹{$j->max_salary} LPA" : 'Competitive';
                    $matchedStr = implode(', ', $item['matched_skills']);
                    $url = "/job_details/{$j->id}";

                    $output .= "• **[{$j->job_title}]({$url})** at **{$comp}**\n";
                    $output .= "  ✅ **Matching Skills:** {$matchedStr}\n";
                    $output .= "  📍 **Location:** {$loc} | **Type:** {$j->employment_type} | **Salary:** {$sal}\n\n";
                }
                $output .= "👉 You can view full requirements and apply directly: [Browse All Jobs](/browse_job)";
                return $output;
            }

            // If user mentioned skills or asked for a recommendation, but NO active job skills matched:
            return "❌ **No Matching Jobs Found**\n\nWe currently do not have any active job vacancies matching your specified skills (**{$userSkillsFormatted}**).\n\nEmployers post new job openings on our portal regularly. We recommend checking back soon or exploring all current vacancies on our **[Browse Jobs](/browse_job)** page!";
        } catch (\Throwable $e) {
            Log::warning('Error in matchJobsBySkills: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Intelligent local fallback assistant in case external AI API is unavailable.
     */
    protected function fallbackAssistant(string $message): string
    {
        $lower = strtolower($message);

        // Check for skill-based job recommendation request
        if ($this->isSkillBasedRecommendationQuery($message)) {
            $skillMatchResult = $this->matchJobsBySkills($message);
            if ($skillMatchResult !== null) {
                return $skillMatchResult;
            }
        }

        // Greetings
        if (preg_match('/\b(hi|hello|hey|good morning|good evening|greetings)\b/i', $lower)) {
            return "Hello! 👋 Welcome to **JobPortal**. I'm here to help you find jobs, guide you through registration, or recommend jobs matching your skills. How can I assist you today?";
        }

        // General Job search / Openings (when no specific skill was provided)
        if (preg_match('/\b(job|jobs|vacanc|opening|work|developer|engineer|hiring|role|position)\b/i', $lower)) {
            try {
                $jobs = Job::active()->latest()->take(3)->get();
                if ($jobs->isNotEmpty()) {
                    $list = $jobs->map(fn ($j) => "• **[{$j->job_title}](/job_details/{$j->id})** ({$j->employment_type})")->implode("\n");
                    return "We currently have active job openings available! Here are recent listings:\n\n{$list}\n\n👉 Share your specific skills with me for tailored recommendations, or explore all openings here: [Browse All Jobs](/browse_job)";
                }
            } catch (\Throwable $e) {
                Log::warning('Fallback job query error: ' . $e->getMessage());
            }
            return "You can explore all current openings, filter by category or location, and apply directly here: [Browse All Jobs](/browse_job).";
        }

        // Registration / Sign up
        if (preg_match('/\b(register|sign up|create account|join|account)\b/i', $lower)) {
            return "**Registration is simple and free!**\n\n" .
                "• **For Job Seekers:** Click the *Register* button at the top header, enter your details, verify your email with OTP, upload your resume, and start applying!\n" .
                "• **For Employers:** Click *Post a Job / Employer Registration*, provide your company information and business ID proof to start hiring top talent.\n\n" .
                "Ready to start? Click [Sign In / Register](/) on the top menu.";
        }

        // How to apply
        if (preg_match('/\b(apply|application|resume|cv)\b/i', $lower)) {
            return "**How to Apply for Jobs:**\n\n" .
                "1. [Register or Sign In](/) as a Job Seeker.\n" .
                "2. Complete your profile and upload your latest resume.\n" .
                "3. Go to [Browse Jobs](/browse_job), select a job that matches your skills, and click **Apply**.\n" .
                "4. Track your applications and scheduled interviews directly from your candidate dashboard!";
        }

        // Employer / Hiring / Post Job
        if (preg_match('/\b(employer|company|hire|post job|recruiter|post a job)\b/i', $lower)) {
            return "**For Employers & Recruiters:**\n\n" .
                "Employers can register their company on JobPortal, complete verification, and post vacancies to reach qualified candidates. After setting up your company profile, you can post jobs, review candidate resumes, and schedule interviews.\n\n" .
                "Get started by selecting **Employer Register** on the navigation bar!";
        }

        // Subscription / Premium
        if (preg_match('/\b(subscri|premium|pro|plan|pricing|price|cost|membership)\b/i', $lower)) {
            return "**AI Career Pro** is our premium subscription plan (₹399/mo) designed to accelerate your job search:\n\n" .
                "• **10+ AI Job Matches:** Deep semantic job recommendations analyzed with Gemini AI.\n" .
                "• **Improvement Suggestions:** Actionable advice on resume and qualification gaps.\n" .
                "• **Skill Gap Analysis:** Pinpoint exact missing tools & technologies.\n" .
                "• **90-Day Career Roadmap:** Personalized milestones and salary benchmarks.\n\n" .
                "👉 Explore plans & upgrade here: [AI Career Pro Plans](/employee/subscription)";
        }

        // Contact / Support
        if (preg_match('/\b(contact|support|help|query|phone|email|admin)\b/i', $lower)) {
            return "Need assistance or have questions for our team? You can send a message directly to our support team here: [Contact Support](/contact). We respond promptly!";
        }

        // Interviews
        if (preg_match('/\b(interview|schedule|meeting)\b/i', $lower)) {
            return "Once an employer reviews your job application, they can schedule an interview. You will receive notifications and can see all scheduled interviews directly inside your Job Seeker account!";
        }

        // Default smart fallback
        return "I'm your **JobPortal AI Assistant**! Here are a few things I can help you with:\n\n" .
            "• 🎯 **Skill-Based Recommendations:** Tell me your skills (e.g. *\"I know PHP and MySQL, recommend a job\"*) and I'll find matching openings.\n" .
            "• 🔍 [Browse Open Jobs](/browse_job)\n" .
            "• 📝 Learn how to register as a job seeker or employer\n" .
            "• 📞 [Contact Support](/contact)\n\n" .
            "How can I assist your career search today?";
    }
}
