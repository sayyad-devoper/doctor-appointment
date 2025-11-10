<?php

namespace App\Filament\Resources;

use App\Actions\NewAppointmentNotificationAction;
use App\Enums\AppointmentStatus;
use App\Filament\Resources\AppointmentResource\Pages;
use App\Filament\Resources\AppointmentResource\RelationManagers;
use App\Models\Appointment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use function Illuminate\Support\defer;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\Select::make('service_id')
                    ->relationship('service', 'name')
                    ->required(),
                Forms\Components\DatePicker::make('date')
                    ->reactive()
                    ->required(),
                Forms\Components\Select::make('time')
                    ->reactive()
                    ->options(function (callable $get) {
                        $date = $get('date');

                        // Check if a date is selected
                        if (!$date) {
                            return [];
                        }

                        // Call the static method from the Appointment model
                        return Appointment::getAvailableTimeSlots($date);
                    })
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options(AppointmentStatus::class)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('service.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('time')
                    ->time('h:i A'),
                Tables\Columns\TextColumn::make('status')
                    ->searchable()
                    ->formatStateUsing(fn(AppointmentStatus $state): string => $state->getLabel())
                    ->color(fn(AppointmentStatus $state): string => $state->getColor()),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(AppointmentStatus::class)
                    ->multiple()
                    ->label('Status')
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->after(function (Tables\Actions\EditAction $action, Appointment $appointment) {
                        // Trigger the action after the appointment is updated
                        defer(fn() => app(NewAppointmentNotificationAction::class)->handle(
                            $appointment,
                            $appointment->user->email,
                            $appointment->user
                        ));
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageAppointments::route('/'),
        ];
    }

}
