<?php

namespace App\Filament\App\Resources\Accounting\SimpleEntryResource\Pages;

use App\Filament\App\Resources\Accounting\SimpleEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Arr;
use App\Models\Transaction;
use App\Traits\Journal\CreateLineItemTrait;

class CreateTransaction extends CreateRecord
{
    use CreateLineItemTrait;
    protected static string $resource = SimpleEntryResource::class;

    // protected function mutateFormDataBeforeCreate(array $data): array
    // {
       
    //     $data["transaction_type"]="JN";
    //     $data["lineItems"]["narration"]=$data["narration"];
    //    // dd("fomr dat",$data);
    //     return $data;
       
    // }
   
    // protected function handleRecordCreation(array $data):Model
    // {
    // // dd('xxxxx',$data);

    //    $userData = Arr::except($data, 'lineItems'); //exclude all of the custom fields you don't wish to try and persist to customer

	// 		$transaction = parent::handleRecordCreation($userData); // create the customer using the filament create
          
    //     //    $roles = Role::whereIn('id', $data['roles'])->get()->toArray();
    //     //    $user->assignRole($roles);
    //     $transaction->lineItems()->create($data['lineItems']);
     
	// 		return $transaction;
			
	// 		//return $customer;
    // }
}
