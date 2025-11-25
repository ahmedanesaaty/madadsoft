<?php

namespace App\Filament\Resources;

use App\Enums\SystemModule;
use App\Filament\Resources\AccountAdminResource\Pages;
use App\Models\Account;
use App\Models\Accounts\Entity;
use App\Models\ModuleRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AccountAdminResource extends Resource
{
    protected static ?string $model = Account::class;

    /* ===== تسميات الواجهة (تظهر "الشركات") ===== */
   protected static ?string $navigationGroup = 'إدارة الطلبات الشركات';
    protected static ?string $navigationIcon   = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel  = 'انشاء حساب لشركة معينة';
    protected static ?string $modelLabel       = 'انشاء حساب لشركة معينة';
    protected static ?string $pluralModelLabel = 'انشاء حساب لشركة معينة';
    protected static bool   $isScopedToTenant  = false;

    public static function getNavigationBadge(): ?string
    {
        return (string) Account::query()->withoutGlobalScopes()->count();
    }

    public static function getEloquentQuery(): Builder
    {
        return Account::query()->withoutGlobalScopes();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    /* ==================== Helpers ==================== */

    /** يولّد رمز OTP إذا لم يوجد دون التفعيل */
    protected static function ensureOtpCode(Account $acc): void
    {
        if (! filled($acc->otp_code)) {
            $acc->otp_code = (string) random_int(100000, 999999);
            $acc->save();
        }
    }

    /** يربط الحساب بكيان (إن لم يكن مربوطًا) ويضبط current_team / team_user إن وُجدت الجداول */
    protected static function ensureEntityBinding(Account $acc, string $entityName): Entity
    {
        return DB::transaction(function () use ($acc, $entityName) {
            $entity = Entity::query()->withoutGlobalScopes()->firstOrCreate(
                ['name' => $entityName],
                []
            );

            if ((int) ($acc->entity_id ?? 0) !== (int) $entity->id) {
                $acc->entity_id = $entity->id;
                $acc->save();
            }

            if (Schema::hasTable('team_user')) {
                DB::table('team_user')->updateOrInsert(
                    ['account_id' => $acc->id, 'entity_id' => $entity->id],
                    []
                );
            }

            if (Schema::hasColumn($acc->getTable(), 'current_team_id')) {
                if ((int) ($acc->current_team_id ?? 0) !== (int) $entity->id) {
                    $acc->forceFill(['current_team_id' => $entity->id])->saveQuietly();
                }
            }

            return $entity;
        });
    }

    /** تجهيز: يولّد OTP (بدون تفعيل) ويربط الكيان */
    protected static function onboardAccount(Account $acc, ?string $entityName = null): void
    {
        $name = trim((string) ($entityName ?: ($acc->name ?: $acc->username ?: $acc->phone)));
        static::ensureOtpCode($acc);
        static::ensureEntityBinding($acc, $name);
    }

    public static function table(Table $table): Table
    {
        $modules = collect(SystemModule::cases())
            ->mapWithKeys(fn ($m) => [$m->value => (method_exists($m, 'getLabel') ? $m->getLabel() : (string) $m->value)])
            ->toArray();

        return $table
            ->query(fn (): Builder => static::getEloquentQuery())
            ->recordUrl(null)
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('اسم الحساب')
                    ->searchable()
                    ->limit(22),

                Tables\Columns\TextColumn::make('phone')
                    ->label('الهاتف')
                    ->copyable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('username')
                    ->label('اسم المستخدم')
                    ->copyable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('otp_code')
                    ->label('OTP')
                    ->formatStateUsing(fn ($state, Account $record) =>
                        ($record->otp_activated_at === null && filled($state)) ? $state : '—'
                    )
                    ->badge()
                    ->color(fn (Account $record) => $record->otp_activated_at === null ? 'warning' : 'gray')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('entity.name')
                    ->label('الشركة')
                    ->formatStateUsing(fn ($state) => $state ?: '— غير مربوط —')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('أُنشئ')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(),
            ])

            /* ========== أزرار الهيدر ========== */
            ->headerActions([
                Tables\Actions\Action::make('addAndOnboard')
                    ->label('إضافة + تجهيز كامل')
                    ->icon('heroicon-o-bolt')
                    ->color('success')
                    ->modalIcon('heroicon-o-bolt')
                    ->modalHeading('إضافة حساب وتجهيزه بالكامل')
                    ->modalWidth('3xl')
                    ->stickyModalHeader()
                    ->stickyModalFooter()
                    ->modalSubmitActionLabel('حفظ وتجهيز')
                    ->modalCancelActionLabel('إلغاء')
                    ->form([
                        Forms\Components\Section::make('بيانات الحساب')
                            ->columns(12)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('الاسم')
                                    ->maxLength(191)
                                    ->columnSpan(6),

                                Forms\Components\TextInput::make('phone')
                                    ->label('رقم الهاتف (اسم المستخدم)')
                                    ->tel()
                                    ->prefix('+967')
                                    ->required()
                                    ->length(9)
                                    ->rule(fn () => Rule::unique('accounts', 'phone'))
                                    ->rule(fn () => Rule::unique('accounts', 'username'))
                                    ->columnSpan(6),

                                Forms\Components\TextInput::make('password')
                                    ->label('كلمة المرور')
                                    ->password()
                                    ->required()
                                    ->minLength(6)
                                    ->maxLength(50)
                                    ->revealable()
                                    ->columnSpan(6),

                                Forms\Components\TextInput::make('password_confirmation')
                                    ->label('تأكيد كلمة المرور')
                                    ->password()
                                    ->required()
                                    ->same('password')
                                    ->revealable()
                                    ->columnSpan(6),
                            ]),

                        Forms\Components\Section::make('الكيان')
                            ->columns(12)
                            ->schema([
                                Forms\Components\TextInput::make('entity_name')
                                    ->label('اسم الكيان/الشركة')
                                    ->helperText('إن تُرك فارغًا سيُستخدم اسم الحساب/اسم المستخدم تلقائيًا.')
                                    ->maxLength(191)
                                    ->columnSpan(12),
                            ]),
                    ])
                    ->action(function (array $data, Tables\Actions\Action $action) {
                        $acc = null;

                        DB::transaction(function () use ($data, &$acc) {
                            $acc = Account::create([
                                'type'      => 'admin',
                                'entity_id' => null,
                                'name'      => $data['name'] ?: $data['phone'],
                                'username'  => $data['phone'],
                                'phone'     => $data['phone'],
                                'password'  => Hash::make($data['password']),
                            ]);

                            $entityName = trim((string) ($data['entity_name'] ?? ''));
                            static::onboardAccount($acc, $entityName !== '' ? $entityName : null);
                        });

                        /** @var \Livewire\Component $lw */
                        $lw = $action->getLivewire();
                        $lw->dispatch('refresh');

                        Notification::make()
                            ->title('تم إنشاء الحساب وتجهيزه بالكامل')
                            ->body("ID: {$acc->id}  |  المستخدم: {$acc->phone}")
                            ->success()
                            ->send();
                    }),
            ])

            /* ========== أزرار كل سجل ========== */
            ->actions([
                /* 1) مصادقة (OTP) — يظهر فقط إذا غير مفعّل */
                Tables\Actions\Action::make('verifyOtp')
                    ->label('مصادقة (OTP)')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (Account $r) => $r->otp_activated_at === null)
                    ->modalIcon('heroicon-o-check-badge')
                    ->modalHeading('إدخال رمز المصادقة')
                    ->modalSubmitActionLabel('تأكيد')
                    ->modalCancelActionLabel('إلغاء')
                    ->modalWidth('md')
                    ->modalDescription(fn (Account $record) => 'SMS: رمز المصادقة (OTP): ' .
                        ((string) (Account::query()->withoutGlobalScopes()->whereKey($record->id)->value('otp_code') ?? '')))
                    ->form(function (Account $record) {
                        $otp = Account::query()->withoutGlobalScopes()->whereKey($record->id)->value('otp_code') ?? '';
                        if (! $otp) {
                            static::ensureOtpCode($record->refresh());
                            $otp = $record->otp_code ?? '';
                        }
                        return [
                            Forms\Components\TextInput::make('otp_input')
                                ->label('رمز المصادقة (OTP)')
                                ->numeric()
                                ->required()
                                ->minLength(4)
                                ->maxLength(8)
                                ->default($otp),
                        ];
                    })
                    ->action(function (array $data, Account $record, Tables\Actions\Action $action) {
                        $input = trim((string) ($data['otp_input'] ?? ''));
                        $real  = (string) (Account::query()->withoutGlobalScopes()->whereKey($record->id)->value('otp_code') ?? '');

                        if ($input === '' || $real === '' || $input !== $real) {
                            throw ValidationException::withMessages([
                                'otp_input' => 'رمز المصادقة غير صحيح.',
                            ]);
                        }

                        DB::transaction(function () use ($record) {
                            $record->otp_activated_at = now();
                            $record->save();
                        });

                        /** @var \Livewire\Component $lw */
                        $lw = $action->getLivewire();
                        $lw->dispatch('refresh');

                        Notification::make()->title('تم تفعيل الحساب بنجاح')->success()->send();
                    }),

                /* 2) ربط مستخدم بكيان — يُخفى تلقائيًا إذا كان مربوطًا (أو له سطر في team_user) */
                Tables\Actions\Action::make('linkEntity')
                    ->label('ربط مستخدم بكيان')
                    ->icon('heroicon-o-building-office-2')
                    ->color('primary')
                    ->hidden(function (Account $r): bool {
                        $hasEntityId = (int) ($r->entity_id ?? 0) > 0;
                        if ($hasEntityId) return true;

                        if (Schema::hasTable('team_user')) {
                            return DB::table('team_user')
                                ->where('account_id', $r->id)
                                ->exists();
                        }
                        return false;
                    })
                    ->modalIcon('heroicon-o-building-office-2')
                    ->modalHeading('إنشاء/ربط كيان')
                    ->modalSubmitActionLabel('ربط')
                    ->modalCancelActionLabel('إلغاء')
                    ->modalWidth('md')
                    ->form([
                        Forms\Components\TextInput::make('entity_name')
                            ->label('اسم الكيان/الشركة')
                            ->required()
                            ->maxLength(191),
                    ])
                    ->action(function (array $data, Account $record, Tables\Actions\Action $action) {
                        DB::transaction(function () use ($data, $record) {
                            $name = trim((string) $data['entity_name']);
                            static::ensureEntityBinding($record, $name);
                        });

                        /** @var \Livewire\Component $lw */
                        $lw = $action->getLivewire();
                        $lw->dispatch('refresh');

                        Notification::make()->title('تم ربط الحساب بكيان بنجاح')->success()->send();
                    }),

                /* 3) تغيير كلمة المرور */
                Tables\Actions\Action::make('changePassword')
                    ->label('تغيير كلمة المرور')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->modalIcon('heroicon-o-key')
                    ->modalHeading('تغيير كلمة المرور')
                    ->modalSubmitActionLabel('تحديث')
                    ->modalCancelActionLabel('إلغاء')
                    ->modalWidth('md')
                    ->form([
                        Forms\Components\TextInput::make('new_password')
                            ->label('كلمة مرور جديدة')
                            ->password()
                            ->required()
                            ->minLength(6)
                            ->maxLength(50)
                            ->revealable(),
                        Forms\Components\TextInput::make('confirm_password')
                            ->label('تأكيد كلمة المرور')
                            ->password()
                            ->required()
                            ->same('new_password')
                            ->revealable(),
                    ])
                    ->action(function (array $data, Account $record, Tables\Actions\Action $action) {
                        DB::transaction(function () use ($data, $record) {
                            $record->forceFill([
                                'password' => Hash::make($data['new_password']),
                            ])->save();
                        });

                        /** @var \Livewire\Component $lw */
                        $lw = $action->getLivewire();
                        $lw->dispatch('refresh');

                        Notification::make()->title('تم تحديث كلمة المرور')->success()->send();
                    }),

                /* 4) طلب نظام */
                Tables\Actions\Action::make('requestModule')
                    ->label('طلب نظام')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('info')
                    ->modalIcon('heroicon-o-paper-airplane')
                    ->modalHeading('طلب نظام لهذا الحساب')
                    ->modalSubmitActionLabel('إرسال الطلب')
                    ->modalCancelActionLabel('إلغاء')
                    ->modalWidth('lg')
                    ->form(function (Account $record) use ($modules) {
                        return [
                            Forms\Components\TextInput::make('entity_display')
                                ->label('الشركة')
                                ->disabled()
                                ->default($record->entity?->name ?: '— غير مربوط —'),
                            Forms\Components\Select::make('module')
                                ->label('النظام')
                                ->options($modules)
                                ->required(),
                        ];
                    })
                    ->action(function (array $data, Account $record) {
                        if (! $record->entity_id) {
                            throw ValidationException::withMessages([
                                'module' => 'لا يمكن الطلب بدون كيان. اربط الحساب بكيان أولاً.',
                            ]);
                        }

                        DB::transaction(function () use ($record, $data) {
                            ModuleRequest::create([
                                'entity_id' => $record->entity_id,
                                'module'    => $data['module'],
                                'status'    => 'pending',
                            ]);
                        });

                        Notification::make()->title('تم إرسال طلب النظام (قيد المراجعة)')->success()->send();
                    }),

                /* 5) حذف نهائي */
                Tables\Actions\Action::make('hardDelete')
                    ->label('حذف نهائي')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('حذف الحساب نهائيًا')
                    ->modalDescription('سيُحذف الحساب نهائيًا. إن لم تبقَ حسابات على نفس الكيان سيُحذف الكيان (وتوابعه) أيضًا.')
                    ->modalSubmitActionLabel('نعم، حذف نهائي')
                    ->modalCancelActionLabel('إلغاء')
                    ->action(function (Account $record, Tables\Actions\Action $action) {
                        static::deleteAccountAndEverything($record);

                        /** @var \Livewire\Component $lw */
                        $lw = $action->getLivewire();
                        $lw->dispatch('refresh');

                        Notification::make()->title('تم الحذف النهائي بنجاح')->success()->send();
                    }),
            ])

            ->bulkActions([
                Tables\Actions\BulkAction::make('hardDeleteBulk')
                    ->label('حذف نهائي للمحدد')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('حذف نهائي للمحدد')
                    ->modalDescription('سيتم حذف كل الحسابات المحددة نهائيًا. وإن خلت كياناتها من حسابات فستُحذف أيضًا.')
                    ->modalSubmitActionLabel('نعم، حذف نهائي')
                    ->modalCancelActionLabel('إلغاء')
                    ->action(function ($records, Tables\Actions\BulkAction $action) {
                        foreach ($records as $record) {
                            static::deleteAccountAndEverything($record);
                        }

                        /** @var \Livewire\Component $lw */
                        $lw = $action->getLivewire();
                        $lw->dispatch('refresh');

                        Notification::make()->title('تم حذف المحدد نهائيًا')->success()->send();
                    }),
            ])
            ->paginated([25, 50, 100]);
    }

    /** حذف حساب + حذف الكيان إن أصبح بلا حسابات */
    protected static function deleteAccountAndEverything(Account $record): void
    {
        DB::transaction(function () use ($record) {
            $entityId  = (int) $record->entity_id;

            if (method_exists($record, 'forceDelete')) {
                $record->forceDelete();
            } else {
                $record->delete();
            }

            if ($entityId) {
                $hasOther = Account::query()->withoutGlobalScopes()->where('entity_id', $entityId)->exists();
                if (! $hasOther) {
                    $entity = Entity::query()->withoutGlobalScopes()->find($entityId);
                    if ($entity) {
                        if (method_exists($entity, 'forceDelete')) $entity->forceDelete(); else $entity->delete();
                    }
                }
            }
        });
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAccountAdmins::route('/'),
            'create' => Pages\CreateAccountAdmin::route('/create'),
            'edit'   => Pages\EditAccountAdmin::route('/{record}/edit'),
        ];
    }
}
