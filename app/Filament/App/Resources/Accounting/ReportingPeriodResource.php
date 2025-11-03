<?php

namespace App\Filament\App\Resources\Accounting;

use App\Filament\App\Resources\Accounting\ReportingPeriodResource\Pages;
use App\Models\Accounts\ReportingPeriod;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReportingPeriodResource extends Resource
{
    protected static ?string $model = ReportingPeriod::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 7;

    public static function getNavigationLabel(): string
    {
        return trans('mada.period.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('mada.period.label');
    }

    public static function getLabel(): string
    {
        return trans('mada.period.single');
    }

    public static function getNavigationGroup(): ?string
    {
        return trans('mada.navGroups.settingAccount');
    }

    /**
     * إخفاء «الفترات المالية» في لوحة app فقط.
     * لإظهاره لاحقاً بدون تعديل الكود: ضع في .env
     * SHOW_REPORTING_PERIODS=true
     */
    public static function shouldRegisterNavigation(): bool
    {
        $panel = filament()->getCurrentPanel();

        // مفتاح تشغيل عام من البيئة/الكونفج
        $forceShow = (bool) config('app.show_reporting_periods', env('SHOW_REPORTING_PERIODS', false));

        if ($forceShow) {
            return true; // أظهره دائماً لو الميزة مفعّلة
        }

        // إخفاء فقط داخل لوحة app
        return !($panel && $panel->getId() === 'app');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('period_count')
                ->label(__("mada.period.resource.count"))
                ->required(),

            Forms\Components\TextInput::make('calendar_year')
                ->maxLength(4)
                ->label(__("mada.period.resource.year"))
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('period_count')
                    ->numeric()
                    ->label(__("mada.period.resource.count"))
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label(__("mada.period.resource.status")),

                Tables\Columns\TextColumn::make('calendar_year')
                    ->label(__("mada.period.resource.year")),

                Tables\Columns\TextColumn::make('closing_date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ManageReportingPeriods::route('/'),
        ];
    }
}
