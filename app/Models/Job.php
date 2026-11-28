<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Application;

class Job extends Model
{
    protected $fillable = [
        'employer_id',
        'job_title',
        'job_description',
        'subcategory_id',
        'location_id',
        'experience_required',
        'employment_type',
        'qualification',
        'skills',
        'salary',
        'max_salary',
        'no_of_vacancies',
        'last_apply_date',
        'status',
    ];

    protected $casts = [
        'last_apply_date' => 'date',
        'salary' => 'decimal:2',
        'max_salary' => 'decimal:2',
        'skills' => 'array',
    ];

    /**
     * Determine if the job deadline has passed.
     */
    public function getIsExpiredAttribute(): bool
    {
        if (($this->attributes['status'] ?? null) === 'Expired') {
            return true;
        }

        if ($this->last_apply_date && $this->last_apply_date->endOfDay()->isPast()) {
            return true;
        }

        return false;
    }

    /**
     * Compute current status dynamically: if deadline has passed, it is Expired, otherwise Active.
     */
    public function getStatusAttribute($value): string
    {
        if ($value === 'Expired') {
            return 'Expired';
        }

        if ($this->last_apply_date && $this->last_apply_date->endOfDay()->isPast()) {
            return 'Expired';
        }

        return $value ?? 'Active';
    }

    /**
     * Scope query to only include active jobs whose deadline has not passed.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active')
            ->where(function ($q) {
                $q->whereNull('last_apply_date')
                  ->orWhereDate('last_apply_date', '>=', now()->toDateString());
            });
    }

    /**
     * Scope query to include expired jobs (either marked Expired or deadline has passed).
     */
    public function scopeExpired($query)
    {
        return $query->where(function ($q) {
            $q->where('status', 'Expired')
              ->orWhere(function ($sub) {
                  $sub->whereNotNull('last_apply_date')
                      ->whereDate('last_apply_date', '<', now()->toDateString());
              });
        });
    }

    /**
     * Synchronize and expire all passed deadline jobs in the database.
     */
    public static function expireDeadlines(): int
    {
        return static::where('status', 'Active')
            ->whereNotNull('last_apply_date')
            ->whereDate('last_apply_date', '<', now()->toDateString())
            ->update(['status' => 'Expired']);
    }

    public function employer()
    {
        return $this->belongsTo(Employer::class, 'employer_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id', 'subcategory_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function getDistrictAttribute()
    {
        return $this->location?->district;
    }

    public function getFormattedExperienceAttribute(): string
    {
        if ($this->experience_required === null || $this->experience_required === '') {
            return 'Not Specified';
        }

        if ((int) $this->experience_required === 0) {
            return 'Fresher';
        }

        $years = (int) $this->experience_required;
        return $years . ' ' . ($years === 1 ? 'Year' : 'Years');
    }

    public function getFormattedSalaryAttribute(): string
    {
        $min = $this->salary !== null ? (float) $this->salary : null;
        $max = $this->max_salary !== null ? (float) $this->max_salary : null;

        if (($min === null || $min <= 0) && ($max === null || $max <= 0)) {
            return 'Negotiable';
        }

        $formatNum = function (float $num): string {
            return $num == (int) $num ? (string) (int) $num : rtrim(rtrim(number_format($num, 2), '0'), '.');
        };

        if ($min !== null && $max !== null && $min > 0 && $max > 0) {
            if ($min == $max) {
                return $formatNum($min) . ' LPA';
            }
            if ($min > $max) {
                [$min, $max] = [$max, $min];
            }
            return $formatNum($min) . ' - ' . $formatNum($max) . ' LPA';
        }

        if ($min !== null && $min > 0) {
            return $formatNum($min) . ' LPA';
        }

        return $formatNum($max) . ' LPA';
    }

    protected static function booted()
    {
        static::creating(function ($job) {
            do {
                $uniqueId = strtoupper(Str::random(2));
                $jobId = "JB-0{$job->employer_id}-{$uniqueId}";
            } while (static::where('job_id', $jobId)->exists());

            $job->job_id = $jobId;

            if ($job->last_apply_date && $job->last_apply_date->endOfDay()->isPast()) {
                $job->status = 'Expired';
            }
        });

        static::saving(function ($job) {
            if ($job->last_apply_date && $job->last_apply_date->endOfDay()->isPast()) {
                $job->status = 'Expired';
            }
        });

        static::retrieved(function ($job) {
            if ($job->getRawOriginal('status') === 'Active' && $job->last_apply_date && $job->last_apply_date->endOfDay()->isPast()) {
                $job->newQuery()->where('id', $job->id)->update(['status' => 'Expired']);
                $job->setRawAttributes(array_merge($job->getAttributes(), ['status' => 'Expired']), true);
            }
        });
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function applications()
        {
            return $this->hasMany(Application::class, 'job_id', 'job_id'); 
    }
}