<?php

namespace App\Enums;

enum DocumentType: string
{
    case FACTURA = 'factura';
    case COMPARATIVA = 'comparativa';
    case OTRO = 'otro';

    public function label(): string
    {
        return match($this) {
            self::FACTURA => 'Factura',
            self::COMPARATIVA => 'Comparativa',
            self::OTRO => 'Otro',
        };
    }

    public function isSensitive(): bool
    {
        return $this === self::FACTURA;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
