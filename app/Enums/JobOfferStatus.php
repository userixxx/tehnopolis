<?php

namespace App\Enums;

enum JobOfferStatus: string
{
    case PENDING = 'pending';   // Создан, но не отправлен
    case SENT = 'sent';         // Отправлен кандидату
    case ACCEPTED = 'accepted'; // Кандидат принял
    case REJECTED = 'rejected'; // Кандидат отказался
    case EMPLOYED = 'employed'; // Кандидат приступил к работе

    /**
     * Получить метку статуса
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Подготовка',
            self::SENT => 'Отправлен',
            self::ACCEPTED => 'Принят',
            self::REJECTED => 'Отказался',
            self::EMPLOYED => 'Трудоустроен',
        };
    }

    /**
     * Получить класс для badge
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING => 'badge-secondary',
            self::SENT => 'badge-info',
            self::ACCEPTED => 'badge-success',
            self::REJECTED => 'badge-error',
            self::EMPLOYED => 'badge-primary',
        };
    }

    /**
     * Получить цвет для UI
     */
    public function color(): string
    {
        return match($this) {
            self::PENDING => '#6c757d',
            self::SENT => '#0284c7',
            self::ACCEPTED => '#16a34a',
            self::REJECTED => '#dc2626',
            self::EMPLOYED => '#7c3aed',
        };
    }
}

