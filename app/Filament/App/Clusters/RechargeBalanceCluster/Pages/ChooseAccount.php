<?php

namespace App\Filament\App\Clusters\RechargeBalanceCluster\Pages;

use App\Filament\App\Clusters\RechargeBalanceCluster;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Spatie\Image\Enums\AlignPosition;

class ChooseAccount extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static string $view = 'filament.app.clusters.recharge-balance-cluster.pages.choose-account';
    protected static ?int $navigationSort = 1;
    protected static ?string $cluster = RechargeBalanceCluster::class;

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
    }

    public static function getNavigationLabel(): string
    {
        return 'اختيار الحساب';
    }

    public static function getPluralLabel(): string
    {
        return 'اختيار الحساب';
    }

    public static function getLabel(): string
    {
        return 'اختيار الحساب';
    }

    public function getTitle(): string
    {
        return 'اختيار الحساب';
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
                return redirect()->to('/app/org/' . auth()->user()->current_team_id . '/recharge-balance-cluster/ballance-recharge-view');
            }
        }
        
        // إذا لم يجد بيانات، استخدم البيانات الافتراضية
        Session::put('user_type', 'South');
        Session::put('ballance_recharge_authenticated', true);
        Log::info('user type: South (default)');
        return redirect()->to('/app/org/' . auth()->user()->current_team_id . '/recharge-balance-cluster/ballance-recharge-view');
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
                return redirect()->to('/app/org/' . auth()->user()->current_team_id . '/recharge-balance-cluster/ballance-recharge-view');
            }
        }
        
        // إذا لم يجد بيانات، استخدم البيانات الافتراضية
        Session::put('user_type', 'North');
        Session::put('ballance_recharge_authenticated', true);
        Log::info('user type: North (default)');
        return redirect()->to('/app/org/' . auth()->user()->current_team_id . '/recharge-balance-cluster/ballance-recharge-view');
    }

    protected function getActions(): array
    {
        return [
            Action::make('authenticateSouth')
                ->label('شمال')
                ->action('authenticateSouth')
                ->color('success')
                ->icon('heroicon-o-check'),

            Action::make('authenticateNorth')
                ->label('جنوب')
                ->action('authenticateNorth')
                ->color('success')
                ->icon('heroicon-o-check'),
        ];
    }
}
