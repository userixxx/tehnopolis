<?php

namespace App\Enums;

enum VacancyStatus: string
{
    case PENDING = 'pending';
    case PUBLISHED = 'published';
    case REJECTED = 'rejected';
    case CLOSED = 'closed';
    case ARCHIVED = 'archived';

    /**
     * Get human readable label for the status.
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'На модерации',
            self::PUBLISHED => 'Опубликована',
            self::REJECTED => 'Отклонена',
            self::CLOSED => 'Закрыта',
            self::ARCHIVED => 'В архиве',
        };
    }

    /**
     * Get CSS class for status badge.
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING => 'badge-warning',
            self::PUBLISHED => 'badge-success',
            self::REJECTED => 'badge-error',
            self::CLOSED => 'badge-info',
            self::ARCHIVED => 'badge-secondary',
        };
    }

    /**
     * Get all status values as array.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all statuses with labels.
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $status) {
            $options[$status->value] = $status->label();
        }
        return $options;
    }
}
