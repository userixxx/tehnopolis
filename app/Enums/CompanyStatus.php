<?php

namespace App\Enums;

enum CompanyStatus: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case SUSPENDED = 'suspended';

    /**
     * Get human readable label for the status.
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'На модерации',
            self::APPROVED => 'Одобрена',
            self::REJECTED => 'Отклонена',
            self::SUSPENDED => 'Заблокирована',
        };
    }

    /**
     * Get CSS class for status badge.
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::PENDING => 'badge-warning',
            self::APPROVED => 'badge-success',
            self::REJECTED => 'badge-error',
            self::SUSPENDED => 'badge-error',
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
