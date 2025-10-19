<?php

namespace App\Enums;

enum ExperienceLevel: string
{
    case NO_EXPERIENCE = 'no_experience';
    case ONE_TO_THREE_YEARS = '1-3_years';
    case THREE_TO_FIVE_YEARS = '3-5_years';
    case FIVE_PLUS_YEARS = '5+_years';

    /**
     * Get human readable label for the experience level.
     */
    public function label(): string
    {
        return match($this) {
            self::NO_EXPERIENCE => 'Без опыта',
            self::ONE_TO_THREE_YEARS => '1-3 года',
            self::THREE_TO_FIVE_YEARS => '3-5 лет',
            self::FIVE_PLUS_YEARS => '5+ лет',
        };
    }

    /**
     * Get all experience level values as array.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all experience levels with labels.
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $level) {
            $options[$level->value] = $level->label();
        }
        return $options;
    }

    /**
     * Safely get label for experience level, with fallback for invalid values.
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
                '0' => 'Без опыта',
                '1' => '1-3 года',
                '2' => '3-5 лет',
                '3' => '5+ лет',
                default => 'Не указано'
            };
        }
    }
}
