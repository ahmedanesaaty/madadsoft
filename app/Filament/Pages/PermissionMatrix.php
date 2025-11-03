<?php
namespace App\Filament\Pages;
use App\Services\FeatureGate;
use Filament\Pages\Page;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Auth;

class PermissionMatrix extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-table-cells';
    protected static string $view = 'filament.pages.permission-matrix';
    protected static ?string $navigationGroup = 'Administration';
    public array $rows = [];
    public function mount(): void
    {
        $companyId = (int) (Auth::user()->company_id ?? 0);
        $this->rows = Permission::all()->map(function($p) use ($companyId){
            $system = Str::before($p->name, '.');
            $isPro = Str::contains($p->name, ['ifrs','pro','admin','consolidated','multi']);
            return [
                'system' => $system,
                'permission' => $p->name,
                'licensed' => FeatureGate::licensed($companyId, $system),
                'tier' => $isPro ? 'pro' : 'base',
            ];
        })->toArray();
    }
}
