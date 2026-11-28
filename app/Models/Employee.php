<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\ResumeAnalysis;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';

    protected $with = ['login'];

    protected $fillable = [
        'login_id',
        'full_name',
        'phone',
        'profile_image',
        'resume',
        'address',
        'highest_qualification',
        'specialization',
        'details',
        'work_experience',
        'title',
        'skills',
        'reg_date',
    ];

    protected $casts = [
        'skills' => 'array',
        'reg_date' => 'datetime',
    ];

    /**
     * Relationship: An employee profile belongs to a Login account.
     */
    public function login(): BelongsTo
    {
        return $this->belongsTo(Login::class, 'login_id');
    }

    /**
     * Relationship: An employee has many applications.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'employee_id', 'login_id');
    }

    /**
     * Relationship: An employee has many subscriptions.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'employee_id')->orderByDesc('id');
    }

    /**
     * Relationship: Latest active subscription.
     */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class, 'employee_id')
            ->where('status', 'active')
            ->where('expires_at', '>=', now())
            ->latestOfMany();
    }

    /**
     * Check if employee has an active premium subscription.
     */
    public function getIsPremiumAttribute(): bool
    {
        return $this->activeSubscription !== null;
    }

    public function isPremium(): bool
    {
        return (bool) $this->is_premium;
    }

    /**
     * Relationship: An employee has many resume analyses.
     */
    public function resumeAnalyses(): HasMany
    {
        return $this->hasMany(ResumeAnalysis::class, 'employee_id')->latest();
    }

    /**
     * Get monthly resume analysis quota info.
     * Free plan: 1 per month
     * Pro plan: 10 per month
     *
     * @return array{limit: int, used: int, remaining: int, can_analyze: bool, plan: string, resets_at: string}
     */
    public function getMonthlyResumeAnalysisQuota(): array
    {
        $isPro = $this->isPremium();
        $limit = $isPro ? 10 : 1;

        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $used = $this->resumeAnalyses()
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        $remaining = max(0, $limit - $used);

        return [
            'limit'       => $limit,
            'used'        => $used,
            'remaining'   => $remaining,
            'can_analyze' => $remaining > 0,
            'plan'        => $isPro ? 'pro' : 'free',
            'resets_at'   => now()->addMonthNoOverflow()->startOfMonth()->format('M 1, Y'),
        ];
    }

    /**
     * Proxy email attribute to login account.
     */
    public function getEmailAttribute(): ?string
    {
        return $this->login?->email;
    }

    /**
     * Proxy status attribute to login account.
     */
    public function getStatusAttribute(): string
    {
        return $this->login?->status ?? 'inactive';
    }

    /**
     * Proxy email_verified_at attribute to login account.
     */
    public function getEmailVerifiedAtAttribute()
    {
        return $this->login?->email_verified_at;
    }

    /**
     * Proxy name attribute to full_name.
     */
    public function getNameAttribute(): ?string
    {
        return $this->full_name;
    }

    /**
     * Get the list of profile fields that must be filled before applying for jobs.
     */
    public function missingProfileFields(): array
    {
        $missing = [];

        if (empty(trim((string) ($this->full_name ?? '')))) {
            $missing[] = 'Full Name';
        }
        if (empty(trim((string) ($this->phone ?? '')))) {
            $missing[] = 'Phone Number';
        }
        if (empty(trim((string) ($this->address ?? '')))) {
            $missing[] = 'Address';
        }
        if (empty(trim((string) ($this->highest_qualification ?? '')))) {
            $missing[] = 'Highest Qualification';
        }
        if (empty(trim((string) ($this->specialization ?? '')))) {
            $missing[] = 'Specialization';
        }
        if (empty(trim((string) ($this->details ?? '')))) {
            $missing[] = 'Professional Summary';
        }
        if (empty($this->skills) || !is_array($this->skills) || count(array_filter($this->skills)) === 0) {
            $missing[] = 'Skills';
        }
        if (empty(trim((string) ($this->resume ?? '')))) {
            $missing[] = 'Resume / CV';
        }
        if (empty(trim((string) ($this->profile_image ?? '')))) {
            $missing[] = 'Profile Image';
        }

        return $missing;
    }

    /**
     * Check if the employee profile is completely filled.
     */
    public function isProfileComplete(): bool
    {
        return empty($this->missingProfileFields());
    }

    public function getIsProfileCompleteAttribute(): bool
    {
        return $this->isProfileComplete();
    }
}