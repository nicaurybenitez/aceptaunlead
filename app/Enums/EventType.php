<?php

namespace App\Enums;

enum EventType: string
{
    case CREATE = 'create';
    case ACCEPT = 'accept';
    case CANCEL = 'cancel';
    case STATUS_CHANGE = 'status_change';
    case FILE_UPLOAD = 'file_upload';
    case FILE_DELETE = 'file_delete';
    case ADMIN_ASSIGN = 'admin_assign';

    public function label(): string
    {
        return match($this) {
            self::CREATE => 'Lead creado',
            self::ACCEPT => 'Lead aceptado',
            self::CANCEL => 'Lead cancelado',
            self::STATUS_CHANGE => 'Estado cambiado',
            self::FILE_UPLOAD => 'Archivo subido',
            self::FILE_DELETE => 'Archivo eliminado',
            self::ADMIN_ASSIGN => 'Reasignado por admin',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::CREATE => 'plus-circle',
            self::ACCEPT => 'check-circle',
            self::CANCEL => 'x-circle',
            self::STATUS_CHANGE => 'refresh',
            self::FILE_UPLOAD => 'upload',
            self::FILE_DELETE => 'trash',
            self::ADMIN_ASSIGN => 'user-switch',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
