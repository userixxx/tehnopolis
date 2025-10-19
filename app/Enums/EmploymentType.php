<?php

namespace App\Enums;

enum EmploymentType: string
{
    case FULL_TIME = 'full_time';
    case PART_TIME = 'part_time';
    case CONTRACT = 'contract';
    case INTERNSHIP = 'internship';

    /**
     * Get human readable label for the employment type.
     */
    public function label(): string
    {
        return match($this) {
            self::FULL_TIME => 'Полная занятость',
            self::PART_TIME => 'Частичная занятость',
            self::CONTRACT => 'Договор',
            self::INTERNSHIP => 'Стажировка',
        };
    }

    /**
     * Get all employment type values as array.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all employment types with labels.
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $type) {
            $options[$type->value] = $type->label();
        }
        return $options;
    }

    /**
     * Safely get label for employment type, with fallback for invalid values.
     */
    public static function safeLabel(?string $value): string
    {
        if ($value === null) {
            return 'Не указано';
        }
        
        try {
            return self::from($value)->label();
        } catch (\ValueError $e) {
            // Fallback for invalid values
            return match($value) {
                '0', '1' => 'Полная занятость',
                '2' => 'Частичная занятость',
                '3' => 'Договор',
                '4' => 'Стажировка',
                default => 'Не указано'
            };
        }
    }
}
