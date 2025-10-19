<?php

namespace App\Filament\Clusters\ChargeSys\Pages;
use App\Filament\Clusters\ChargeSys;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class BallanceRechargeView extends Page
{
    public static function shouldRegisterNavigation(): bool
    {
        return false; // مخفي حتى يتم تفعيل النظام
    }
    // protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 4;
    protected static ?string $cluster = ChargeSys::class;
    // RechargeBallance gg=new RechargeBallance();
    protected static string $view = 'filament.clusters.charge-sys.pages.ballance-recharge-view';
    public function mount()
    {
        // auth()->user()->current_team_id;
        if (!Session::get('ballance_recharge_authenticated')) {
            // choose-account
            return redirect()->to('/app/org/' . auth()->user()->current_team_id . '/charge-sys/choose-account');

            // return  redirect()->to('/app/org/'${auth()->user()->current_team_id}'$/charge-sys/choose-account');
        //    return  redirect()->route('filament.page', ['slug' => 'ballance-recharge-auth']);
        }
    }

    public static function getNavigationLabel(): string
    {
        return trans('recharge.cluster.charage');
    }

    public static function getLabel(): string
    {
        return trans('recharge.cluster.charage');
    }
    public function getTitle(): string
    {
        return trans('recharge.cluster.charage');
    }
    public static function getPluralLabel(): string
    {
        return trans('recharge.cluster.charage');
    }
    public static function getClusterBreadcrumb(): string
    {
        return trans('recharge.cluster.charage');
    }
    public $credentials;
    public function get_userid($userid)
    {
        $this->credentials =  config('api.credentials');
        foreach ($this->credentials as $credential) {
            if ($credential['userid'] == $userid) {
                Session::put('userId', $credential['userid']);
                Session::put('username', $credential['username']);

            }
        }
        return null; // Handle the case where the user ID is not found
    }
}
