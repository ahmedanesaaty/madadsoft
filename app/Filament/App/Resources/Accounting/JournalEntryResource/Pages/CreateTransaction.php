<?php

namespace App\Filament\App\Resources\Accounting\JournalEntryResource\Pages;

use App\Filament\App\Resources\Accounting\JournalEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTransaction extends CreateRecord
{
    protected static string $resource = JournalEntryResource::class;
}
