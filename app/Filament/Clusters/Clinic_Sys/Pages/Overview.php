<?php

namespace App\Filament\Clusters\Clinic_Sys\Pages;

use Filament\Pages\Page;
use App\Filament\Clusters\Clinic_Sys;

class Overview extends Page
{
    protected static ?string $cluster = Clinic_Sys::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string $view = 'filament.clusters.clinic-sys.pages.overview';

    public static function getNavigationLabel(): string
    {
        return 'نظرة عامة';
    }
}


