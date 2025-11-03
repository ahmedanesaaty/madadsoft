<?php

namespace App\Filament\Clusters\ChargeSys\Pages;

use App\Filament\Clusters\ChargeSys;
use App\Models\recharge\Credential;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Filament\Forms;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Log;
use Spatie\Image\Enums\AlignPosition;
// use Filament\Forms\Components\Actions\Action;
class ChooseAccount extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.clusters.charge-sys.pages.choose-account';
    protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        return false; // مخفي حتى يتم تفعيل النظام
    }

    protected static ?string $cluster = ChargeSys::class;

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
                return redirect()->to('/app/org/' . auth()->user()->current_team_id .'/charge-sys/ballance-recharge-view');

                // return  redirect()->to('/app/org/{entity_id}/charge-sys/ballance-recharge-view');
                // return redirect()->route('filament.page', ['slug' => 'ballance-recharge-view']);
            }
        }


        $this->addError('username', 'Invalid credentials.');
    }


    
    public function authenticateSouth()
    {
        $north = Credential::where([
            'userid' => '1',
            'username' => '777277125'
        ])->get();

        Session::put('userId', 1);
        Session::put('ballance_recharge_authenticated', true);
        Log::info('user id account ID:' .  Session::get('userId'));
        // return  redirect()->to('/app/org/{entity_id}/charge-sys/ballance-recharge-view');
        return redirect()->to('/app/org/' . auth()->user()->current_team_id .'/charge-sys/ballance-recharge-view');

    }

    public function authenticateNorth()
    {
        $north = Credential::where([
            'userid' => '2',
            'username' => '777277125'
        ])->get();

        Session::put('userId', 2);
        Session::put('ballance_recharge_authenticated', true);
        Log::info('user id account ID:' .  Session::get('userId'));
        return redirect()->to('/app/org/' . auth()->user()->current_team_id .'/charge-sys/ballance-recharge-view');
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
