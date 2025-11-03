<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\CompanySegregatingTrait;
class SellPurpose extends BaseModel
{
    use CompanySegregatingTrait;

    public $timestamps = false;
    protected $fillable = ['name'];
}
