<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResumeAnalysis extends Model
{
    use HasFactory;

    protected $table = 'resume_analyses';

    protected $fillable = [
        'employee_id',
        'job_id',
        'resume_path',
        'resume_name',
        'file_type',
        'ats_score',
        'score_breakdown',
        'executive_summary',
        'identified_skills',
        'strengths',
        'weaknesses',
        'suggestions',
        'missing_keywords',
        'plan_type',
    ];

    protected $casts = [
        'ats_score'         => 'integer',
        'score_breakdown'   => 'array',
        'identified_skills' => 'array',
        'strengths'         => 'array',
        'weaknesses'        => 'array',
        'suggestions'       => 'array',
        'missing_keywords'  => 'array',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_id', 'job_id');
    }

    /**
     * Color helper for the score gauge / badges.
     */
    public function getScoreColorAttribute(): string
    {
        if ($this->ats_score >= 80) {
            return '#10b981'; // green
        }
        if ($this->ats_score >= 60) {
            return '#f59e0b'; // amber
        }
        return '#ef4444'; // red
    }

    /**
     * Rating text label.
     */
    public function getScoreLabelAttribute(): string
    {
        if ($this->ats_score >= 85) {
            return 'Excellent';
        }
        if ($this->ats_score >= 70) {
            return 'Good Fit';
        }
        if ($this->ats_score >= 50) {
            return 'Moderate';
        }
        return 'Needs Improvement';
    }
}
