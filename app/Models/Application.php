<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'vacancy_id',
        'status',
        'notes',
        'ai_procent',
        'resume_path',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    /**
     * Get the applicant name (stored directly in applications table).
     */
    public function getApplicantNameAttribute(): string
    {
        return $this->full_name;
    }

    /**
     * Get the vacancy that the application belongs to.
     */
    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    /**
     * Get the user who processed the application.
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Get the job offer for this application.
     */
    public function jobOffer(): HasOne
    {
        return $this->hasOne(JobOffer::class);
    }

    /**
     * Scope a query to only include new applications.
     */
    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    /**
     * Scope a query to only include viewed applications.
     */
    public function scopeViewed($query)
    {
        return $query->where('status', 'viewed');
    }

    /**
     * Scope a query to only include invited applications.
     */
    public function scopeInvited($query)
    {
        return $query->where('status', 'invited');
    }

    /**
     * Scope a query to only include rejected applications.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Check if application is new.
     */
    public function isNew(): bool
    {
        return $this->status === 'new';
    }

    /**
     * Check if application is viewed.
     */
    public function isViewed(): bool
    {
        return $this->status === 'viewed';
    }

    /**
     * Check if application is invited.
     */
    public function isInvited(): bool
    {
        return $this->status === 'invited';
    }

    /**
     * Check if application is rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Mark application as viewed.
     */
    public function markAsViewed(): void
    {
        $this->update(['status' => 'viewed']);
    }

    /**
     * Mark application as invited.
     */
    public function markAsInvited(): void
    {
        $this->update([
            'status' => 'invited',
            'processed_at' => now(),
        ]);
    }

    /**
     * Mark application as rejected.
     */
    public function markAsRejected(string $notes = null): void
    {
        $this->update([
            'status' => 'rejected',
            'notes' => $notes,
            'processed_at' => now(),
        ]);
    }
}