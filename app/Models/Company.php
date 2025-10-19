<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Company extends Model
{
    protected $fillable = [
        'name',
        'inn',
        'description',
        'logo_path',
        'contact_person',
        'phone',
        'email',
        'website',
        'platform_id',
        'status',
        'approved_at',
        'approved_by',
        'resume_bank_access_status',
        'resume_bank_access_requested_at',
        'resume_bank_access_approved_at',
        'resume_bank_access_approved_by',
        'resume_bank_access_rejection_reason',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'resume_bank_access_requested_at' => 'datetime',
        'resume_bank_access_approved_at' => 'datetime',
    ];

    /**
     * Получить площадку ОЭЗ
     */
    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    /**
     * Получить пользователей компании
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the resume bank access requests for this company.
     */
    public function resumeBankAccessRequests(): HasMany
    {
        return $this->hasMany(ResumeBankAccessRequest::class);
    }

    /**
     * Получить вакансии компании
     */
    public function vacancies(): HasMany
    {
        return $this->hasMany(Vacancy::class);
    }

    /**
     * Получить заявки компании через вакансии
     */
    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(Application::class, Vacancy::class);
    }

    /**
     * Получить историю сотрудников компании
     */
    public function employeeHistory(): HasMany
    {
        return $this->hasMany(EmployeeHistory::class);
    }

    /**
     * Получить настройки компании
     */
    public function settings(): HasMany
    {
        return $this->hasMany(CompanySetting::class);
    }

    /**
     * Получить кто одобрил компанию
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope для одобренных компаний
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope для компаний на модерации
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Получить настройку компании
     */
    public function getSetting(string $key, $default = null)
    {
        $setting = $this->settings()->where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Установить настройку компании
     */
    public function setSetting(string $key, $value): void
    {
        $this->settings()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    public function approve(User $user): void
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);
    }

    public function reject(User $user): void
    {
        $this->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
        ]);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Получить кто одобрил доступ к банку резюме
     */
    public function resumeBankAccessApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resume_bank_access_approved_by');
    }

    /**
     * Запросить доступ к банку резюме
     */
    public function requestResumeBankAccess(User $user): ResumeBankAccessRequest
    {
        if ($this->hasResumeBankAccess()) {
            throw new \InvalidArgumentException('У компании уже есть доступ к банку резюме.');
        }

        if ($this->hasRequestedResumeBankAccess()) {
            throw new \InvalidArgumentException('Запрос на доступ к банку резюме уже отправлен.');
        }

        return $this->resumeBankAccessRequests()->create([
            'requested_by' => $user->id,
            'status' => 'pending',
        ]);
    }

    /**
     * Одобрить доступ к банку резюме
     */
    public function approveResumeBankAccess(User $admin): void
    {
        $request = $this->getLatestResumeBankAccessRequest();
        
        if (!$request || !$request->isPending()) {
            throw new \InvalidArgumentException('Нет активного запроса на доступ к банку резюме.');
        }

        $request->approve($admin);
    }

    /**
     * Отклонить доступ к банку резюме
     */
    public function rejectResumeBankAccess(User $admin, string $reason): void
    {
        $request = $this->getLatestResumeBankAccessRequest();
        
        if (!$request || !$request->isPending()) {
            throw new \InvalidArgumentException('Нет активного запроса на доступ к банку резюме.');
        }

        $request->reject($admin, $reason);
    }

    /**
     * Проверить, есть ли доступ к банку резюме
     */
    public function hasResumeBankAccess(): bool
    {
        return $this->resumeBankAccessRequests()
            ->where('status', 'approved')
            ->exists();
    }

    /**
     * Проверить, запрошен ли доступ к банку резюме
     */
    public function hasRequestedResumeBankAccess(): bool
    {
        return $this->resumeBankAccessRequests()
            ->where('status', 'pending')
            ->exists();
    }

    /**
     * Получить последний запрос доступа к банку резюме
     */
    public function getLatestResumeBankAccessRequest()
    {
        return $this->resumeBankAccessRequests()
            ->latest()
            ->first();
    }

    /**
     * Scope для компаний с доступом к банку резюме
     */
    public function scopeWithResumeBankAccess($query)
    {
        return $query->where('resume_bank_access_status', 'approved');
    }

    /**
     * Scope для компаний, запросивших доступ к банку резюме
     */
    public function scopeWithResumeBankAccessRequest($query)
    {
        return $query->whereHas('resumeBankAccessRequests', function ($q) {
            $q->where('status', 'pending');
        });
    }
}
