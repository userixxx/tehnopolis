<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'company_id',
        'position',
        'salary',
        'start_date',
        'end_date',
        'employment_type',
        'notes',
        'created_by',
        'application_id',
        'job_offer_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the company that the employee worked for.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the user who created this record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the application that led to this employment.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Get the job offer that led to this employment.
     */
    public function jobOffer(): BelongsTo
    {
        return $this->belongsTo(JobOffer::class);
    }

    /**
     * Scope a query to only include current employees.
     */
    public function scopeCurrent($query)
    {
        return $query->whereNull('end_date');
    }

    /**
     * Scope a query to only include former employees.
     */
    public function scopeFormer($query)
    {
        return $query->whereNotNull('end_date');
    }

    /**
     * Scope a query to only include employees of a specific company.
     */
    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Scope a query to only include employees with a specific name.
     */
    public function scopeForEmployee($query, string $fullName)
    {
        return $query->where('full_name', 'like', "%{$fullName}%");
    }

    /**
     * Scope a query to only include employees with a specific employment type.
     */
    public function scopeWithEmploymentType($query, string $employmentType)
    {
        return $query->where('employment_type', $employmentType);
    }

    /**
     * Check if employee is currently working.
     */
    public function isCurrent(): bool
    {
        return is_null($this->end_date);
    }

    /**
     * Check if employee is former.
     */
    public function isFormer(): bool
    {
        return !is_null($this->end_date);
    }

    /**
     * Get the duration of employment in days.
     */
    public function getEmploymentDurationInDays(): int
    {
        $endDate = $this->end_date ?? now();
        return $this->start_date->diffInDays($endDate);
    }

    /**
     * Get the duration of employment in months.
     */
    public function getEmploymentDurationInMonths(): int
    {
        $endDate = $this->end_date ?? now();
        return $this->start_date->diffInMonths($endDate);
    }

    /**
     * Get the duration of employment in years.
     */
    public function getEmploymentDurationInYears(): float
    {
        $endDate = $this->end_date ?? now();
        return round($this->start_date->diffInDays($endDate) / 365, 1);
    }

    /**
     * Get employment type description.
     */
    public function getEmploymentTypeDescription(): string
    {
        $descriptions = [
            'full_time' => 'Полная занятость',
            'part_time' => 'Частичная занятость',
            'contract' => 'Договор',
            'internship' => 'Стажировка',
        ];

        return $descriptions[$this->employment_type] ?? $this->employment_type;
    }

    /**
     * End employment.
     */
    public function endEmployment(): void
    {
        $this->update(['end_date' => now()]);
    }
}