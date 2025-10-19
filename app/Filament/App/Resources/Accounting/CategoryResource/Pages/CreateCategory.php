<?php

namespace App\Filament\App\Resources\Accounting\CategoryResource\Pages;

use App\Filament\App\Resources\Accounting\CategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;
}
