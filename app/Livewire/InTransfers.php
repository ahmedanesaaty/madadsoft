<?php

namespace App\Livewire;

use App\Models\InTransfer;
use App\Models\PayTransfer;


use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables;
use Filament\Forms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Livewire\Component;
use Filament\Forms\Form;
// use Filament\Forms\Components\Button;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
// use Filament\Tables\Columns\Layout\Split;
// use Filament\Tables\Columns\Layout\Stack;
use Filament\Support\Enums\ActionSize;
use Filament\Support\Enums\Alignment;

use Filament\Support\Enums\VerticalAlignment;

class InTransfers extends Component  implements HasForms
{
    use InteractsWithForms;
     public ?array $data = [];
    public  ?bool $isExport =false;
    public  ?bool $showTable =false;

    
    public ?string $receipt_name="";
    public ?string $express="";

    protected $tableQuery;

    public function mount($isExport): void
    {
        $this->isExport=$isExport;
        // dd($this->isExport);
        $this->form->fill();
    }
  
    


    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('express')
                      ->label(__("transfer.in.express"))
                        //  ->required()
                        ->numeric()
                          ->length(10)
                      //    ->inlineLabel()
                          ->requiredWithout('receipt_name')
                          ->live(onBlur: true)
                          ->afterStateUpdated(function ($state) {
                           // if(strlen($state)==10)
                            if($this->showTable)
                            $this->showTable=false;
                        })
                          ,
                      Forms\Components\TextInput::make('receipt_name')
                             // ->required()
                              ->label(__("transfer.in.receiptName"))
                          ->requiredWithout('express')
                       //   ->inlineLabel()
                       ->live(onBlur: true)
                       ->afterStateUpdated(function ($state) {
                      //  if(strlen($state)>4)
                        if($this->showTable)
                        $this->showTable=false;
                    })
                              ->maxLength(191),
                              Forms\Components\Actions::make([
                                  Forms\Components\Actions\Action::make('Submit')
                                  ->action('submitForm')
                                      ->label(__('transfer.out.search'))
                                      ->color('primary')
                                      ->disabled($this->showTable)
                                    
                                     // ->size(ActionSize::Medium)
                              ])->alignment(Alignment::Start)
                              
                              
                              ->verticalAlignment(VerticalAlignment::End)
                            //   ->extraAttributes([
                            //     'class' => 'mt-auto',
                            // ])
                            ,
              
            ])
            ->columns(3)
            
            ->statePath('data');
    }
    public function getListeners()
    {
        return [
            'refreshTable' => '$refresh',
        ];
    }

    public function submitForm()
    {
        // Handle form submission
        // Validate and save data, or perform other actions
        // $data = $this->form->getState();
        $data = $this->form->getState();
       if($data['receipt_name'])
          $this->receipt_name = $data['receipt_name'];
        if($data['express'])
          $this->express = $data['express'];
        if(!$this->showTable)
          $this->showTable=true;

    }

    // public function refreshComponent() {
    //     $this->update = !$this->update;
    // }
      public function render(): View
    {
        return view('livewire.in_transfers');
    }
}
