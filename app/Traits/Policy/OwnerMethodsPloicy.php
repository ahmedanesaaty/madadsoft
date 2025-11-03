<?php

namespace App\Traits\Policy;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Str;
trait OwnerMethodsPloicy
{
    //

    // public function view(User $user, Model $model): bool
    // {
    //     $name =Str::of( get_class($model))->afterLast('Models\\')->replace('\\', '')->snake()->replace('_', '::');
    //     if(!is_null($model->owner_id) && $model->owner_id != $user->id)
    //       return $user->can("view_other_{$name}");
    //     else
    //        return $user->can("view_{$name}");
      
    // }
    public function update(User $user,Model $model): bool
    {
        $name =Str::of( get_class($model))->afterLast('Models\\')->replace('\\', '')->snake()->replace('_', '::');
        if( static::USER_TYPE==1)
        {
            if ($user->entity_id != $user->company_id ) 
            {
           // dd("update_other_{$name}",$user->can("update_{$name}"));
                if(!is_null($model->owner_id) && $model->owner_id !=$user->id)
                return $user->can("update_other_{$name}");
               else
                 return $user->can("update_{$name}");
            }
            
            return false;

        }
        else
        {
            if(!is_null($model->owner_id) && $model->owner_id !=$user->id)
               return $user->can("update_other_{$name}");
             else
                return $user->can("update_{$name}");
            return false;

        }

          
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Model $model): bool
    {
        $name =Str::of( get_class($model))->afterLast('Models\\')->replace('\\', '')->snake()->replace('_', '::');
        if( static::USER_TYPE==1)
        {
            if ($user->entity_id != $user->company_id ) 
            {
            
                if(!is_null($model->owner_id) && $model->owner_id !=$user->id)
                return $user->can("delete_other_{$name}");
               else
                 return $user->can("delete_{$name}");
            }
            
            return false;

        }
        else
        {
            if(!is_null($model->owner_id) && $model->owner_id !=$user->id)
               return $user->can("delete_other_{$name}");
             else
                return $user->can("delete_{$name}");
            return false;

        }
    }
    public function post(User $user, Model $model): bool
    {
        $name =Str::of( get_class($model))->afterLast('Models\\')->replace('\\', '')->snake()->replace('_', '::');
        if( static::USER_TYPE==1)
        {
            if ($user->entity_id != $user->company_id ) 
            {
            
                if(!is_null($model->owner_id) && $model->owner_id !=$user->id)
                return $user->can("post_other_{$name}");
               else
                 return $user->can("post_{$name}");
            } 
            return false;

        }
        return false;
    }
    public function confirm(User $user, Model $model): bool
    {
        $name =Str::of( get_class($model))->afterLast('Models\\')->replace('\\', '')->snake()->replace('_', '::');
        if( static::USER_TYPE==1)
        {
            if ($user->entity_id != $user->company_id ) 
            {
            
                if(!is_null($model->owner_id) && $model->owner_id !=$user->id)
                return $user->can("confirm_other_{$name}");
               else
                 return $user->can("confirm_{$name}");
            }
            
            return false;

        }
        return false;
    }


}
