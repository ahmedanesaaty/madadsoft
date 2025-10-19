<?php

namespace App\Livewire;


use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Livewire\Component;
use Illuminate\Support\Collection;

class CustomArrayTableComponent extends Component implements Tables\Contracts\HasTable
{
    use InteractsWithTable;

    public function getTableQuery()
    {
        // Since we're not using an Eloquent model, return null here
        return null;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('id')->label('ID'),
            TextColumn::make('name')->label('Name'),
            TextColumn::make('value')->label('Value'),
        ];
    }

    protected function getTableRecords(): Collection
    {
        // Returning a collection of your array data
        return collect([
            ['id' => 1, 'name' => 'Item 1', 'value' => 'Value 1'],
            ['id' => 2, 'name' => 'Item 2', 'value' => 'Value 2'],
            ['id' => 3, 'name' => 'Item 3', 'value' => 'Value 3'],
        ]);
    }

    public function render()
    {
        return view('livewire.custom-array-table-component');
    }
}
