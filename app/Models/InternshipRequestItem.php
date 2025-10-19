<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternshipRequestItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'internship_request_id',
        'specialization_id',
        'course',
        'start_date',
        'end_date',
        'students_planned',
        'students_actual',
        'reserved_company_name',
        'reserved_students_count',
        'reserved_contact_person',
        'reserved_contact_phone',
        'reserved_contact_email',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(InternshipRequest::class, 'internship_request_id');
    }

    public function specialization(): BelongsTo
    {
        return $this->belongsTo(Specialization::class);
    }

    public function getDurationInDays(): int
    {
        return $this->start_date->diffInDays($this->end_date);
    }

    public function hasReservation(): bool
    {
        return !is_null($this->reserved_company_name);
    }

    public function getConversionRateAttribute(): float
    {
        if ($this->students_planned === 0) {
            return 0;
        }
        $actual = $this->students_actual ?? 0;
        return round(($actual / $this->students_planned) * 100, 1);
    }

    public function hasActualCount(): bool
    {
        return !is_null($this->students_actual);
    }
}
