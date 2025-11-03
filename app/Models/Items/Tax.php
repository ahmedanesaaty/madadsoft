<?php

namespace App\Models\Items;
use Illuminate\Database\Eloquent\Model;
use App\Models\BaseModel;
use App\Traits\EntityScopeTrait;
use App\Models\BaseEntityModel;

class Tax extends BaseEntityModel
{
    // use EntityScopeTrait;
    protected $fillable = ['name','rate'];
}
