<?php

namespace App\Traits;
use Filament\Actions;
use Illuminate\Support\Facades\Gate;
trait ViewRecordHeaderAction
{
    //

    protected function getHeaderActions(): array
    {
        $currentRecord = $this->getRecord();
   
        if(!$currentRecord->is_posted)
        return [
            Actions\Action::make('post')
            ->color("warning")
         
            ->label(__("transaction.post"))
         //   ->visible(fn ($record) => $record->doc_status==0)
          ->authorize('post')
          ->action(fn ($record) => $record->post())
           // ->authorize(fn () => Gate::allows('post',static::getResource()::getModel()) )
        //    ->action(function(){
        //     $helper=new Accounting();
        //     $helper->InTransferJournal($this->getRecord()->id);
        //     $this->getRecord()->state->transitionTo(Approved::class);
        //     // $record->doc_status=1;
        //     // $record->save();
             
        //    })
        ,

            Actions\EditAction::make(),

        ];
        return [];
    }
}
