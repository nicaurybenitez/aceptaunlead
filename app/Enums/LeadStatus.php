<?php

namespace App\Enums;

enum LeadStatus: string
{
    case DISPONIBLE = 'disponible';
    case ASIGNADO = 'asignado';
    case DOCUMENTACION_PENDIENTE = 'documentacion_pendiente';
    case EN_ESTUDIO = 'en_estudio';
    case COMPARATIVA_LISTA = 'comparativa_lista';
    case PROPUESTA_PRESENTADA = 'propuesta_presentada';
    case ACEPTADO = 'aceptado';
    case EN_TRAMITE = 'en_tramite';
    case ACTIVADO = 'activado';
    case PERDIDO = 'perdido';
    case INCIDENCIA = 'incidencia';

    public function label(): string
    {
        return match($this) {
            self::DISPONIBLE => 'Disponible',
            self::ASIGNADO => 'Asignado',
            self::DOCUMENTACION_PENDIENTE => 'Documentacion pendiente',
            self::EN_ESTUDIO => 'En estudio',
            self::COMPARATIVA_LISTA => 'Comparativa lista',
            self::PROPUESTA_PRESENTADA => 'Propuesta presentada',
            self::ACEPTADO => 'Aceptado',
            self::EN_TRAMITE => 'En tramite',
            self::ACTIVADO => 'Activado',
            self::PERDIDO => 'Perdido',
            self::INCIDENCIA => 'Incidencia',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::DISPONIBLE => 'blue',
            self::ASIGNADO => 'yellow',
            self::DOCUMENTACION_PENDIENTE => 'orange',
            self::EN_ESTUDIO => 'cyan',
            self::COMPARATIVA_LISTA => 'teal',
            self::PROPUESTA_PRESENTADA => 'indigo',
            self::ACEPTADO => 'purple',
            self::EN_TRAMITE => 'violet',
            self::ACTIVADO => 'green',
            self::PERDIDO => 'red',
            self::INCIDENCIA => 'pink',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function canTransitionTo(LeadStatus $newStatus): bool
    {
        return match($this) {
            self::DISPONIBLE => in_array($newStatus, [self::ASIGNADO, self::PERDIDO]),
            self::ASIGNADO => in_array($newStatus, [self::DOCUMENTACION_PENDIENTE, self::PERDIDO, self::INCIDENCIA]),
            self::DOCUMENTACION_PENDIENTE => in_array($newStatus, [self::EN_ESTUDIO, self::PERDIDO, self::INCIDENCIA]),
            self::EN_ESTUDIO => in_array($newStatus, [self::COMPARATIVA_LISTA, self::PERDIDO, self::INCIDENCIA]),
            self::COMPARATIVA_LISTA => in_array($newStatus, [self::PROPUESTA_PRESENTADA, self::PERDIDO, self::INCIDENCIA]),
            self::PROPUESTA_PRESENTADA => in_array($newStatus, [self::ACEPTADO, self::PERDIDO, self::INCIDENCIA]),
            self::ACEPTADO => in_array($newStatus, [self::EN_TRAMITE, self::PERDIDO, self::INCIDENCIA]),
            self::EN_TRAMITE => in_array($newStatus, [self::ACTIVADO, self::PERDIDO, self::INCIDENCIA]),
            self::ACTIVADO => in_array($newStatus, [self::INCIDENCIA]),
            self::PERDIDO => false,
            self::INCIDENCIA => false,
        };
    }
}
