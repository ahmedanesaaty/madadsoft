<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CompanySegregatingTrait;
class IdentityType extends BaseModel
{
    use CompanySegregatingTrait;
    public static int $user_Type=2;
    public $timestamps = false;
    protected $fillable = ['name'];
}
