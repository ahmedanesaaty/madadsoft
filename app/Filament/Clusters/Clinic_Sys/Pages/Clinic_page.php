<?php

namespace App\Filament\Clusters\Clinic_Sys\Pages;
use App\Filament\Clusters\Clinic_Sys;
use Filament\Pages\Page;
use App\Models\clinics\Clinic;
use Filament\Forms;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class Clinic_page extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Clinic Directory';
    protected static ?int $navigationSort = 1;
    // protected static ?string $title = 'Clinic Directory';
    public static function getNavigationLabel(): string
    {
        return trans('clinics.clinic.label');
    }
    public function getTitle(): string
    {
        return trans('clinics.clinic.label');
    }
    public static function getPluralLabel(): string
    {
        return trans('clinics.clinic.navigation');
    }
    public static function getNavigationGroup(): ?string
    {
        // return config('filament-users.group');
        return trans('clinics.clinics.user');
    }

    public static function getLabel(): string
    {
        return trans('clinics.clinic.single');
    }
    protected static string $view = 'filament.clusters.clinic_-sys.pages.clinic_page';

    protected static ?string $cluster = Clinic_Sys::class;


    public Collection $clinics;

    public function mount(): void
    {
        $this->clinics = Clinic::with(['clinic_booking'])->get();
    }
}
