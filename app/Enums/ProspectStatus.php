<?php

namespace App\Enums;

enum ProspectStatus: string
{
    case PENDIENTE = 'pendiente';
    case CONTACTADO = 'contactado';
    case INTERESADO = 'interesado';
    case NO_CONTESTA = 'no_contesta';
    case RECHAZADO = 'rechazado';
    case CONVERTIDO = 'convertido';

    public function label(): string
    {
        return match($this) {
            self::PENDIENTE => 'Pendiente',
            self::CONTACTADO => 'Contactado',
            self::INTERESADO => 'Interesado',
            self::NO_CONTESTA => 'No contesta',
            self::RECHAZADO => 'Rechazado',
            self::CONVERTIDO => 'Convertido a Lead',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDIENTE => 'blue',
            self::CONTACTADO => 'yellow',
            self::INTERESADO => 'teal',
            self::NO_CONTESTA => 'orange',
            self::RECHAZADO => 'red',
            self::CONVERTIDO => 'green',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
