<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\recharge\Credential;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Filament\Forms;
use Illuminate\Support\Facades\DB;
// use Filament\Pages\Page;
use Illuminate\Support\Facades\Log;
use Spatie\Image\Enums\AlignPosition;
// use Filament\Forms\Components\Actions\Action;
class ChooseAccount extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.clusters.charge-sys.pages.choose-account';
    protected static ?int $navigationSort = 3;

    // protected static ?string $cluster = ChargeSys::class;

    protected function getHeaderActionsPosition()
    {
        return AlignPosition::Center;
    }
    public $username;
    public $password;
    protected $credentials;
    public function __construct()
    {
        $this->credentials = config('api.credentials');
        // $this->credentialDB = ;
    }
    // public function mount()
    // {
    //     $this->credentials = config('api.credentials');
    //     // if (Session::get('ballance_recharge_authenticated')) {
    //     //     return  redirect()->to('/admin/charge-sys/ballance-recharge-view');
    //     //     // return redirect()->route('filament.page', ['slug' => 'ballance-recharge-view']);
    //     // }
    // }
    public static function getNavigationLabel(): string
    {
        return trans('recharge.userlogin.navigation');
    }

    public static function getPluralLabel(): string
    {
        return trans('recharge.userlogin.label');
    }

    public static function getLabel(): string
    {
        return trans('recharge.userlogin.single');
    }
    public function getTitle(): string
    {
        return trans('recharge.userlogin.single');
    }

    public static function getNavigationGroup(): ?string
    {
        return trans('recharge.cluster.groupnav');
    }
    // protected function getFormSchema(): array
    // {
    //     return [
    //         Forms\Components\TextInput::make('username')
    //             ->label('Username')
    //             ->required(),
    //         Forms\Components\TextInput::make('password')
    //             ->label('Password')
    //             ->password()
    //             ->required(),
    //     ];
    // }

    public function authenticate()
    {
        // $this->validate([
        //     'username' => 'required|string',
        //     'password' => 'required|string',
        // ]);
        foreach ($this->credentials as $credential) {
            // Replace these credentials with your own logic
            if ($credential['username'] === $this->username && $credential['password'] === $this->password) {
                Session::put('ballance_recharge_authenticated', true);
                Session::put('userId', $credential['userid']);
                Log::info('user id account ID:' .  Session::get('userId'));
                // return redirect()->to('/app/org/' . auth()->user()->current_team_id .'/charge-sys/ballance-recharge-view');
                return redirect()->to('/admin/ballance-recharge-view');

                // return  redirect()->to('/app/org/{entity_id}/charge-sys/ballance-recharge-view');
                // return redirect()->route('filament.page', ['slug' => 'ballance-recharge-view']);
            }
        }
        $this->addError('username', 'Invalid credentials.');
    }

    public function authenticateSouth()
    {
        // استخدام البيانات من config بدلاً من قاعدة البيانات
        $this->credentials = config('api.credentials');
        foreach ($this->credentials as $credential) {
            if (isset($credential['user_type']) && $credential['user_type'] === 'South') {
                Session::put('user_type', 'South');
                Session::put('ballance_recharge_authenticated', true);
                Log::info('user type: South');
                return redirect()->to('/admin/ballance-recharge-view');
            }
        }
        
        // إذا لم يجد بيانات، استخدم البيانات الافتراضية
        Session::put('user_type', 'South');
        Session::put('ballance_recharge_authenticated', true);
        Log::info('user type: South (default)');
        return redirect()->to('/admin/ballance-recharge-view');
    }

    public function authenticateNorth()
    {
        // استخدام البيانات من config بدلاً من قاعدة البيانات
        $this->credentials = config('api.credentials');
        foreach ($this->credentials as $credential) {
            if (isset($credential['user_type']) && $credential['user_type'] === 'North') {
                Session::put('user_type', 'North');
                Session::put('ballance_recharge_authenticated', true);
                Log::info('user type: North');
                return redirect()->to('/admin/ballance-recharge-view');
            }
        }
        
        // إذا لم يجد بيانات، استخدم البيانات الافتراضية
        Session::put('user_type', 'North');
        Session::put('ballance_recharge_authenticated', true);
        Log::info('user type: North (default)');
        return redirect()->to('/admin/ballance-recharge-view');
    }

    protected function getActions(): array
    {
        return [
            // Action::make('authenticate')
            //     ->label('Login')
            //     // ->url(route('store.account', 2))
            //     // ->openUrlInNewTab()
            //     ->action('authenticate')
            //     ->color('success')
            //     ->icon('heroicon-o-check'),

            Action::make('authenticateSouth')
                ->label('شمال')
                // ->url(route('store.account', 2))
                // ->openUrlInNewTab()
                ->action('authenticateSouth')
                ->color('success')
                // ->alignCenter()
                ->icon('heroicon-o-check'),
            // ->alignCenter(),

            Action::make('authenticateNorth')
                ->label('جنوب')
                // ->url(route('store.account', 2))
                // ->openUrlInNewTab()
                ->action('authenticateNorth')
                ->color('success')

                ->icon('heroicon-o-check'),
            // ->alignCenter(),
            // Forms\Components\Actions::make('Login')
            // ->label('Login')
            // ->action('authenticate')
            // ->color('primary'),
            // Forms\Components\Bu::make('Login')
            //     ->label('Login')
            //     ->action('authenticate')
            //     ->color('primary'),
        ];
    }
}
