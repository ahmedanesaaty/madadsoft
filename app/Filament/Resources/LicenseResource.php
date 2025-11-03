<?php
namespace App\Filament\Resources;
use App\Filament\Resources\LicenseResource\Pages;
use App\Models\License;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LicenseResource extends Resource
{
    protected static ?string $model = License::class;
    protected static ?string $navigationGroup = 'إدارة النظام';
    protected static ?string $navigationIcon = 'heroicon-o-key';
    protected static ?string $navigationLabel = 'التراخيص';
    protected static ?string $modelLabel = 'ترخيص';
    protected static ?string $pluralModelLabel = 'التراخيص';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('company_id')->relationship('company','name')->required()->searchable(),
            Forms\Components\Select::make('system_id')->relationship('system','name')->required()->searchable(),
            Forms\Components\Select::make('status')->options([
                'inactive' => 'inactive',
                'active'   => 'active',
                'expired'  => 'expired',
            ])->required(),
            Forms\Components\DatePicker::make('valid_until'),
            Forms\Components\KeyValue::make('meta')->keyLabel('key')->valueLabel('value'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('company.name')->label('Company')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('system.name')->label('System')->searchable()->sortable(),
            Tables\Columns\BadgeColumn::make('status')->colors([
                'danger' => 'inactive',
                'success' => 'active',
                'warning' => 'expired',
            ])->sortable(),
            Tables\Columns\TextColumn::make('valid_until')->date()->sortable(),
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLicenses::route('/'),
            'create' => Pages\CreateLicense::route('/create'),
            'edit' => Pages\EditLicense::route('/{record}/edit'),
        ];
    }
}
