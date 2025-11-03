<?php

namespace App\Filament\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\DeleteAction;
use STS\FilamentImpersonate\Pages\Actions\Impersonate;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    // public function mutateFormDataBeforeSave(array $data): array
    // {
    //    dd($data);
    //     $getUser = User::where('email', $data['email'])->first();
    //     if ($getUser) {
    //         if (empty($data['password'])) {
    //             $data['password'] = $getUser->password;
    //         }
    //     }
      
    //     return $data;
    // }

    public function save(bool $shouldRedirect = true,$shouldSendSavedNotification = true): void
    {
        // Custom pre-save logic
        //dd($this->data,$this->record);
       // $roles=$this->data['roles'];
        // $this->form->getComponent('roles')?->required(false);
        $this->record->userRoles($this->data['roles']);
        $this->data = Arr::except($this->data, 'roles');

        // $this->form->getComponents()
        //     ->map(function ($component) {
        //         if ($component->getName()=='roles') { // List fields to remove 'required' from
        //             $component->required(false);
        //             dd($component);
        //         }
        //     });
       // dd( $this->form->getComponents());
        $this->form->getComponent('roles')?->required(false);
        parent::save($shouldRedirect,$shouldSendSavedNotification);

      
    }
    protected function handleUpdate(array $data): void
    {
        // Your custom update logic
        $record = $this->record;

        dd($data,$record);
        $record->update([
            'name' => $data['name'],
        ]);

        // Add additional custom logic if needed
    }
    protected function handleRecordUpdate($record, array $data): Model
    {

// dd(get_class($record),$record);

        if (empty($data['password']))
            $data['password'] = $record->password;
        $userData = Arr::except($data, 'roles'); //exclude all of the custom fields you don't wish to try and persist to customer

        $teamPivot =['entity_id' =>$record->company_id];
      
        // dd( $teamPivot,$record,$data);
       $record->userRoles($data['roles']);
    //    $record->roles()->detach();
 
    //    $record->unsetRelation('roles');
    //     $record->roles()->attach($data['roles'],$teamPivot);
    //     $record->unsetRelation('roles');
     $record->update($userData);
        return $record;
        // dd('test'); // This should now show up when saving the record

        // $lineItem= LineItem::where('id', $data['lineItems']['id'])->first();

        // if ($lineItem) {
        //     $lineItem->update([
        //         'amount' => $data['lineItems']['amount'],
        //         'account_id' => $data['lineItems']['account_id'],
        //     ]);
        // } else {
        //     $lineItem = $record->lineItems()->create($data['lineItems']);
        // }

     

        // // Update the main Order model
        // $record->update($data);
        // return $record;
    }
    public function getTitle(): string
    {
        return trans('filament-users::user.resource.title.edit');
    }

    protected function getActions(): array
    {
        !config('filament-users.impersonate') ?: $ret[] = Impersonate::make()->record($this->getRecord());
        $ret[] = DeleteAction::make();

        return $ret;
    }
//     protected function handleRecordUpdate(Model $record, array $data): Model
// {
// dd($data);
//     $userData = Arr::except($data, 'roles'); //exclude all of the custom fields you don't wish to try and persist to customer
//     $record->update($userData);
//     $user->userRoles($data['roles']);
 
//     return $record;
  
// }


}
