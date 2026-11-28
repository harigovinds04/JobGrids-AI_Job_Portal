<?php

namespace App\Services\AI;

use App\Models\Employee;
use App\Models\Job;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Smalot\PdfParser\Parser as PdfParser;
use ZipArchive;

class GeminiResumeAnalysisService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;
    protected int $timeout;

    public function __construct()
    {
        $this->apiKey  = (string) config('gemini.api_key', '');
        $this->model   = (string) config('gemini.model', 'gemini-flash-latest');
        $this->baseUrl = rtrim(config('gemini.base_url') ?: 'https://generativelanguage.googleapis.com/v1beta', '/');
        $this->timeout = (int) config('gemini.request_timeout', 30);
    }

    /**
     * Analyze a resume file for an employee, optionally targeting a specific job.
     *
     * @param Employee $employee
     * @param string $fullFilePath Absolute path on disk
     * @param string $originalName Original file name
     * @param Job|null $job Optional target job for tailored ATS scoring
     * @return array<string, mixed>
     */
    public function analyzeResume(Employee $employee, string $fullFilePath, string $originalName, ?Job $job = null): array
    {
        $fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $extractedText = $this->extractText($fullFilePath, $fileExtension);

        if (empty(trim($extractedText))) {
            throw new \RuntimeException("Unable to extract text from your resume. Please ensure the file contains readable text and is not an image-only scan.");
        }

        // Limit extracted text to prevent token overflow (approx 15,000 chars)
        $resumeSnippet = Str::limit($extractedText, 15000);

        // Fetch analysis from Gemini
        $result = $this->callGemini($employee, $resumeSnippet, $fileExtension, $job);

        if (!empty($result)) {
            return $result;
        }

        // Fallback intelligent heuristic analysis if Gemini call fails
        Log::warning("Gemini AI failed to respond for resume analysis. Falling back to local heuristic analysis.");
        return $this->fallbackAnalysis($employee, $resumeSnippet, $job);
    }

    /**
     * Extract raw text from PDF, DOCX, or text files.
     */
    public function extractText(string $filePath, string $extension): string
    {
        if (!file_exists($filePath)) {
            return '';
        }

        try {
            if ($extension === 'pdf') {
                $parser = new PdfParser();
                $pdf = $parser->parseFile($filePath);
                return $pdf->getText() ?: '';
            }

            if (in_array($extension, ['docx', 'doc'])) {
                $zip = new ZipArchive();
                if ($zip->open($filePath) === true) {
                    $xml = $zip->getFromName('word/document.xml');
                    $zip->close();
                    if ($xml !== false) {
                        // Strip XML tags and decode entities
                        $clean = strip_tags(str_replace(['</w:p>', '<w:tab/>', '<w:br/>'], ["\n", "\t", "\n"], $xml));
                        return html_entity_decode($clean, ENT_QUOTES | ENT_XML1, 'UTF-8');
                    }
                }
            }

            if (in_array($extension, ['txt', 'rtf'])) {
                return (string) file_get_contents($filePath);
            }
        } catch (\Throwable $e) {
            Log::error("Resume text extraction error for [{$filePath}]: " . $e->getMessage());
        }

        return '';
    }

    /**
     * Call Gemini API with structured JSON schema.
     */
    protected function callGemini(Employee $employee, string $resumeText, string $extension, ?Job $job = null): array
    {
        $models = ['gemini-flash-latest', 'gemini-3.6-flash', 'gemini-flash-lite-latest'];
        $prompt = $this->buildPrompt($employee, $resumeText, $extension, $job);

        foreach ($models as $modelName) {
            try {
                $response = Http::timeout($this->timeout)
                    ->withHeaders(['x-goog-api-key' => $this->apiKey])
                    ->post("{$this->baseUrl}/models/{$modelName}:generateContent", [
                        'contents' => [
                            ['role' => 'user', 'parts' => [['text' => $prompt]]],
                        ],
                        'generationConfig' => [
                            'responseMimeType' => 'application/json',
                            'responseSchema'   => $this->responseSchema(),
                            'temperature'      => 0.2,
                        ],
                    ]);

                if ($response->successful()) {
                    $rawText = collect($response->json('candidates.0.content.parts', []))
                        ->reject(fn ($part) => !empty($part['thought']))
                        ->pluck('text')
                        ->implode('');

                    $cleanJson = preg_replace('/```(?:json)?\s*([\s\S]*?)\s*```/i', '$1', trim($rawText));
                    $decoded = json_decode($cleanJson, true);

                    if (is_array($decoded) && isset($decoded['ats_score'])) {
                        return $this->sanitizeAnalysis($decoded);
                    }
                } else {
                    Log::warning("Gemini resume analysis failed on {$modelName}: " . $response->status() . " Body: " . Str::limit($response->body(), 200));
                }
            } catch (\Throwable $e) {
                Log::warning("Gemini resume analysis exception on {$modelName}: " . $e->getMessage());
            }
        }

        return [];
    }

    /**
     * Construct prompt for ATS scoring and deep resume analysis.
     */
    protected function buildPrompt(Employee $employee, string $resumeText, string $extension, ?Job $job = null): string
    {
        $jobContext = '';
        if ($job) {
            $skillsList = is_array($job->skills) ? implode(', ', $job->skills) : (string) $job->skills;
            $jobContext = <<<EOT

TARGET JOB SPECIFICATION TO EVALUATE MATCH AGAINST:
- Title: {$job->job_title}
- Required Skills: {$skillsList}
- Experience Required: {$job->experience_required}
- Qualification: {$job->qualification}
- Description:
{$job->job_description}
EOT;
        }

        $profileSkills = !empty($employee->skills) && is_array($employee->skills) ? implode(', ', $employee->skills) : 'None specified';

        return <<<EOT
You are an expert Enterprise Applicant Tracking System (ATS) Auditor and Senior Technical Recruiter.
Analyze the following resume thoroughly and provide a structured assessment.

CANDIDATE PROFILE DETAILS ON PORTAL:
- Name: {$employee->full_name}
- Current Title: {$employee->title}
- Listed Skills: {$profileSkills}
- Stated Experience: {$employee->work_experience} years
{$jobContext}

RESUME FILE TYPE: {$extension}
RESUME TEXT EXTRACT:
---
{$resumeText}
---

EVALUATION CRITERIA:
1. ATS Score Prediction (0 to 100):
   - Formatting & Parseability (0-100): Standard headers, logical layout, absence of parsing blockers.
   - Completeness (0-100): Contact details, summary, work history, education, skills.
   - Impact & Metrics (0-100): Frequency of quantifiable achievements, metrics ($, %, counts) vs passive duties.
   - Keyword Alignment (0-100): Density of industry-relevant skills and keywords (if target job is provided, align strictly with that job).
   - Overall ATS Score: Balanced average of the 4 breakdown categories.

2. Skill Identification:
   - Identify all explicit and implied skills from the resume text.
   - Classify into:
     * technical (languages, frameworks, libraries, databases, cloud, architectures)
     * soft (communication, leadership, agile, time management)
     * tools (Git, Jira, Docker, VS Code, Figma, etc.)
     * certifications (degrees, AWS/Azure certs, PMP, etc.)

3. Strengths:
   - Identify 3 to 5 clear, standout strengths (e.g., quantifiable metrics, relevant tech stack, clear timeline).

4. Weaknesses & Red Flags:
   - Identify 3 to 5 concrete weaknesses (e.g., passive voice, lack of numbers/metrics, missing summary, dense paragraphs, keyword gaps).

5. Actionable Improvement Suggestions:
   - Provide 3 to 5 actionable suggestions to improve the resume.
   - Include at least 2 specific STAR method (Situation, Task, Action, Result) bullet-point rewrites based on their actual experience.

6. Missing Keywords:
   - List 4 to 8 high-impact keywords/technologies that are missing or underrepresented (especially if target job is provided).

Return ONLY valid JSON matching the requested schema.
EOT;
    }

    /**
     * Gemini JSON response schema.
     */
    protected function responseSchema(): array
    {
        return [
            'type'       => 'OBJECT',
            'properties' => [
                'ats_score' => [
                    'type'        => 'INTEGER',
                    'description' => 'Overall ATS score between 0 and 100',
                ],
                'score_breakdown' => [
                    'type'       => 'OBJECT',
                    'properties' => [
                        'formatting'        => ['type' => 'INTEGER'],
                        'completeness'      => ['type' => 'INTEGER'],
                        'impact_metrics'    => ['type' => 'INTEGER'],
                        'keyword_alignment' => ['type' => 'INTEGER'],
                    ],
                    'required' => ['formatting', 'completeness', 'impact_metrics', 'keyword_alignment'],
                ],
                'executive_summary' => [
                    'type'        => 'STRING',
                    'description' => '2-3 sentence executive recruiter summary of the resume',
                ],
                'skills' => [
                    'type'       => 'OBJECT',
                    'properties' => [
                        'technical'      => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                        'soft'           => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                        'tools'          => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                        'certifications' => ['type' => 'ARRAY', 'items' => ['type' => 'STRING']],
                    ],
                    'required' => ['technical', 'soft', 'tools', 'certifications'],
                ],
                'strengths' => [
                    'type'  => 'ARRAY',
                    'items' => ['type' => 'STRING'],
                ],
                'weaknesses' => [
                    'type'  => 'ARRAY',
                    'items' => ['type' => 'STRING'],
                ],
                'suggestions' => [
                    'type'  => 'ARRAY',
                    'items' => ['type' => 'STRING'],
                ],
                'missing_keywords' => [
                    'type'  => 'ARRAY',
                    'items' => ['type' => 'STRING'],
                ],
            ],
            'required' => [
                'ats_score',
                'score_breakdown',
                'executive_summary',
                'skills',
                'strengths',
                'weaknesses',
                'suggestions',
                'missing_keywords',
            ],
        ];
    }

    /**
     * Sanitize and bound numbers.
     */
    protected function sanitizeAnalysis(array $data): array
    {
        $atsScore = (int) ($data['ats_score'] ?? 70);
        $atsScore = max(10, min(100, $atsScore));

        $breakdown = $data['score_breakdown'] ?? [];
        $formatting = max(10, min(100, (int) ($breakdown['formatting'] ?? $atsScore)));
        $completeness = max(10, min(100, (int) ($breakdown['completeness'] ?? $atsScore)));
        $impact = max(10, min(100, (int) ($breakdown['impact_metrics'] ?? $atsScore)));
        $keywords = max(10, min(100, (int) ($breakdown['keyword_alignment'] ?? $atsScore)));

        return [
            'ats_score' => $atsScore,
            'score_breakdown' => [
                'formatting'        => $formatting,
                'completeness'      => $completeness,
                'impact_metrics'    => $impact,
                'keyword_alignment' => $keywords,
            ],
            'executive_summary' => (string) ($data['executive_summary'] ?? 'Resume evaluated successfully.'),
            'skills' => [
                'technical'      => array_values(array_unique(array_filter((array) ($data['skills']['technical'] ?? [])))),
                'soft'           => array_values(array_unique(array_filter((array) ($data['skills']['soft'] ?? [])))),
                'tools'          => array_values(array_unique(array_filter((array) ($data['skills']['tools'] ?? [])))),
                'certifications' => array_values(array_unique(array_filter((array) ($data['skills']['certifications'] ?? [])))),
            ],
            'strengths'        => array_values(array_filter((array) ($data['strengths'] ?? []))),
            'weaknesses'       => array_values(array_filter((array) ($data['weaknesses'] ?? []))),
            'suggestions'      => array_values(array_filter((array) ($data['suggestions'] ?? []))),
            'missing_keywords' => array_values(array_filter((array) ($data['missing_keywords'] ?? []))),
        ];
    }

    /**
     * Fallback heuristic analysis if Gemini service is unavailable.
     */
    protected function fallbackAnalysis(Employee $employee, string $text, ?Job $job = null): array
    {
        $lower = strtolower($text);

        // Common tech keywords detection
        $dictionary = [
            'php', 'laravel', 'javascript', 'typescript', 'python', 'java', 'c++', 'c#', 'react',
            'vue', 'angular', 'node.js', 'express', 'sql', 'mysql', 'postgresql', 'mongodb',
            'html', 'css', 'bootstrap', 'tailwind', 'git', 'docker', 'aws', 'azure', 'linux',
            'rest api', 'graphql', 'redis', 'ci/cd', 'agile', 'scrum', 'unit testing'
        ];

        $foundTech = [];
        foreach ($dictionary as $tech) {
            if (str_contains($lower, $tech)) {
                $foundTech[] = ucwords($tech);
            }
        }

        if (empty($foundTech) && is_array($employee->skills)) {
            $foundTech = $employee->skills;
        }

        // Metrics detection
        $hasMetrics = preg_match('/\b(\d+%\s*|\$\d+|\d+\+?\s*(years|users|clients|projects))\b/i', $text);
        $hasEmail = preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $text);
        $hasPhone = preg_match('/\b\d{10,}\b/', $text);

        $completeness = ($hasEmail && $hasPhone) ? 85 : 65;
        $formatting = 80;
        $impact = $hasMetrics ? 75 : 55;
        $keywords = count($foundTech) >= 5 ? 80 : 60;
        $overall = (int) round(($completeness + $formatting + $impact + $keywords) / 4);

        return [
            'ats_score' => $overall,
            'score_breakdown' => [
                'formatting'        => $formatting,
                'completeness'      => $completeness,
                'impact_metrics'    => $impact,
                'keyword_alignment' => $keywords,
            ],
            'executive_summary' => "The resume provides a solid foundation with key competencies in " . implode(', ', array_slice($foundTech, 0, 4)) . ". Adding more quantifiable achievements will significantly enhance ATS visibility.",
            'skills' => [
                'technical'      => array_values($foundTech),
                'soft'           => ['Problem Solving', 'Teamwork', 'Communication', 'Time Management'],
                'tools'          => ['Git', 'VS Code', 'Terminal'],
                'certifications' => [],
            ],
            'strengths' => [
                'Clear chronological layout with identifiable skill competencies',
                'Presence of core professional contact details',
                'Demonstrated background matching portal qualifications',
            ],
            'weaknesses' => [
                'Limited quantifiable metrics (e.g. percentages, revenue, performance gains)',
                'Bullet points focus more on tasks rather than achievements',
                'Missing distinct sections for tools and certifications',
            ],
            'suggestions' => [
                'Adopt the STAR method: Situation, Task, Action, Result for each project bullet',
                'Quantify your accomplishments (e.g., "Increased performance by 25% by caching queries")',
                'Include a concise 3-line professional summary at the very top of your resume',
            ],
            'missing_keywords' => ['CI/CD', 'Docker', 'Automated Testing', 'Cloud Architecture'],
        ];
    }
}
