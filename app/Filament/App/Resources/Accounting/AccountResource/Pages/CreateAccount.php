<?php

namespace App\Filament\App\Resources\Accounting\AccountResource\Pages;

use App\Filament\App\Resources\Accounting\AccountResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAccount extends CreateRecord
{
    protected static string $resource = AccountResource::class;
    public function getSubNavigation():array{

        if(filled($cluster=static::getCluster()))
        {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }
        return [];
    }
}
