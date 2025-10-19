<?php

namespace App\Filament\Clusters\Clinic_Sys\Resources\BookingUserResource\Pages;
use App\Filament\Clusters\Clinic_Sys\Resources\BookingUserResource;
use App\Notifications\BookNotifaction;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Pages\Actions;

class EditBookingUser extends EditRecord
{
    protected static string $resource = BookingUserResource::class;

    protected function getActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        //    Action::make('approve')
        //     ->label('Approve')
        //     ->icon('heroicon-o-check')
        //     ->color('success')
        //     // ->visible(fn ($record) => !$record->is_approved && auth()->user()->hasRole('super_admin'))
        //     ->action(function ($record) {
        //         $record->update(['is_approved' => true]);
        //         $record->notify(new BookNotifaction($record));
        //     }),
        ];
    }
}
