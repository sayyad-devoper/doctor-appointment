<?php

namespace App\Helpers;

class StatusHelper
{
    public static function getStatusBadge(string $status): string
    {
        $status = ucfirst(str_replace('_', ' ', $status));

        $class = match ($status) {
            'New' => 'badge-warning',
            'Scheduled', 'Rescheduled', 'Completed' => 'badge-success',
            'Cancelled' => 'badge-danger',
            default => 'badge-secondary',
        };

        return sprintf('<span class="badge %s">%s</span>', $class, ucfirst($status));
    }

    public static function getStatusLabel(string $status): string
    {
        return ucfirst(str_replace('_', ' ', $status));
    }
}
