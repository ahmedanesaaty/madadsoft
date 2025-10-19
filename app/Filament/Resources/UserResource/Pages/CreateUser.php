<?php

namespace App\Filament\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\Model;
use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Arr;
use App\Models\SpatieModels\Role;
use Illuminate\Support\Facades\Auth;


class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): string
    {
        return trans('filament-users::user.resource.title.create');
    }


    protected function handleRecordCreation(array $data):Model
    {
    // dd('xxxxx',$data);

       $userData = Arr::except($data, 'roles'); //exclude all of the custom fields you don't wish to try and persist to customer

			$user = parent::handleRecordCreation($userData); // create the customer using the filament create

           $user->userRoles($data['roles']);


			return $user;
			
			//return $customer;
    }
 
}
