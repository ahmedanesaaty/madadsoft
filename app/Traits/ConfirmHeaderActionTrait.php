<?php

namespace App\Traits;
use Filament\Actions;

use App\Helpers\Accounting;
use App\Models\States\Approved;
trait ConfirmHeaderActionTrait
{
    //

    protected function getHeaderActions(): array
    {
        $currentRecord = $this->getRecord();

        if($currentRecord->doc_status==0)
        return [
            Actions\Action::make('confirm')
            ->color("warning")
            ->label(__('transfer.confrim'))
         //   ->visible(fn ($record) => $record->doc_status==0)
            ->authorize('confirm')
           ->action(function(){
            $helper=new Accounting();
            $helper->InTransferJournal($this->getRecord()->id);
            $this->getRecord()->state->transitionTo(Approved::class);
            // $record->doc_status=1;
            // $record->save();
             
           }),

            Actions\EditAction::make(),

        ];
        return [];
    }
}
