<?php

namespace App\Enums;

enum UserRole: string
{
    case JUNIOR = 'junior';
    case SENIOR = 'senior';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match($this) {
            self::JUNIOR => 'Junior',
            self::SENIOR => 'Senior',
            self::ADMIN => 'Administrador',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
