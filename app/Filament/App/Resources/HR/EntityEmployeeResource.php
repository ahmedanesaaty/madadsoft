<?php

namespace App\Filament\App\Resources\HR;

use App\Filament\App\Resources\HR\EntityEmployeeResource\Pages;
use App\Models\EntityEmployee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Support\Facades\Hash;

class EntityEmployeeResource extends Resource
{
    protected static ?string $model = EntityEmployee::class;

    protected static bool $isScopedToTenant = false;
    protected static ?string $tenantOwnershipRelationshipName = null;

    protected static ?string $navigationGroup = '🔑 الترخيص • 👥 إدارة الموظفين • ';
    protected static ?string $navigationIcon  = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'إدارة الموظفين';
    protected static ?int    $navigationSort  = 1;

    public static function getModelLabel(): string      { return 'موظف'; }
    public static function getPluralModelLabel(): string { return 'الموظفون'; }

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    /** شارة العدد في قائمة التنقل */
    public static function getNavigationBadge(): ?string
    {
        $tenantId = optional(filament()->getTenant())->id;
        if (!$tenantId) return null;

        $count = EntityEmployee::query()
            ->where('entity_id', $tenantId)
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $tenantId = optional(filament()->getTenant())->id;
        if (!$tenantId) return null;

        $count = EntityEmployee::query()
            ->where('entity_id', $tenantId)
            ->count();

        return $count > 0 ? 'success' : null;
    }

    public static function form(Form $form): Form
    {
        $tenantId = optional(filament()->getTenant())->id;

        return $form->schema([
            // حقن entity_id من التينانت الحالي وإخفاؤه
            TextInput::make('entity_id')
                ->hidden()
                ->dehydrated(true)
                ->afterStateHydrated(function ($component, $state) {
                    if (!$state) {
                        $component->state(optional(filament()->getTenant())->id);
                    }
                })
                ->required(),

            TextInput::make('employee_name')
                ->label('اسم الموظف')
                ->required()
                ->maxLength(150)
                ->unique(
                    ignoreRecord: true,
                    modifyRuleUsing: function (Unique $rule) use ($tenantId) {
                        // تفريد الاسم داخل نفس الكيان
                        return $tenantId ? $rule->where('entity_id', $tenantId) : $rule;
                    }
                ),

            // كلمة المرور (إنشاء: مطلوبة) — تتحول إلى Hash قبل الحفظ
            TextInput::make('password')
                ->label('كلمة المرور')
                ->password()
                ->revealable()
                ->minLength(6)
                ->required(fn (string $context) => $context === 'create')
                ->dehydrated(fn ($state) => filled($state)) // لا تُرسل للداتا إلا إذا كُتبت
                ->rule('confirmed'), // يحتاج حقل password_confirmation

            TextInput::make('password_confirmation')
                ->label('تأكيد كلمة المرور')
                ->password()
                ->revealable()
                ->dehydrated(false), // لا تُحفظ في DB

            Toggle::make('active')
                ->label('مفعل')
                ->default(true),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        $tenantId = optional(filament()->getTenant())->id;

        return $table
            ->striped()
            ->columns([
                TextColumn::make('employee_name')
                    ->label('اسم الموظف')
                    ->sortable()
                    ->searchable(),

                ToggleColumn::make('active')
                    ->label('مفعل')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('أُنشئ')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->headerActions([
                // نافذة مبثّقة لإضافة موظف
                Tables\Actions\CreateAction::make()
                    ->label('موظف جديد')
                    ->icon('heroicon-o-plus')
                    ->modalHeading('إضافة موظف')
                    ->modalSubmitActionLabel('حفظ')
                    ->modalCancelActionLabel('إلغاء')
                    ->modalWidth('md')
                    ->mutateFormDataUsing(function (array $data) use ($tenantId): array {
                        $data['entity_id'] = $data['entity_id'] ?? $tenantId;
                        if (!empty($data['password'])) {
                            $data['password'] = Hash::make($data['password']);
                        }
                        return $data;
                    }),
            ])
            ->actions([
                // تعديل بنافذة مبثّقة (مع إمكانية تعديل كلمة المرور إن وُضعت)
                Tables\Actions\EditAction::make()
                    ->label('تعديل')
                    ->modalHeading('تعديل موظف')
                    ->modalSubmitActionLabel('حفظ')
                    ->modalCancelActionLabel('إلغاء')
                    ->modalWidth('md')
                    ->mutateFormDataUsing(function (array $data): array {
                        // لو تم إدخال كلمة مرور جديدة، نعمل لها Hash
                        if (!empty($data['password'])) {
                            $data['password'] = Hash::make($data['password']);
                        } else {
                            unset($data['password']); // لا تغيّر القديمة
                        }
                        return $data;
                    }),

                // إجراء مستقل لتغيير كلمة المرور (Modal)
                Action::make('changePassword')
                    ->label('تغيير كلمة المرور')
                    ->icon('heroicon-o-key')
                    ->modalHeading('تغيير كلمة المرور للموظف')
                    ->modalSubmitActionLabel('تحديث')
                    ->modalCancelActionLabel('إلغاء')
                    ->modalWidth('md')
                    ->form([
                        TextInput::make('new_password')
                            ->label('كلمة المرور الجديدة')
                            ->password()
                            ->revealable()
                            ->required()
                            ->minLength(6),
                        TextInput::make('new_password_confirmation')
                            ->label('تأكيد كلمة المرور')
                            ->password()
                            ->revealable()
                            ->required()
                            ->same('new_password'),
                    ])
                    ->action(function (EntityEmployee $record, array $data) {
                        $record->password = Hash::make($data['new_password']);
                        $record->save();
                    })
                    ->successNotificationTitle('تم تحديث كلمة المرور'),

                // تفعيل
                Action::make('license')
                    ->label('ترخيص')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (EntityEmployee $record) => !$record->active)
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد ترخيص الموظف')
                    ->modalSubmitActionLabel('نعم، ترخيص')
                    ->modalCancelActionLabel('إلغاء')
                    ->action(function (EntityEmployee $record) {
                        $record->active = true;
                        $record->save();
                    })
                    ->successNotificationTitle('تم الترخيص'),

                // إلغاء الترخيص
                Action::make('revoke')
                    ->label('إلغاء الترخيص')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (EntityEmployee $record) => $record->active)
                    ->requiresConfirmation()
                    ->modalHeading('تأكيد إلغاء الترخيص')
                    ->modalSubmitActionLabel('نعم، إلغاء')
                    ->modalCancelActionLabel('إلغاء')
                    ->action(function (EntityEmployee $record) {
                        $record->active = false;
                        $record->save();
                    })
                    ->successNotificationTitle('تم إلغاء الترخيص'),

                Tables\Actions\DeleteAction::make()
                    ->label('حذف')
                    ->modalHeading('حذف الموظف')
                    ->modalSubmitActionLabel('تأكيد الحذف')
                    ->modalCancelActionLabel('إلغاء'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
                ]),
            ]);
    }

    /** عرض سجلات التينانت الحالي فقط */
    public static function getEloquentQuery(): Builder
    {
        $tenantId = optional(filament()->getTenant())->id;
        $q = parent::getEloquentQuery()->latest();

        return $tenantId
            ? $q->where('entity_id', $tenantId)
            : $q->whereRaw('1=0');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEntityEmployees::route('/'),
            'create' => Pages\CreateEntityEmployee::route('/create'),
            'edit'   => Pages\EditEntityEmployee::route('/{record}/edit'),
        ];
    }
}
