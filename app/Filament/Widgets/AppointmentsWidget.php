<?php

namespace App\Filament\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Support\Colors\Color;

class AppointmentsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $today = now()->toDateString();

        return [
            Stat::make('New Appointments', Appointment::where('status', AppointmentStatus::New)->count())
                ->description('Total new appointments')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color(Color::Amber)
                ->chart([7, 2, 10, 3, 15, 4, 17]),

            Stat::make('Scheduled Appointments', Appointment::where('status', AppointmentStatus::Scheduled)->count())
                ->description('Total scheduled appointments')
                ->descriptionIcon('heroicon-m-calendar')
                ->color(Color::Blue)
                ->chart([2, 10, 3, 15, 4, 17, 8]),

            Stat::make('Cancelled Appointments', Appointment::where('status', AppointmentStatus::Cancelled)->count())
                ->description('Total cancelled appointments')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color(Color::Red)
                ->chart([5, 3, 7, 5, 2, 5, 4]),

            Stat::make('Completed Appointments', Appointment::where('status', AppointmentStatus::Completed)->count())
                ->description('Total completed appointments')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color(Color::Green)
                ->chart([10, 15, 8, 12, 9, 11, 13]),

            Stat::make('Rescheduled Appointments', Appointment::where('status', AppointmentStatus::Rescheduled)->count())
                ->description('Total rescheduled appointments')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color(Color::Zinc)
                ->chart([3, 5, 2, 8, 4, 6, 5]),

            Stat::make("Today's Appointments", Appointment::whereDate('date', $today)->count())
                ->description('Appointments scheduled for today')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color(Color::Amber)
                ->chart([4, 7, 6, 9, 5, 8, 3]),
        ];
    }
}
