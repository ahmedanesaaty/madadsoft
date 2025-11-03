<?php

namespace App\Filament\App\Clusters\RechargeBalanceCluster\Pages;

use App\Filament\App\Clusters\RechargeBalanceCluster;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Session;

class BallanceRechargeView extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?int $navigationSort = 2;
    protected static ?string $cluster = RechargeBalanceCluster::class;
    protected static string $view = 'filament.app.clusters.recharge-balance-cluster.pages.ballance-recharge-view';

    public function mount()
    {
        if (!Session::get('ballance_recharge_authenticated')) {
            return redirect()->to('/app/org/' . auth()->user()->current_team_id . '/recharge-balance-cluster/choose-account');
        }
    }

    public static function getNavigationLabel(): string
    {
        return 'شحن الرصيد';
    }

    public static function getLabel(): string
    {
        return 'شحن الرصيد';
    }

    public function getTitle(): string
    {
        return 'شحن الرصيد';
    }

    public static function getPluralLabel(): string
    {
        return 'شحن الرصيد';
    }

    public static function getClusterBreadcrumb(): string
    {
        return 'شحن الرصيد';
    }

    public $credentials;

    public function get_userid($userid)
    {
        $this->credentials = config('api.credentials');
        return $this->credentials;
    }
}
