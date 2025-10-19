<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CompanySegregatingTrait;
class Country extends BaseModel
{
    use CompanySegregatingTrait;

    public $timestamps = false;
    protected $fillable = ['name','discription','code'];
    

}
