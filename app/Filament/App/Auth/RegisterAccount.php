<?php

namespace App\Filament\App\Auth;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Events\Auth\Registered;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\DB;
use App\Events\SendOTP;
use App\Responses\RegisterResponse;
 use TomatoPHP\FilamentSaasPanel\Filament\Pages\Auth\RegisterAccount as BaseRegister;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use App\Models\Account;
use Livewire\Component as Livewire;
use Illuminate\Validation\ValidationException;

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
                        $this->getNameFormComponent(),
                 //      $this->getEmailFormComponent(),
                        TextInput::make('phone')->label('Phone')->required()->length(9)->tel()->prefix("+967")

                       ->live(onBlur: true)
                        ->afterStateUpdated(function (Livewire $livewire,$state) {

                          //  dd("phone validated");
                       //dd($state,User::where('phone', $state)->count());
                         $livewire->resetErrorBag('data.phone');
                        if(Account::where('phone', $state)->orWhere('username', $state)->count() > 0)

                        $livewire->addError('data.phone', 'هذا الرقم لدية حساب مسبق استخدم رقم اخر.');
                        })

                        ->extraAttributes(["dir"=>"ltr"]),
                   
                        $this->getPasswordFormComponent(),
                        $this->getPasswordConfirmationFormComponent(),
                    ])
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
                ->body(array_key_exists('body', __('filament-panels::pages/auth/register.notifications.throttled')
                 ?: []) ? __('filament-panels::pages/auth/register.notifications.throttled.body', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]) : null)
                ->danger()
                ->send();

            return null;
        }

        $user = DB::transaction(function () {
            $data = $this->form->getState();
            $data['username']=$data['phone'];
            return $this->getUserModel()::create($data);
        });

        event(new Registered($user));

        $user->otp_code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);
        $user->save();

        // event(new SendOTP($user));

        session()->put('user_email', $user->phone);

        return app(RegisterResponse::class);
    }
}
