<?php

namespace App\Filament\App\Auth;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Events\Auth\Registered;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use App\Responses\RegisterResponse;
use TomatoPHP\FilamentSaasPanel\Filament\Pages\Auth\RegisterAccount as BaseRegister;
use App\Models\Account;
use App\Models\Accounts\Entity;
use App\Models\ModuleRequest;
use App\Enums\SystemModule;
use Livewire\Component as Livewire;
use Filament\Forms\Get;

class RegisterAccount extends BaseRegister
{
    protected static ?int $navigationSort = 2;

    public static function isShouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function getLabel(): string
    {
        return 'Create Account';
    }

    /**
     * @return array<int | string, string | Form>
     */
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        // الاسم
                        $this->getNameFormComponent()->columnSpan(1),

                        // الجوال
                        TextInput::make('phone')
                            ->label('رقم الهاتف')
                            ->required()
                            ->length(9)
                            ->tel()
                            ->prefix('+967')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Livewire $livewire, $state) {
                                $livewire->resetErrorBag('data.phone');
                                if (Account::where('phone', $state)->orWhere('username', $state)->count() > 0) {
                                    $livewire->addError('data.phone', 'هذا الرقم لدية حساب مسبق استخدم رقم اخر.');
                                }
                            })
                            ->extraAttributes(['dir' => 'ltr'])
                            ->columnSpan(1),

                        // اسم الشركة
                        TextInput::make('entity_name')
                            ->label('اسم الشركة')
                            ->placeholder('اسم شركتك')
                            ->required()
                            ->maxLength(150)
                            ->default(fn (Get $get) => (string) ($get('name') ?? ''))
                            ->columnSpan(1),

                        // اختيار النظام (الافتراضي = حوالات الواتساب)
                        Select::make('module')
                            ->label('النظام')
                            ->required()
                            ->options(function () {
                                // كوّن الخيارات من الـ Enum
                                $options = collect(SystemModule::cases())
                                    ->mapWithKeys(fn ($m) => [
                                        $m->value => (method_exists($m, 'getLabel') ? $m->getLabel() : (string) $m->value),
                                    ])
                                    ->toArray();

                                // ابحث عن حالة الواتساب بطريقة آمنة
                                $whats = collect(SystemModule::cases())->first(function ($c) {
                                    return $c->name === 'WHATSAPP_TRANSFERS'
                                        || strtolower((string) $c->value) === 'whatsapp_transfers';
                                });

                                $whatsKey = $whats?->value ?? (SystemModule::cases()[0]->value ?? null);

                                // قدّم الواتساب كأول عنصر ظاهر في الكمبو
                                if ($whatsKey && isset($options[$whatsKey])) {
                                    $first = [$whatsKey => $options[$whatsKey]];
                                    unset($options[$whatsKey]);
                                    $options = $first + $options;
                                }

                                return $options;
                            })
                            ->default(function () {
                                // نفس منطق إيجاد الافتراضي (واتساب)
                                $whats = collect(SystemModule::cases())->first(function ($c) {
                                    return $c->name === 'WHATSAPP_TRANSFERS'
                                        || strtolower((string) $c->value) === 'whatsapp_transfers';
                                });
                                return $whats?->value ?? (SystemModule::cases()[0]->value ?? null);
                            })
                            ->searchable()
                            ->preload()
                            ->columnSpan(1),

                        // كلمة المرور + التأكيد
                        $this->getPasswordFormComponent()->columnSpan(1),
                        $this->getPasswordConfirmationFormComponent()->columnSpan(1),
                    ])
                    ->columns(['sm' => 1, 'md' => 2, 'xl' => 2])
                    ->statePath('data'),
            ),
        ];
    }

    public function register(): ?RegisterResponse
    {
        try {
            $this->rateLimit(2);
        } catch (TooManyRequestsException $exception) {
            Notification::make()
                ->title(__('filament-panels::pages/auth/register.notifications.throttled.title', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]))
                ->body(array_key_exists('body', __('filament-panels::pages/auth/register.notifications.throttled') ?: [])
                    ? __('filament-panels::pages/auth/register.notifications.throttled.body', [
                        'seconds' => $exception->secondsUntilAvailable,
                        'minutes' => ceil($exception->secondsUntilAvailable / 60),
                    ])
                    : null)
                ->danger()
                ->send();
            return null;
        }

        $data = $this->form->getState(); // name, phone, password, passwordConfirmation, entity_name, module

        $user = DB::transaction(function () use ($data) {
            // 1) الحساب (username=phone) مع تشفير كلمة المرور
            /** @var \App\Models\Account $user */
            $user = $this->getUserModel()::create([
                'name'     => $data['name'] ?? null,
                'phone'    => $data['phone'],
                'username' => $data['phone'],
                'password' => Hash::make($data['password']),
            ]);

            // 2) الشركة (الكيان)
            /** @var \App\Models\Accounts\Entity $entity */
            $entity = Entity::create([
                'name' => $data['entity_name'],
            ]);

            // اربط ifrs_entities.account_id إن وُجد
            $entitiesTbl = (new Entity)->getTable();
            if (Schema::hasColumn($entitiesTbl, 'account_id')) {
                $entity->account_id = $user->id;
                $entity->save();
            }

            // اربط الحساب بالكيان (entity_id / current_team_id إن وُجدا)
            $accountsTbl = $user->getTable();
            if (Schema::hasColumn($accountsTbl, 'entity_id')) {
                $user->forceFill(['entity_id' => $entity->id])->save();
            }
            if (Schema::hasColumn($accountsTbl, 'current_team_id')) {
                $user->forceFill(['current_team_id' => $entity->id])->save();
            }

            // جدول الوصل team_user إن وُجد
            if (Schema::hasTable('team_user')) {
                DB::table('team_user')->updateOrInsert(
                    ['account_id' => $user->id, 'entity_id' => $entity->id],
                    []
                );
            }

            // 3) إنشاء طلب ترخيص Pending — الإدمن يوافق لاحقًا
            $moduleValue = is_string($data['module']) ? $data['module'] : (string) $data['module']->value;
            ModuleRequest::create([
                'entity_id' => $entity->id,
                'module'    => $moduleValue,
                'status'    => 'pending',
            ]);

            return $user->fresh();
        });

        // حدث Registered
        event(new Registered($user));

        // OTP واضح داخل النافذة
        $user->otp_code = (string) random_int(100000, 999999);
        $user->save();

        Notification::make()
            ->title('رمز المصادقة')
            ->body((string) $user->otp_code)
            ->success()
            ->persistent()
            ->send();

        session()->put('user_email', $user->phone);

        return app(RegisterResponse::class);
    }
}
