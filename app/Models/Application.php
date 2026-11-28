<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    use HasFactory;

    /**
     * Primary key configuration.
     */
    protected $primaryKey = 'application_id';

    /**
     * Pipeline Stage Constants
     */
    public const STAGE_PENDING   = 'pending';
    public const STAGE_REVIEWED  = 'reviewed';
    public const STAGE_INTERVIEW = 'interview';
    public const STAGE_ACCEPTED  = 'accepted';
    public const STAGE_REJECTED  = 'rejected';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'employee_id',
        'job_id',
        'application_status',
        'applied_date',
    ];

    /**
     * Accessor: Dynamically fetch candidate resume from related employee record via employee_id foreign key.
     */
    public function getResumeAttribute(): ?string
    {
        return $this->employee?->resume;
    }

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'applied_date' => 'datetime',
    ];

    /**
     * Clean, professional ATS recruitment pipeline stages
     *
     * @return array<string, array>
     */
    public static function getStages(): array
    {
        return [
            self::STAGE_PENDING => [
                'key'         => self::STAGE_PENDING,
                'label'       => 'Application Received',
                'short_label' => 'Received',
                'step'        => 1,
                'badge_class' => 'status-pending',
                'icon'        => 'lni lni-inbox',
                'description' => 'New submission received and queued for initial screening.',
            ],
            self::STAGE_REVIEWED => [
                'key'         => self::STAGE_REVIEWED,
                'label'       => 'Under Review',
                'short_label' => 'Under Review',
                'step'        => 2,
                'badge_class' => 'status-reviewed',
                'icon'        => 'lni lni-search',
                'description' => 'Candidate profile, resume, and qualifications under active evaluation.',
            ],
            self::STAGE_INTERVIEW => [
                'key'         => self::STAGE_INTERVIEW,
                'label'       => 'Interview Stage',
                'short_label' => 'Interview',
                'step'        => 3,
                'badge_class' => 'status-interview',
                'icon'        => 'lni lni-calendar',
                'description' => 'Candidate shortlisted and moved to the interview assessment stage.',
            ],
            self::STAGE_ACCEPTED => [
                'key'         => self::STAGE_ACCEPTED,
                'label'       => 'Offer Issued',
                'short_label' => 'Offer Issued',
                'step'        => 4,
                'badge_class' => 'status-accepted',
                'icon'        => 'lni lni-checkmark-circle',
                'description' => 'Formal employment offer has been issued to the candidate.',
            ],
            self::STAGE_REJECTED => [
                'key'         => self::STAGE_REJECTED,
                'label'       => 'Application Closed(Rejected)',
                'short_label' => 'Closed',
                'step'        => null,
                'badge_class' => 'status-rejected',
                'icon'        => 'lni lni-close',
                'description' => 'Application process has been formally concluded.',
            ],
        ];
    }

    /**
     * Stages available for an employer to update an application to.
     * Excludes the initial default submission stage ('pending' / Application Received).
     *
     * @return array<string, array>
     */
    public static function getEmployerUpdateStages(): array
    {
        $stages = self::getStages();
        unset($stages[self::STAGE_PENDING]);

        return $stages;
    }

    /**
     * Determine whether the application has reached a terminal closed/rejected state.
     */
    public function isClosed(): bool
    {
        return strtolower($this->application_status ?? '') === self::STAGE_REJECTED;
    }

    /**
     * Alias for isClosed().
     */
    public function isRejected(): bool
    {
        return $this->isClosed();
    }

    /**
     * Accessor: Human-friendly label for current application stage.
     */
    public function getStatusLabelAttribute(): string
    {
        $stages = self::getStages();
        $key = strtolower($this->application_status ?? '');

        return $stages[$key]['label'] ?? ucfirst($this->application_status ?? 'Unknown');
    }

    /**
     * Accessor: Short label for compact tables or mobile views.
     */
    public function getStatusShortLabelAttribute(): string
    {
        $stages = self::getStages();
        $key = strtolower($this->application_status ?? '');

        return $stages[$key]['short_label'] ?? ucfirst($this->application_status ?? 'Unknown');
    }

    /**
     * Accessor: Explanatory description for current stage.
     */
    public function getStatusDescriptionAttribute(): string
    {
        $stages = self::getStages();
        $key = strtolower($this->application_status ?? '');

        return $stages[$key]['description'] ?? '';
    }

    /**
     * Accessor: CSS class for status pill/badge styling.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        $stages = self::getStages();
        $key = strtolower($this->application_status ?? '');

        return $stages[$key]['badge_class'] ?? 'status-pending';
    }

    /**
     * Accessor: Pipeline step number (1 to 4, or null if rejected).
     */
    public function getStatusStepAttribute(): ?int
    {
        $stages = self::getStages();
        $key = strtolower($this->application_status ?? '');

        return $stages[$key]['step'] ?? 1;
    }

    /**
     * Relationship: An application belongs to an employee (via login_id).
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'login_id');
    }

    /**
     * Relationship: An application belongs to a job (via job_id).
     */
    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_id', 'job_id');
    }

    /**
     * Relationship: An application has one interview schedule.
     */
    public function interview(): HasOne
    {
        return $this->hasOne(Interview::class, 'application_id', 'application_id');
    }
}