<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AppointmentStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case Scheduled = 'scheduled';
    case Cancelled = 'cancelled';
    case Completed = 'completed';
    case Rescheduled = 'rescheduled';

    public function getColor(): string
    {
        return match($this) {
            self::New => 'warning',
            self::Scheduled => 'info',
            self::Cancelled => 'danger',
            self::Completed => 'success',
            self::Rescheduled => 'info',
        };
    }

    public function getLabel(): string
    {
        return match($this) {
            self::New => 'New',
            self::Scheduled => 'Scheduled',
            self::Cancelled => 'Cancelled',
            self::Completed => 'Completed',
            self::Rescheduled => 'Rescheduled',
        };
    }
}
