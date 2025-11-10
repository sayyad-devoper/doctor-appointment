<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Review;
use App\Models\Video;
use App\Models\User;
use App\Models\Service;
use Filament\Support\Colors\Color;

class GeneralWidgets extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Reviews', Review::count())
                ->description('Number of reviews submitted')
                ->descriptionIcon('heroicon-o-star')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color(Color::Green),
            Stat::make('Total Videos', Video::count())
                ->description('Number of videos uploaded')
                ->descriptionIcon('heroicon-o-video-camera')
                ->chart([2, 10, 3, 15, 4, 17, 8])
                ->color(Color::Red),
            Stat::make('Total Patients', User::where('role', 'patient')->count())
                ->description('Registered patients')
                ->descriptionIcon('heroicon-o-user-group')
                ->chart([15, 4, 17, 8, 12, 5, 18])
                ->color(Color::Amber),
            Stat::make('Total Services', Service::count())
                ->description('Available services')
                ->descriptionIcon('heroicon-o-briefcase')
                ->chart([5, 18, 9, 14, 6, 11, 20])
                ->color(Color::Blue),
        ];
    }
}
