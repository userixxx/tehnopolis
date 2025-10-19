<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case NEW = 'new';
    case REVIEWED = 'reviewed';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case ARCHIVED = 'archived';

    /**
     * Get human readable label for the status.
     */
    public function label(): string
    {
        return match($this) {
            self::NEW => 'Новое',
            self::REVIEWED => 'На рассмотрении',
            self::ACCEPTED => 'Принято',
            self::REJECTED => 'Отклонено',
            self::ARCHIVED => 'Архив',
        };
    }

    /**
     * Get CSS class for status badge.
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::NEW => 'badge-warning',
            self::REVIEWED => 'badge-info',
            self::ACCEPTED => 'badge-success',
            self::REJECTED => 'badge-error',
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
