<?php

namespace App\Models;

use App\Traits\AssignSuperAdminRoleTrait;
use App\Traits\BranchAdminModelTrait;
// use Illuminate\Support\Facades\Auth;
// use App\Models\SpatieModels\Role;
use Spatie\Permission\Traits\HasRoles;
// use App\Interfaces\UserInterface;
class CompanyAdmin extends User 
{
  const USER_TYPE=2;

    use HasRoles;
    use BranchAdminModelTrait;
    use AssignSuperAdminRoleTrait;

    public function entity()
    {
       // dd('company admin');
        return $this->belongsTo(Company::class);
    }

    public static function boot(): void
    {
        parent::boot();
        static::creating(
            function ($model) {    
                // $role= Role::where('entity_id' , 11)->first();
                // dd($role);
                
                if (is_null($model->company_id)) {
                    $model->company_id = $model->entity_id;
                }
             //   dd($model);

            }
        );
      
    }
}
