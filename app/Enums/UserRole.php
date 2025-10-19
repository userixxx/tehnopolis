<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case HR = 'hr';
    case UNIVERSITY = 'university';
    case APPLICANT = 'applicant';

    /**
     * Get human readable label for the role.
     */
    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Администратор',
            self::HR => 'HR',
            self::UNIVERSITY => 'Представитель ВУЗа',
            self::APPLICANT => 'Соискатель',
        };
    }

    /**
     * Get icon for the role.
     */
    public function icon(): string
    {
        return match($this) {
            self::ADMIN => 'admin_panel_settings',
            self::HR => 'business',
            self::UNIVERSITY => 'school',
            self::APPLICANT => 'person',
        };
    }

    /**
     * Get all role values as array.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all roles with labels.
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $role) {
            $options[$role->value] = $role->label();
        }
        return $options;
    }

    /**
     * Get roles available for registration.
     */
    public static function registrationOptions(): array
    {
        return [
            self::HR->value => self::HR->label(),
            self::UNIVERSITY->value => self::UNIVERSITY->label(),
            self::APPLICANT->value => self::APPLICANT->label(),
        ];
    }
}
