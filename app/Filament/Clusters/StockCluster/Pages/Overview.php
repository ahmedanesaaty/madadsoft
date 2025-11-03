<?php

namespace App\Filament\Clusters\StockCluster\Pages;

use Filament\Pages\Page;
use App\Filament\Clusters\StockCluster;

class Overview extends Page
{
    protected static ?string $cluster = StockCluster::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string $view = 'filament.clusters.stock-cluster.pages.overview';

    public static function getNavigationLabel(): string
    {
        return 'نظرة عامة';
    }
}


