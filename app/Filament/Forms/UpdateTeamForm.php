<?php

namespace App\Filament\Forms;

use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
class UpdateTeamForm
{
    public static function get($team): array
    {
       
        return [
            Forms\Components\ViewField::make('teamOwner')
                ->label(trans('filament-saas-panel::messages.teams.edit.owner'))
                ->hiddenLabel()
                ->view('filament-saas-panel::forms.components.team-owner', ['team' => $team]),
            SpatieMediaLibraryFileUpload::make('avatar')
                ->avatar()
                ->label(trans('filament-saas-panel::messages.teams.edit.avatar'))
                ->disabled(fn () => auth('accounts')->user()->id !== $team->account_id)
                ->collection('avatar'),
            TextInput::make('name')
                ->label(trans('filament-saas-panel::messages.teams.edit.name'))
                ->disabled(fn () => auth('accounts')->user()->id !== $team->account_id)
                ->required(),
            Select::make('currency_id')
                ->relationship('currency', 'name',
                modifyQueryUsing: fn (Builder $query) => $query->whereBelongsTo(Filament::getTenant()),
                )
                ->label(__("mada.entity.resource.currency"))
                ,
        ];
    }

    public static function sendErrorDeleteAccount(string $message): void
    {
        Notification::make()
            ->danger()
            ->title($message)
            ->send();
    }
}
