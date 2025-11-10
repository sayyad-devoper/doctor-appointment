<?php

namespace App\Filament\Resources\AppointmentResource\Pages;

use App\Enums\AppointmentStatus;
use App\Filament\Resources\AppointmentResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Builder;

class ManageAppointments extends ManageRecords
{
    protected static string $resource = AppointmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(),
            'new' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', AppointmentStatus::New)),
            'scheduled' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', AppointmentStatus::Scheduled)),
            'cancelled' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', AppointmentStatus::Cancelled)),
            'completed' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', AppointmentStatus::Completed)),
            'rescheduled' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', AppointmentStatus::Rescheduled)),
            'today' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->whereDate('date', today())),
        ];
    }
}
