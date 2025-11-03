<?php

namespace App\Filament\Clusters\Hallsys\Pages;

use App\Filament\Clusters\Hallsys;
use App\Models\halls\Hall;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class Halldiractorys extends Page
{
    // protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.clusters.hallsys.pages.halldiractorys';
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    // protected static ?string $navigationLabel = 'Hall Directory';
    // protected static ?string $title = 'Hall Directory';
    protected static ?string $cluster = Hallsys::class;

    public static function getNavigationLabel(): string
    {
        return trans('halls.evidence.label');
    }
    public static function getNavigationGroup(): ?string
    {
        // return config('filament-users.group');
        return trans('halls.halls.user');
    }

    public static function getPluralLabel(): string
    {
        return trans('halls.evidence.navigation');
    }

    public static function getLabel(): string
    {
        return trans('halls.evidence.single');
    }
    public Collection $halls;

    public function mount(): void
    {

        $this->halls = Hall::with(['media'])->get();
    }
}
