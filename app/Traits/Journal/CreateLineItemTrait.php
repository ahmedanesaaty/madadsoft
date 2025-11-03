<?php

namespace App\Traits\Journal;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Model;

trait CreateLineItemTrait
{
    //
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data["lineItems"]["narration"]=$data["narration"];
        return $data;
    }
   
    protected function handleRecordCreation(array $data):Model
    {
        $userData = Arr::except($data, 'lineItems'); //exclude all of the custom fields you don't wish to try and persist to customer
        $transaction = parent::handleRecordCreation($userData); // create the customer using the filament create
         $transaction->lineItems()->create($data['lineItems']);
        return $transaction;

    }  
}
