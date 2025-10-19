<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
        'role',
        'full_name',
        'phone',
        'is_active',
        'rejection_reason',
        'approved_at',
        'approved_by',
        'impersonated_by',
        'impersonated_at',
        'impersonation_data',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'approved_at' => 'datetime',
            'impersonated_at' => 'datetime',
            'impersonation_data' => 'array',
        ];
    }

    /**
     * Get the company that the user belongs to.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the activity logs for the user.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Get the employee history records created by the user.
     */
    public function createdEmployeeHistory(): HasMany
    {
        return $this->hasMany(EmployeeHistory::class, 'created_by');
    }

    /**
     * Get the user who approved this user.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get users approved by this user.
     */
    public function approvedUsers(): HasMany
    {
        return $this->hasMany(User::class, 'approved_by');
    }

    /**
     * Get messages sent by this user.
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Get messages received by this user.
     */
    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'recipient_id');
    }

    /**
     * Scope a query to only include active users.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include approved users.
     */
    public function scopeApproved($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include pending users.
     */
    public function scopePending($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Check if user is approved.
     */
    public function isApproved(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Check if user is pending approval.
     */
    public function isPending(): bool
    {
        return $this->is_active === false;
    }

    /**
     * Check if user is rejected.
     */
    public function isRejected(): bool
    {
        return $this->is_active === false;
    }

    /**
     * Scope a query to only include users with a specific role.
     */
    public function scopeWithRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is HR.
     */
    public function isHr(): bool
    {
        return $this->role === 'hr';
    }

    /**
     * Check if user is university representative.
     */
    public function isUniversity(): bool
    {
        return $this->role === 'university';
    }

    /**
     * Check if user is an applicant.
     */
    public function isApplicant(): bool
    {
        return $this->role === 'applicant';
    }

    /**
     * Get the activity log options.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'role', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Get the user who is impersonating this user.
     */
    public function impersonator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'impersonated_by');
    }

    /**
     * Get users being impersonated by this user.
     */
    public function impersonatedUsers(): HasMany
    {
        return $this->hasMany(User::class, 'impersonated_by');
    }

    /**
     * Check if user is being impersonated.
     */
    public function isImpersonated(): bool
    {
        return !is_null($this->impersonated_by);
    }

    /**
     * Check if user is impersonating someone.
     */
    public function isImpersonating(): bool
    {
        return $this->impersonatedUsers()->exists();
    }

    /**
     * Start impersonating another user.
     */
    public function startImpersonating(User $targetUser): void
    {
        // Проверяем, что не пытаемся имперсонировать самого себя
        if ($this->id === $targetUser->id) {
            throw new \InvalidArgumentException('Нельзя имперсонировать самого себя.');
        }

        // Проверяем, что целевой пользователь не имперсонирует кого-то уже
        if ($targetUser->isImpersonated()) {
            throw new \InvalidArgumentException('Целевой пользователь уже имперсонируется кем-то.');
        }

        // Сохраняем данные текущего пользователя
        $this->update([
            'impersonation_data' => [
                'original_user_id' => $this->id,
                'original_role' => $this->role,
                'original_company_id' => $this->company_id,
                'started_at' => now()->toISOString(),
            ]
        ]);

        // Обновляем данные целевого пользователя
        $targetUser->update([
            'impersonated_by' => $this->id,
            'impersonated_at' => now(),
        ]);
    }

    /**
     * Stop impersonating.
     */
    public function stopImpersonating(): void
    {
        $impersonatedUser = $this->impersonatedUsers()->first();
        
        if ($impersonatedUser) {
            $impersonatedUser->update([
                'impersonated_by' => null,
                'impersonated_at' => null,
            ]);
        }

        $this->update([
            'impersonation_data' => null,
        ]);
    }

    /**
     * Get the original user data when impersonating.
     */
    public function getOriginalUserData(): ?array
    {
        return $this->impersonation_data;
    }

    /**
     * Get the currently impersonated user.
     */
    public function getImpersonatedUser(): ?User
    {
        return $this->impersonatedUsers()->first();
    }
}