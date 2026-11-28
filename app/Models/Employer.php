<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employer extends Model
{
    protected $table = 'employers';

    protected $with = ['login'];

    protected $fillable = [
        'login_id',
        'company_name',
        'employer_name',
        'phone',
        'address',
        'logo',
        'description',
        'website',
        'id_proof',
        'reg_date',
    ];

    protected $casts = [
        'reg_date' => 'datetime',
    ];

    /**
     * Relationship: An employer belongs to a Login account.
     */
    public function login(): BelongsTo
    {
        return $this->belongsTo(Login::class, 'login_id');
    }

    /**
     * Relationship: An employer has many job postings.
     */
    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class, 'employer_id');
    }

    /**
     * Proxy email attribute to login account.
     */
    public function getEmailAttribute(): ?string
    {
        return $this->login?->email;
    }

    /**
     * Proxy status attribute to login account with normalized presentation.
     */
    public function getStatusAttribute(): string
    {
        $loginStatus = strtolower($this->login?->status ?? '');
        if ($loginStatus === 'active') {
            return 'Approved';
        }
        if ($loginStatus === 'rejected') {
            return 'Rejected';
        }
        if ($loginStatus === 'pending') {
            return 'Pending';
        }

        return ucfirst($this->attributes['status'] ?? 'Pending');
    }

    /**
     * Proxy name attribute to company name.
     */
    public function getNameAttribute(): ?string
    {
        return $this->company_name ?? $this->employer_name;
    }

    /**
     * Get the list of profile fields that must be filled before posting jobs.
     */
    public function missingProfileFields(): array
    {
        $missing = [];

        if (empty(trim((string) ($this->company_name ?? '')))) {
            $missing[] = 'Company Name';
        }
        if (empty(trim((string) ($this->employer_name ?? '')))) {
            $missing[] = 'Contact Person Name';
        }
        if (empty(trim((string) ($this->phone ?? '')))) {
            $missing[] = 'Phone Number';
        }
        if (empty(trim((string) ($this->address ?? '')))) {
            $missing[] = 'Company Address';
        }
        if (empty(trim((string) ($this->description ?? '')))) {
            $missing[] = 'Company Description';
        }
        if (empty(trim((string) ($this->logo ?? '')))) {
            $missing[] = 'Company Logo';
        }

        return $missing;
    }

    /**
     * Check if the employer profile is completely filled.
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