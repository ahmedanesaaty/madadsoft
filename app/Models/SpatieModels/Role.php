<?php

namespace App\Models\SpatieModels;
use Spatie\Permission\Models\Role as SpatieRole;
use App\Models\Accounts\Entity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class Role extends SpatieRole
{
    public function team()
    {
        return $this->belongsTo(Entity::class);
    }
    public static function findByNameAndTeam($roleName, $teamId)
    {
      //  dd("ccccccccccccccccccccccc");
        $role=Role::where('name',$roleName)
                  //    ->where('entity_id',$teamId)
                    //   ->where('guard_name','web')
                      ->first()
                      ;
        // dd($role,$roleName, $teamId,  $role->toSql());
        return $role;
        
    }
    public static function boot(): void
    {
         parent::boot();
         static::creating(
             function ($model) {  
            //   dd(Auth::user(),$model);
         
                if(Auth::user() && Auth::user()?->user_type !=3)  
                  if ( Auth::user()->company_id && is_null($model->entity_id)) {
                          $model->entity_id = Auth::user()->company_id;
                 }

             }
        );
        static::addGlobalScope('roleTeam', function (Builder $builder) {
           // dd(Auth::user());
           $model = $builder->getModel();
           if(Auth::user())
           {
            if( Auth::user()?->company_id)
            {
                $builder->where($model->getTable().'.entity_id', Auth::user()->company_id)
                ->orWhere($model->getTable().'.entity_id', null);

            }
             
            else if(Auth::user()?->user_type ==3)
              $builder->where($model->getTable().'.entity_id', null);

           }
           
           
        });
    }

  
}
