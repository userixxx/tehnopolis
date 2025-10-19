<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InternshipRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'university_id',
        'university_name',
        'contact_person',
        'phone',
        'email',
        'company_id',
        'status',
        'rejection_reason',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    public function university(): BelongsTo
    {
        return $this->belongsTo(User::class, 'university_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InternshipRequestItem::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function approve(User $user): void
    {
        $this->update([
            'status' => 'approved',
            'processed_by' => $user->id,
            'processed_at' => now(),
        ]);
    }

    public function reject(User $user, string $reason): void
    {
        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'processed_by' => $user->id,
            'processed_at' => now(),
        ]);
    }

    public function getTotalPlannedStudentsAttribute(): int
    {
        return $this->items->sum('students_planned');
    }

    public function getTotalActualStudentsAttribute(): int
    {
        return $this->items->sum('students_actual');
    }

    public function getConversionRateAttribute(): float
    {
        $planned = $this->total_planned_students;
        if ($planned === 0) {
            return 0;
        }
        return round(($this->total_actual_students / $planned) * 100, 1);
    }
}
