<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vacancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'responsibilities',
        'requirements',
        'work_type',
        'work_schedule',
        'work_location',
        'map_link',
        'probation_period',
        'salary_range',
        'additional_info',
        'promo_text',
        'ai_prompt',
        'website_link',
        'video_link',
        'company_id',
        'specialization_id',
        'platform_id',
        'status',
        'published_at',
        'auto_close_at',
        'approved_by',
    ];

    protected $casts = [
        'responsibilities' => 'array',
        'requirements' => 'array',
        'published_at' => 'datetime',
        'auto_close_at' => 'datetime',
    ];

    /**
     * Get the company that owns the vacancy.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the specialization for the vacancy.
     */
    public function specialization(): BelongsTo
    {
        return $this->belongsTo(Specialization::class);
    }

    /**
     * Get the platform for the vacancy.
     */
    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    /**
     * Get the user who approved the vacancy.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the applications for the vacancy.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Scope a query to only include published vacancies.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope a query to only include pending vacancies.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include approved vacancies.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include active vacancies (published and not closed).
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('auto_close_at')
                    ->orWhere('auto_close_at', '>', now());
            });
    }

    /**
     * Get the number of applications for this vacancy.
     */
    public function getApplicationsCountAttribute(): int
    {
        return $this->applications()->count();
    }

    /**
     * Check if vacancy is published.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Check if vacancy is pending approval.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if vacancy is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if vacancy is active (published and not closed).
     */
    public function isActive(): bool
    {
        return $this->isPublished() && 
               (is_null($this->auto_close_at) || $this->auto_close_at->isFuture());
    }
}