<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProviderResource\Pages\ListProviders;
use App\Models\Provider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProviderResource extends Resource
{
    protected static ?string $model = Provider::class;

    // يظهر تحت مجموعة "إدارة الطلبات" في القائمة الجانبية
    protected static ?string $navigationGroup = 'إدارة الطلبات';
    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationLabel = 'المزودون';
    protected static ?string $modelLabel = 'مزود';
    protected static ?string $pluralModelLabel = 'المزودون';
    protected static ?int $navigationSort = 2;

    /**
     * ✅ مخطط النموذج الموحّد للإضافة والتعديل (بدون أي قيم افتراضية).
     */
    public static function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')
                ->label('اسم المزود')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('domain')
                ->label('دومين المزود')
                ->placeholder('example.com أو https://example.com')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            // لا قيم افتراضية — المستخدم يختارها بنفسه
            Forms\Components\Toggle::make('is_active')
                ->label('فعال'),
        ];
    }

    public static function form(Form $form): Form
    {
        // يستخدم نفس الـschema في حال استدعته أي صفحة لاحقًا
        return $form->schema(self::getFormSchema());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('domain')
                    ->label('الدومين')
                    ->formatStateUsing(fn ($state) => str($state)->ltrim('https://')->ltrim('http://'))
                    ->url(fn ($record) => str($record->domain)->startsWith(['http://', 'https://'])
                        ? $record->domain
                        : 'https://' . $record->domain, true)
                    ->openUrlInNewTab()
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('is_active')
                    ->label('الحالة')
                    ->colors(['success' => true, 'gray' => false])
                    ->formatStateUsing(fn ($state) => $state ? 'فعال' : 'غير فعال'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('الحالة')
                    ->trueLabel('فعال')
                    ->falseLabel('غير فعال'),
            ])
            ->actions([
                // ✏️ تعديل داخل نافذة منبثقة صغيرة
                Tables\Actions\EditAction::make()
                    ->label('تعديل')
                    ->modalHeading('تعديل مزود')
                    ->modalWidth('sm')
                    ->form(self::getFormSchema())
                    ->successNotificationTitle('تم حفظ التعديل'),
                Tables\Actions\Action::make('activate')
                    ->label('تفعيل')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->visible(fn ($record) => !$record->is_active)
                    ->action(fn ($record) => $record->update(['is_active' => 1])),
                Tables\Actions\Action::make('deactivate')
                    ->label('إلغاء التفعيل')
                    ->icon('heroicon-m-x-mark')
                    ->color('danger')
                    ->visible(fn ($record) => $record->is_active)
                    ->action(fn ($record) => $record->update(['is_active' => 0])),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('activateSelected')
                        ->label('تفعيل المحدد')
                        ->icon('heroicon-m-check')
                        ->color('success')
                        ->action(fn ($records) => $records->each->update(['is_active' => 1])),
                    Tables\Actions\BulkAction::make('deactivateSelected')
                        ->label('إلغاء تفعيل المحدد')
                        ->icon('heroicon-m-x-mark')
                        ->color('danger')
                        ->action(fn ($records) => $records->each->update(['is_active' => 0])),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProviders::route('/'),
        ];
    }
}
