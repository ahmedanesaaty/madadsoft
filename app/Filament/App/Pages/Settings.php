<?php

namespace App\Filament\App\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Auth;

class Settings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.app.pages.settings';
    protected static ?int $navigationSort = 999;

    public static function getNavigationLabel(): string
    {
        return 'الإعدادات';
    }

    public function getTitle(): string
    {
        return 'إعدادات الحساب';
    }

    public static function getNavigationGroup(): ?string
    {
        return null;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('logout')
                ->label('تسجيل الخروج')
                ->icon('heroicon-o-arrow-right-on-rectangle')
                ->color('danger')
                ->action(function () {
                    Auth::logout();
                    return redirect('/');
                }),
        ];
    }
}
