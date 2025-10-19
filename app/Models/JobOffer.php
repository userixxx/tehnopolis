<?php

namespace App\Models;

use App\Enums\JobOfferStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class JobOffer extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'salary_gross',
        'cover_letter',
        'status',
        'sent_at',
        'responded_at',
        'sent_by',
    ];

    protected $casts = [
        'salary_gross' => 'decimal:2',
        'sent_at' => 'datetime',
        'responded_at' => 'datetime',
        'status' => JobOfferStatus::class,
    ];

    /**
     * Получить заявку, к которой относится оффер
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Получить пользователя, который отправил оффер
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    /**
     * Scope для отправленных офферов
     */
    public function scopeSent($query)
    {
        return $query->where('status', JobOfferStatus::SENT);
    }

    /**
     * Scope для принятых офферов
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', JobOfferStatus::ACCEPTED);
    }

    /**
     * Scope для отклоненных офферов
     */
    public function scopeRejected($query)
    {
        return $query->where('status', JobOfferStatus::REJECTED);
    }

    /**
     * Отправить оффер
     */
    public function send(): void
    {
        $this->update([
            'status' => JobOfferStatus::SENT,
            'sent_at' => now(),
        ]);
    }

    /**
     * Принять оффер
     */
    public function accept(): void
    {
        $this->update([
            'status' => JobOfferStatus::ACCEPTED,
            'responded_at' => now(),
        ]);
    }

    /**
     * Отметить, что кандидат приступил к работе
     */
    public function markAsEmployed(): void
    {
        DB::transaction(function () {
            // Обновляем статус оффера
            $this->update([
                'status' => JobOfferStatus::EMPLOYED,
            ]);

            // Загружаем связанные данные
            $this->load(['application.vacancy']);
            
            // Создаём запись в истории трудоустройства
            EmployeeHistory::create([
                'full_name' => $this->application->full_name,
                'email' => $this->application->email,
                'phone' => $this->application->phone,
                'company_id' => $this->application->vacancy->company_id,
                'position' => $this->application->vacancy->title,
                'salary' => $this->salary_gross,
                'start_date' => now(),
                'employment_type' => $this->application->vacancy->employment_type ?? 'full_time',
                'application_id' => $this->application_id,
                'job_offer_id' => $this->id,
                'created_by' => $this->sent_by,
            ]);
        });
    }

    /**
     * Отклонить оффер
     */
    public function reject(): void
    {
        $this->update([
            'status' => JobOfferStatus::REJECTED,
            'responded_at' => now(),
        ]);
    }

    /**
     * Проверить, отправлен ли оффер
     */
    public function isSent(): bool
    {
        return $this->status === JobOfferStatus::SENT;
    }

    /**
     * Проверить, принят ли оффер
     */
    public function isAccepted(): bool
    {
        return $this->status === JobOfferStatus::ACCEPTED;
    }

    /**
     * Проверить, отклонен ли оффер
     */
    public function isRejected(): bool
    {
        return $this->status === JobOfferStatus::REJECTED;
    }
}

