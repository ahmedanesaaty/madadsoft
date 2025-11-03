<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyResource\Pages;
use App\Models\Company;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use App\Models\Account as OwnerAccount;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationGroup = 'إدارة الشركات';
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'الشركات';
    protected static ?string $modelLabel = 'شركة';
    protected static ?string $pluralModelLabel = 'الشركات';
    protected static ?int $navigationSort = 2;

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    TextInput::make('name')->label('اسم الشركة')->required(),
                    Toggle::make('is_active')->label('نشط')->inline(false),
                ]),

                Grid::make(2)->schema([
                    DateTimePicker::make('blocked_until')->label('محظور حتى')->seconds(false),
                    TextInput::make('blocked_reason')->label('سبب الحظر')->maxLength(255),
                ]),

                Grid::make(2)->schema([
                    Select::make('license_status')->label('حالة الترخيص')->options([
                        'active' => 'مفعل',
                        'inactive' => 'غير مفعل',
                    ])->required(),
                    DateTimePicker::make('license_expires_at')->label('انتهاء الترخيص')->seconds(false),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('name')->label('الاسم')->searchable()->sortable(),
                TextColumn::make('owner.username')->label('مستخدم المالك')->searchable(),
                TextColumn::make('owner.phone')->label('هاتف المالك')->searchable(),
                IconColumn::make('is_active')->label('نشط')->boolean()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('blocked_until')->label('محظور حتى')->dateTime('Y-m-d H:i')->sortable(),
                BadgeColumn::make('license_status')->label('الترخيص')->colors([
                    'success' => 'active',
                    'danger' => 'inactive',
                ])->formatStateUsing(fn ($state) => $state === 'active' ? 'مفعل' : 'غير مفعل'),
                TextColumn::make('license_expires_at')->label('انتهاء الترخيص')->dateTime('Y-m-d H:i')->sortable(),
                TextColumn::make('created_at')->label('أنشئت')->since(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('license_status')->label('الترخيص')->options([
                    'active' => 'مفعل',
                    'inactive' => 'غير مفعل',
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تحرير'),
                Action::make('block')
                    ->label('حظر مؤقت')
                    ->icon('heroicon-m-no-symbol')
                    ->color('warning')
                    ->form([
                        Select::make('duration')->label('المدة')->options([
                            '1d' => 'يوم',
                            '7d' => '7 أيام',
                            '1m' => 'شهر',
                            '3m' => '3 أشهر',
                            '1y' => 'سنة',
                        ])->required(),
                        TextInput::make('blocked_reason')->label('سبب الحظر')->maxLength(255),
                    ])
                    ->modalWidth('sm')
                    ->action(function (array $data, Company $record) {
                        $start = now();
                        $until = match ($data['duration']) {
                            '1d' => (clone $start)->addDay(),
                            '7d' => (clone $start)->addDays(7),
                            '1m' => (clone $start)->addMonth(),
                            '3m' => (clone $start)->addMonths(3),
                            '1y' => (clone $start)->addYear(),
                            default => (clone $start)->addDays(7),
                        };
                        $record->forceFill([
                            'blocked_until' => $until,
                            'blocked_reason' => $data['blocked_reason'] ?? null,
                            'is_active' => false,
                        ])->save();
                    }),
                Action::make('unblock')
                    ->label('إلغاء الحظر')
                    ->icon('heroicon-m-check')
                    ->color('success')
                    ->visible(fn (Company $record) => ! is_null($record->blocked_until))
                    ->requiresConfirmation()
                    ->action(fn (Company $record) => $record->forceFill(['blocked_until' => null, 'blocked_reason' => null])->save()),
                Action::make('toggleActive')
                    ->label('تبديل تنشيط')
                    ->icon('heroicon-m-power')
                    ->color('gray')
                    ->action(fn (Company $record) => $record->forceFill(['is_active' => ! $record->is_active])->save()),
                Action::make('license')
                    ->label('ترخيص الشركة')
                    ->icon('heroicon-m-key')
                    ->color('primary')
                    ->form([
                        Select::make('license_status')->label('الحالة')->options([
                            'active' => 'مفعل',
                            'inactive' => 'غير مفعل',
                        ])->required(),
                        Select::make('duration')->label('المدة')->options([
                            '1m' => 'شهر',
                            '3m' => '3 أشهر',
                            '6m' => '6 أشهر',
                            '1y' => 'سنة',
                        ]),
                    ])
                    ->modalWidth('sm')
                    ->action(function (array $data, Company $record) {
                        $expires = null;
                        if ($data['license_status'] === 'active') {
                            $start = now();
                            $expires = match ($data['duration']) {
                                '1m' => (clone $start)->addMonth(),
                                '3m' => (clone $start)->addMonths(3),
                                '6m' => (clone $start)->addMonths(6),
                                '1y' => (clone $start)->addYear(),
                                default => null,
                            };
                        }
                        $record->forceFill([
                            'license_status' => $data['license_status'],
                            'license_expires_at' => $expires,
                        ])->save();
                    }),
                Action::make('sendOtp')
                    ->label('إرسال مصادقة للمالك')
                    ->icon('heroicon-m-paper-airplane')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(function (Company $record) {
                        $owner = $record->owner;
                        if ($owner instanceof OwnerAccount) {
                            $otp = (string) random_int(100000, 999999);
                            $owner->otp_code = $otp;
                            $owner->otp_activated_at = null;
                            $owner->save();
                        }
                    })
                    ->modalDescription('سيتم توليد رمز مصادقة جديد لحساب مالك الشركة.'),
                Action::make('createUser')
                    ->label('إنشاء مستخدم للشركة')
                    ->icon('heroicon-m-user-plus')
                    ->color('success')
                    ->form([
                        TextInput::make('name')->label('الاسم')->required(),
                        TextInput::make('username')->label('اسم المستخدم')->required(),
                        TextInput::make('phone')->label('الهاتف')->required(),
                        TextInput::make('password')->label('كلمة المرور')->password()->required(),
                    ])
                    ->modalWidth('sm')
                    ->action(function (array $data, Company $record) {
                        $user = new OwnerAccount();
                        $user->name = $data['name'];
                        $user->username = $data['username'];
                        $user->phone = $data['phone'];
                        $user->password = bcrypt($data['password']);
                        $user->entity_id = $record->id;
                        $user->is_active = true;
                        $user->save();
                    }),
                Action::make('details')
                    ->label('تفاصيل')
                    ->icon('heroicon-m-eye')
                    ->modalHeading('تفاصيل الشركة')
                    ->modalWidth('lg')
                    ->form(fn (Company $record) => [
                        Grid::make(2)->schema([
                            TextInput::make('id')->label('#')->default((string) $record->id)->disabled(),
                            TextInput::make('name')->label('الاسم')->default($record->name)->disabled(),
                            TextInput::make('owner_user')->label('مستخدم المالك')->default(optional($record->owner)->username)->disabled(),
                            TextInput::make('owner_phone')->label('هاتف المالك')->default(optional($record->owner)->phone)->disabled(),
                            TextInput::make('is_active')->label('نشط')->default($record->is_active ? 'نعم' : 'لا')->disabled(),
                            TextInput::make('blocked_until')->label('محظور حتى')->default(optional($record->blocked_until)?->format('Y-m-d H:i'))->disabled(),
                            TextInput::make('license')->label('الترخيص')->default($record->license_status === 'active' ? 'مفعل' : 'غير مفعل')->disabled(),
                            TextInput::make('license_expires_at')->label('انتهاء الترخيص')->default(optional($record->license_expires_at)?->format('Y-m-d H:i'))->disabled(),
                            TextInput::make('users_count')->label('عدد المستخدمين')->default((string) $record->users()->count())->disabled(),
                            TextInput::make('trips_count')->label('عدد الرحلات')->default((string) $record->newTrips()->count())->disabled(),
                            TextInput::make('bookings_count')->label('عدد الحجوزات')->default((string) $record->Tripbookings()->count())->disabled(),
                        ]),
                        Textarea::make('blocked_reason')->label('سبب الحظر')->default($record->blocked_reason)->disabled(),
                    ])
                    ->modalSubmitAction(false),
                Tables\Actions\DeleteAction::make()->label('حذف'),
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
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}


